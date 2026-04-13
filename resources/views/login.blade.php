<h2>Iniciar Sesión</h2>

@if(session('error'))
<p style="color:red;">{{ session('error') }}</p>
@endif

<form method="POST" action="{{ route('login.post') }}">
@csrf

<input type="email" name="email" placeholder="Correo" required><br><br>
<input type="password" name="password" placeholder="Contraseña" required><br><br>

<button type="submit">Ingresar</button>

</form>