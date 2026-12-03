<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear cuenta</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-xl shadow-sm w-full max-w-md">
        <h1 class="text-2xl font-bold mb-6">Crear cuenta</h1>

        @if($errors->any())
            <p class="mb-4 text-sm text-rose-600 bg-rose-50 p-3 rounded-lg">{{ $errors->first() }}</p>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Tu nombre" required class="w-full border rounded-lg px-3 py-2">
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Correo electrónico" required class="w-full border rounded-lg px-3 py-2">
            <input type="password" name="password" placeholder="Contraseña (mín. 6 caracteres)" required class="w-full border rounded-lg px-3 py-2">
            <input type="password" name="password_confirmation" placeholder="Repetir contraseña" required class="w-full border rounded-lg px-3 py-2">
            <button class="w-full bg-teal-600 text-white py-2 rounded-lg hover:bg-teal-700">Registrarme</button>
        </form>

        <p class="text-sm text-slate-600 mt-4 text-center">
            ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-indigo-600 font-medium">Inicia sesión</a>
        </p>
    </div>
</body>
</html>