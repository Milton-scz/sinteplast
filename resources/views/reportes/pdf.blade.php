<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Reporte de {{ ucfirst($tipo) }}</h2>

    <table>
        <thead>
            <tr>
                <th>#</th>

                @if($tipo === 'vendedores')
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Cantidad de Pedidos</th>
                @elseif($tipo === 'productos')
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Categoría</th>
                    <th>Presentación</th>
                    <th>Tipo</th>
                    <th>Disponible</th>
                    <th>Cantidad</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($datos as $item)
                <tr>
                    <td>{{ $item['id'] }}</td>

                    @if($tipo === 'vendedores')
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['email'] }}</td>
                        <td>{{ $item['pedidos_count'] }}</td>
                    @elseif($tipo === 'productos')
                        <td>{{ $item['nombre'] }}</td>
                        <td>{{ $item['precio'] }}</td>
                        <td>{{ $item['categoria'] }}</td>
                        <td>{{ $item['presentacion'] }}</td>
                        <td>{{ $item['tipo'] }}</td>
                        <td>{{ $item['disponible'] ? 'Sí' : 'No' }}</td>
                        <td>{{ $item['cantidad'] }}</td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
