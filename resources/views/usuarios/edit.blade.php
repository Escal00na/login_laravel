@extends('layouts.app')

@section('content')

<h2>Editar Usuario</h2>

<form method="POST" action="{{ route('usuarios.update', $usuario) }}">
@csrf
@method('PUT')

<input type="text" name="nombre" value="{{ $usuario->nombre }}">
<br><br>

<input type="email" name="email" value="{{ $usuario->email }}">
<br><br>

<button>Actualizar</button>

</form>

@endsection