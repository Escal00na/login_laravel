<h2>Crear Producto</h2>

@if ($errors->any())
    <div style="color:red;">
        <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('productos.store') }}" enctype="multipart/form-data">
@csrf

<select name="categoria_id">
    @foreach($categorias as $cat)
        <option value="{{ $cat->id }}">
            {{ $cat->nombre }}
        </option>
    @endforeach
</select>
<br><br>

<input type="text" name="nombre" placeholder="Nombre" value="{{ old('nombre') }}">
@error('nombre')
    <span style="color:red;">{{ $message }}</span>
@enderror
<br><br>

<input type="text" name="descripcion" placeholder="Descripción" value="{{ old('descripcion') }}">
@error('descripcion')
    <span style="color:red;">{{ $message }}</span>
@enderror
<br><br>

<input type="number" name="precio" placeholder="Precio" value="{{ old('precio') }}">
@error('precio')
    <span style="color:red;">{{ $message }}</span>
@enderror
<br><br>

<input type="number" name="stock" placeholder="Stock" value="{{ old('stock') }}">
@error('stock')
    <span style="color:red;">{{ $message }}</span>
@enderror
<br><br>

<input type="file" name="imagen" accept="image/*">
<br><br>

<button type="submit">Guardar</button>
</form>