@extends('layouts.app')

@section('content')

<h2>Usuarios</h2>

<a href="{{ route('usuarios.create') }}" class="btn btn-primary">Nuevo</a>

@if(session('success'))
<div class="alert alert-success mt-2">
    {{ session('success') }}
</div>
@endif

<table class="table mt-3">
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Email</th>
<th>Acciones</th>
</tr>

@foreach($usuarios as $u)
<tr>
<td>{{ $u->id }}</td>
<td>{{ $u->nombre }}</td>
<td>{{ $u->email }}</td>
<td>
    <a href="{{ route('usuarios.edit', $u) }}">Editar</a>

    <form action="{{ route('usuarios.destroy', $u) }}" method="POST">
        @csrf
        @method('DELETE')
        <button>Eliminar</button>
    </form>
</td>
</tr>
@endforeach

</table>

@endsection