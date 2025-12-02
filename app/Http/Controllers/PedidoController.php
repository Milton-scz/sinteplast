<?php

namespace App\Http\Controllers;

use App\Models\DetallePedido;
use App\Models\PagoMetodo;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Visita;
use App\Models\Zonas;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Inertia\Inertia;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {

        if (auth()->user()->es_administrativo) {
            $pedidos = Pedido::orderBy('id', 'desc')->get();
        } elseif (auth()->user()->es_supervisor) {
            $zonaId = Zonas::where('user_id', auth()->id())->value('id');

            $pedidos = Pedido::where(function ($query) use ($zonaId) {
                $query->whereHas('usuario.ruta.zona', function ($subquery) use ($zonaId) {
                    $subquery->where('zonas.id', $zonaId);
                })
                    ->orWhere('user_id', auth()->id()); // también incluir los pedidos del supervisor
            })
                ->with(['detalles.producto', 'pagoMetodo', 'pagoEstado', 'pedidoEstado'])
                ->orderBy('id', 'desc')
                ->get();
        } elseif (auth()->user()->es_vendedor) {
            $pedidos = Pedido::where('user_id', auth()->id())
                ->with(['detalles.producto', 'pagoMetodo', 'pagoEstado', 'pedidoEstado'])
                ->orderBy('id', 'desc')
                ->get();
        }
        $pedidos->load('detalles.producto');
        $pedidos->load('pagoMetodo');
        $pedidos->load('pagoEstado');
        $pedidos->load('pedidoEstado');
        $pedidos->each(function ($pedido) {
            $pedido->fecha_literal = Carbon::parse($pedido->created_at)->diffForHumans();
            $pedido->qr_base64 = $pedido->qr_base64;

        });

        $visitas = Visita::where('page_name', request()->path())->first();
        return Inertia::render('Pedidos/Index', [
            'pedidos' => $pedidos,
            'visitas' => $visitas
        ]);
    }

    public function create()
    {
        $pago_metodos = PagoMetodo::all();
        return Inertia::render('Pedidos/Create', [
            'pago_metodos' => $pago_metodos
        ]);
    }
    public function store(Request $request)
    {

        $data = $request->validate([
            'nombre_cliente' => 'nullable|string|max:255',
            'productos' => 'required|array|min:1',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.precio' => 'required|numeric|min:0',
            'pago_metodo_id' => 'required|exists:pago_metodos,id'
        ]);

        // Calcular el total del pedido
        $total = collect($data['productos'])->sum(fn($p) => $p['cantidad'] * $p['precio']);

        // Crear el pedido
        $pedido = Pedido::create([
            'user_id' => auth()->id(),
            'nombre_cliente' => (!empty($data['nombre_cliente'])) ? $data['nombre_cliente'] : 'S/N',
            'total' => $total,
            'pedido_estado_id' => 1,
            'pago_estado_id' => 1,
            'qr_base64' => 'https://res.cloudinary.com/dgztdfswm/image/upload/v1751429189/products/tshaorqw02ch9ar17zod.jpg',
            'pago_metodo_id' => $data['pago_metodo_id'],
        ]);

        // Crear detalles del pedido
        foreach ($data['productos'] as $producto) {
            DetallePedido::create([
                'pedido_id' => $pedido->id,
                'producto_id' => $producto['id'],
                'cantidad' => $producto['cantidad'],
                'subtotal' => $producto['cantidad'] * $producto['precio'],
            ]);
            // Actualizar stock del producto
            Producto::where('id', $producto['id'])->decrement('cantidad', $producto['cantidad']);
        }


        // Si el método de pago es QR (ID = 4)
        if ($data['pago_metodo_id'] == 4) {
            $request->merge(['id' => $pedido->id]);
            return $this->obtenerQr($request); // Debe retornar JSON con success y qrText
        }

        // Para otros métodos de pago, responder con JSON estándar para frontend
        return response()->json([
            'success' => true,
            'message' => 'Pedido creado correctamente sin QR'
        ]);
    }



    public function obtenerQr(Request $request)
    {
        try {
            \Log::info('Inicio del método checkout', ['request' => $request->all()]);

            // Buscar el pedido
            $pedido = Pedido::find($request->id);

            if (!$pedido || !$pedido->usuario) {
                \Log::error('Pedido o cliente no encontrado', ['id' => $request->id]);
                return response()->json(['error' => 'Pedido o cliente no encontrado'], 404);
            }
            \Log::info('Pedido encontrado', ['pedido' => $pedido]);

            // Configuración general
            $tcCommerceID = "d029fa3a95e174a19934857f535eb9427d967218a36ea014b70ad704bc6c8d1c";
            $urlCallback = "https://668e1844-a7e0-4afe-be19-629f3fe5ec1a-00-15zlyu5vdx8z9.kirk.replit.dev/api/urlcallback";
            $urlReturn = "https://40f5-190-180-95-173.ngrok-free.app/carrito/pagado";
            $url = "https://serviciostigomoney.pagofacil.com.bo/api/servicio/pagoqr";

            \Log::info('Configuración general establecida', [
                'tcCommerceID' => $tcCommerceID,
                'urlCallback' => $urlCallback,
                'urlReturn' => $urlReturn
            ]);

            // Obtener token
            $tokenResponse = $this->obtenerToken();
            \Log::info('Token obtenido', ['tokenResponse' => $tokenResponse]);

            if (!isset($tokenResponse["values"])) {
                \Log::error('No se pudo obtener un token válido');
                return response()->json(['error' => 'No se pudo obtener un token válido'], 500);
            }
            $accessToken = $tokenResponse["values"];
            \Log::info('AccessToken configurado', ['accessToken' => $accessToken]);

            // Detalles del pedido
            $pedidoDetalle = [
                "Serial" => $pedido->id,
                "Producto" => "Pedido " . $pedido->id,
                "Cantidad" => 1,
                "Precio" => $pedido->total,
                "Descuento" => 0,
                "Total" => $pedido->total,
            ];
            \Log::info('Detalle del pedido generado', ['pedidoDetalle' => $pedidoDetalle]);

            // Cuerpo de la solicitud
            $body = [
                "tcCommerceID" => $tcCommerceID,
                "tcNroPago" => "pago-" . rand(100000, 999999),
                "tcNombreUsuario" => $pedido->usuario->name,
                "tnCiNit" => 9058654, //(int)$pedido->cliente->ci_nit,
                "tnTelefono" => 71678778, //(int)$pedido->cliente->numeroTelf,
                "tcCorreo" => $pedido->usuario->email,
                "tnMontoClienteEmpresa" => 0.01,
                "tnMoneda" => 2,
                "tcUrlCallBack" => $urlCallback,
                "tcUrlReturn" => $urlReturn,
                "taPedidoDetalle" => $pedidoDetalle,
            ];
            \Log::info('Cuerpo de la solicitud generado', ['body' => $body]);

            // Encabezados
            $headers = [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $accessToken
            ];
            \Log::info('Encabezados generados', ['headers' => $headers]);

            // Cliente HTTP
            $client = new Client();

            // Realizar la solicitud
            \Log::info('Enviando solicitud a PagoFácil', ['url' => $url]);
            $response = $client->post($url, [
                'headers' => $headers,
                'json' => $body
            ]);
            $responseContent = $response->getBody()->getContents();
            \Log::info('Contenido crudo de la respuesta', ['response' => $responseContent]);

            // Decodificar JSON principal
            $result = json_decode($responseContent, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                \Log::error('Error al decodificar JSON principal', [
                    'error_message' => json_last_error_msg(),
                    'response_content' => $responseContent
                ]);
                return response()->json(['error' => 'Error al procesar la respuesta del servicio'], 500);
            }

            // Verificar que `values` exista en la respuesta
            if (!isset($result['values'])) {
                \Log::error('El campo values no está presente en la respuesta', ['result' => $result]);
                return response()->json(['error' => 'Respuesta inesperada del servicio'], 500);
            }

            $valuesRaw = $result['values'];
            \Log::info('Contenido completo del campo values', ['values' => $valuesRaw]);

            $valuesParts = explode(";", $valuesRaw);
            //dd($valuesRaw);

            if (count($valuesParts) < 2) {
                \Log::error('El campo values no contiene datos esperados', ['values' => $valuesRaw]);
                return response()->json(['error' => 'Respuesta inesperada en el campo values'], 500);
            }


            // Extraer número de transacción
            $nroTransaccion = $valuesParts[0];

            // Extraer y decodificar el QR
            $jsonEscaped = $valuesParts[1];
            $qrData = json_decode($jsonEscaped, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                \Log::error('Error al decodificar JSON del campo values', [
                    'error_message' => json_last_error_msg(),
                    'json_escaped' => $jsonEscaped
                ]);
                return response()->json(['error' => 'Error al procesar los datos del QR'], 500);
            }

            // Extraer el texto del QR
            $qrImage = $qrData['qrImage'] ?? null;
            $qrImagse = "data:image/png;base64," . $qrImage;

            if (!$qrImage) {
                \Log::error('Texto del QR no encontrado en los datos del QR', ['qrData' => $qrData]);
                return response()->json(['error' => 'No se encontró el texto del QR'], 500);
            }

            //$pedido->qr_base64 = $qrImagse;
            //$pedido->save();

            \Log::info('QR y número de transacción generados correctamente', [
                'qrImage' => $qrImagse,
                'nroTransaccion' => $nroTransaccion
            ]);

            return response()->json([
                'success' => true,
                'qrText' => $qrImagse,
                'nroTransaccion' => $nroTransaccion
            ]);
        } catch (\Throwable $th) {
            \Log::error('Error en checkout', [
                'error' => $th->getMessage(),
                'line' => $th->getLine(),
                'file' => $th->getFile()
            ]);
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function obtenerToken()
    {
        try {
            // Configuración para obtener el token
            $url = "https://serviciostigomoney.pagofacil.com.bo/api/servicio/login";
            $body = [
                'TokenService' => '51247fae280c20410824977b0781453df59fad5b23bf2a0d14e884482f91e09078dbe5966e0b970ba696ec4caf9aa5661802935f86717c481f1670e63f35d5041c31d7cc6124be82afedc4fe926b806755efe678917468e31593a5f427c79cdf016b686fca0cb58eb145cf524f62088b57c6987b3bb3f30c2082b640d7c52907',
                'TokenSecret' => '9E7BC239DDC04F83B49FFDA5'
            ];

            // Encabezados
            $headers = [
                'Accept' => 'application/json'
            ];

            // Cliente HTTP
            $client = new Client();

            // Realizar solicitud
            $response = $client->post($url, [
                'headers' => $headers,
                'json' => $body
            ]);

            // Procesar respuesta
            $result = json_decode($response->getBody()->getContents(), true);

            return $result;
        } catch (\Throwable $th) {
            throw new \Exception("Error al obtener el token: " . $th->getMessage());
        }
    }

    public function descargarComprobante(Pedido $pedido)
    {
        $pedido->load('detalles.producto', 'pagoMetodo');

        $pdf = Pdf::loadView('pdf.comprobante', ['pedido' => $pedido]);

        return $pdf->download('comprobante_pedido_' . $pedido->id . '.pdf');
    }
}
