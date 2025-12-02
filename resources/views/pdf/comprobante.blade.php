<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Pedido</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 6px; border: 1px solid #ddd; text-align: left; }
        .total { text-align: right; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
    <h2>Comprobante de Pedido #{{ $pedido->id }}</h2>
    <p>Cliente: <strong>{{ $pedido->nombre_cliente }}</strong></p>
    <p>Método de pago: {{ $pedido->pagoMetodo->nombre }}</p>
    <p>Fecha: {{ $pedido->created_at->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario (Bs.)</th>
                <th>Subtotal (Bs.)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pedido->detalles as $detalle)
            <tr>
                <td>{{ $detalle->producto->nombre }}</td>
                <td>{{ $detalle->cantidad }}</td>
                <td>{{ number_format($detalle->producto->precio, 2) }}</td>
                <td>{{ number_format($detalle->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p class="total">Total: {{ number_format($pedido->total, 2) }} Bs.</p>
</body>
</html>
