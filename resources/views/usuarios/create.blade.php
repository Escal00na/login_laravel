@extends('layouts.app')

@section('content')

<h2>Nuevo Usuario</h2>

<form method="POST" action="{{ route('usuarios.store') }}">
@csrf

<input type="text" name="nombre" placeholder="Nombre">
<br><br>

<input type="email" name="email" placeholder="Email">
<br><br>

<button>Guardar</button>

</form>

@endsection