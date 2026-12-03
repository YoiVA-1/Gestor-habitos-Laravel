<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-xl shadow-sm w-full max-w-md">
        <h1 class="text-2xl font-bold mb-6">Iniciar sesión</h1>

        @if($errors->any())
            <p class="mb-4 text-sm text-rose-600 bg-rose-50 p-3 rounded-lg">{{ $errors->first() }}</p>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Correo electrónico" required class="w-full border rounded-lg px-3 py-2">
            <input type="password" name="password" placeholder="Contraseña" required class="w-full border rounded-lg px-3 py-2">
            <button class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700">Entrar</button>
        </form>

        <p class="text-sm text-slate-600 mt-4 text-center">
            ¿No tienes cuenta? <a href="{{ route('register') }}" class="text-indigo-600 font-medium">Regístrate aquí</a>
        </p>
    </div>
</body>
</html>