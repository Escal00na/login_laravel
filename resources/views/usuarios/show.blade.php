@extends('layouts.app')

@section('content')

<h2>Detalle Usuario</h2>

<p>Nombre: {{ $usuario->nombre }}</p>
<p>Email: {{ $usuario->email }}</p>

@endsection