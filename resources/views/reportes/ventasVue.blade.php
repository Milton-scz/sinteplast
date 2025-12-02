<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
        }
        h1 {
            color: #2c3e50;
        }
        img {
            max-width: 100%;
        }
    </style>
</head>
<body>
    <h1>Reporte de Ventas</h1>

    @if($fecha_inicio && $fecha_fin)
        <p><strong>Desde:</strong> {{ $fecha_inicio }} &nbsp; <strong>Hasta:</strong> {{ $fecha_fin }}</p>
    @endif

    <p><strong>Total de ventas:</strong> {{ $ventas }} Bs.</p>

    <h2>Gráfico de Ventas</h2>
    <img src="{{ $grafico }}" alt="Gráfico de ventas">

</body>
</html>
