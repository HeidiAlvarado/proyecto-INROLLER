<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear cuenta | Inroller</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3 { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#f5f5f0] text-[#1a1a1a] flex items-center justify-center min-h-screen px-4">

    <div class="w-full max-w-md bg-white p-8 rounded-lg shadow-lg">
        <!-- Logo -->
        <div class="text-center mb-6">
            <img src="/img/logo.png" alt="Logo Inroller" class="h-20 mx-auto mb-2">
            <h2 class="text-2xl font-semibold text-[#c8a96a]">Crea tu cuenta</h2>
        </div>

        <!-- Mensaje de éxito -->
        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm text-center">
                {{ session('success') }}
            </div>
        @endif

        <!-- Formulario -->
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium mb-1">Nombre completo</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                       class="w-full border border-[#d9d6cd] p-2 rounded focus:outline-none focus:ring-2 focus:ring-[#c8a96a]">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="w-full border border-[#d9d6cd] p-2 rounded focus:outline-none focus:ring-2 focus:ring-[#c8a96a]">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">Contraseña</label>
                <input id="password" type="password" name="password" required
                       class="w-full border border-[#d9d6cd] p-2 rounded focus:outline-none focus:ring-2 focus:ring-[#c8a96a]">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium mb-1">Confirmar contraseña</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="w-full border border-[#d9d6cd] p-2 rounded focus:outline-none focus:ring-2 focus:ring-[#c8a96a]">
                @error('password_confirmation')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full bg-[#c8a96a] text-white py-2 rounded mt-4 hover:bg-[#b88c4f] transition">
                Registrarme
            </button>
        </form>

        <p class="text-center text-sm mt-6">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" class="text-[#c8a96a] hover:text-[#b88c4f] font-medium">Inicia sesión aquí</a>
        </p>
    </div>

</body>
</html>
