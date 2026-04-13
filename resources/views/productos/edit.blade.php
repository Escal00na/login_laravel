<h2>Editar Producto</h2>

<form method="POST" action="{{ route('productos.update', $producto) }}" enctype="multipart/form-data">
@csrf
@method('PUT')

<input type="text" name="nombre" value="{{ $producto->nombre }}"><br><br>
<input type="text" name="descripcion" value="{{ $producto->descripcion }}"><br><br>
<input type="number" name="precio" value="{{ $producto->precio }}"><br><br>
<input type="number" name="stock" value="{{ $producto->stock }}"><br><br>
<input type="file" name="imagen"><br><br>

<select name="categoria_id">
    @foreach($categorias as $cat)
        <option value="{{ $cat->id }}"
            {{ $producto->categoria_id == $cat->id ? 'selected' : '' }}>
            {{ $cat->nombre }}
        </option>
    @endforeach
</select>



<button type="submit">Actualizar</button>
</form>