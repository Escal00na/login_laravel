<h2>Bienvenido {{ auth()->user()->name }}</h2>

<form method="POST" action="{{ route('logout') }}">
@csrf
<button type="submit">Cerrar sesión</button>
</form>