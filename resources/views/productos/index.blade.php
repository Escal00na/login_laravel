<h2>Lista de Productos</h2>
<div>
    <a href="{{ route('reportes.pdf') }}">📄 Descargar PDF</a>
    <a href="{{ route('reportes.excel') }}">📊 Descargar Excel</a>
</div>

<form method="GET" action="{{ route('productos.index') }}">
    <input type="text" name="search"
           value="{{ $search ?? '' }}"
           placeholder="Buscar producto...">

    <button type="submit">Buscar</button>

    <a href="{{ route('productos.index') }}">Limpiar</a>
</form>

<br>

@if (session('success'))
    <div style="color:green;">
        {{ session('success') }}
    </div>
@endif

@if(auth()->user()->rol === 'admin')
    <a href="{{ route('productos.create') }}">Nuevo Producto</a>
@endif

<table border="1">
<tr>
<th>Categoría</th>
<th>Nombre</th>
<th>Precio</th>
<th>Stock</th>
<th>Imagen</th>
<th>Acciones</th>
</tr>

@foreach($productos as $p)
<tr>

<td>{{ $p->categoria->nombre ?? 'Sin categoría' }}</td>
<td>{{ $p->nombre }}</td>
<td>{{ $p->precio }}</td>
<td>{{ $p->stock }}</td>

<td>
    @if($p->imagen)
        <img src="{{ asset('storage/' . $p->imagen) }}" width="80">
    @else
        Sin imagen
    @endif
</td>

@if(auth()->user()->rol === 'admin')
<td>
    <a href="{{ route('productos.edit', $p) }}">Editar</a>

    <form method="POST" action="{{ route('productos.destroy', $p) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Eliminar</button>
    </form>
</td>
@else
<td>—</td>
@endif

</tr>
@endforeach
</table>

{{ $productos->appends(['search' => $search])->links() }}

<p>
    Mostrando {{ $productos->count() }} de 
    {{ $productos->total() }} productos
</p>
