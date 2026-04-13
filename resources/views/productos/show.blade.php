<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Producto</title>
</head>
<body>

    <h1>📦 Detalle del Producto</h1>

    <hr>

    <h2>{{ $producto->nombre }}</h2>

    <p><strong>Precio:</strong> ${{ $producto->precio }}</p>

    <p><strong>Stock:</strong> 
        @if($producto->stock < 5)
            <span style="color:red;">{{ $producto->stock }} (Stock Bajo)</span>
        @else
            {{ $producto->stock }}
        @endif
    </p>

    <p><strong>Descripción:</strong> {{ $producto->descripcion }}</p>

    @if($producto->imagen)
        <div>
            <img src="{{ asset('storage/'.$producto->imagen) }}" width="250">
        </div>
    @endif

    <br><br>

    <a href="{{ route('productos.index') }}">← Volver</a>

</body>
</html>