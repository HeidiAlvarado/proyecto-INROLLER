<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión | Inroller</title>
    <link rel="icon" href="/img/favicon.ico" type="image/x-icon">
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
            <h2 class="text-2xl font-semibold text-[#c8a96a]">Accede a tu cuenta</h2>
        </div>

        <!-- Formulario -->
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full border border-[#d9d6cd] p-2 rounded focus:outline-none focus:ring-2 focus:ring-[#c8a96a]">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">Contraseña</label>
                <input id="password" type="password" name="password" required
                       class="w-full border border-[#d9d6cd] p-2 rounded focus:outline-none focus:ring-2 focus:ring-[#c8a96a]">
            </div>

            <div class="flex items-center justify-between text-sm mt-2">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="mr-2">
                    <span>Recuérdame</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-[#c8a96a] hover:text-[#b88c4f]">¿Olvidaste tu contraseña?</a>
                @endif
            </div>

            <button type="submit"
                    class="w-full bg-[#c8a96a] text-white py-2 rounded mt-4 hover:bg-[#45bfa9] transition">
                Iniciar sesión
            </button>
            <a href="{{ route('google.login') }}"
   class="w-full flex items-center justify-center mt-4 bg-[#c8a96a] text-white py-2 rounded hover:bg-[#b88c4f] transition">
   <i class="fab fa-google mr-2 text-lg"></i> Iniciar con Google
</a>
        </form>

        <p class="text-center text-sm mt-6">
            ¿No tienes cuenta?
            <a href="{{ route('register') }}" class="text-[#c8a96a] hover:text-[#b88c4f] font-medium">Regístrate aquí</a>
        </p>
    </div>

</body>
</html>
<script>
    // Validación del formulario
    document.querySelector('form').addEventListener('submit', function(event) {
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        if (!email || !password) {
            event.preventDefault();
            alert('Por favor, completa todos los campos.');
        }
    });
</script>
<style>
    body {
        font-family: 'Inter', sans-serif;
    }
    h1, h2, h3 {
        font-family: 'Playfair Display', serif;
    }
    .bg-[#f5f5f0] {    
        background-color: #f5f5f0;
    }
    .text-[#1a1a1a] {
        color: #1a1a1a;
    }
    .text-[#c8a96a] {
        color: #c8a96a;
    }
    .text-[#b88c4f] {
        color: #b88c4f;
    }
    .border-[#d9d6cd] {
        border-color: #d9d6cd;
    }
    .focus\:ring-[#c8a96a]:focus {
        box-shadow: 0 0 0 2px rgba(200, 169, 106, 0.5);
    }
    .hover\:bg-[#b88c4f]:hover {
        background-color: #b88c4f;
    }
    .hover\:text-[#b88c4f]:hover {
        color: #b88c4f;
    }
    .transition {
        transition: background-color 0.3s, color 0.3s;
    }
    .rounded {
        border-radius: 0.375rem; /* 6px */
    }
    .shadow-lg {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    .focus\:outline-none:focus {
        outline: none;
    }
    .focus\:ring-2:focus {
        box-shadow: 0 0 0 2px rgba(200, 169, 106, 0.5);
    }
    .max-w-md {
        max-width: 28rem; /* 448px */
    }
    .w-full {
        width: 100%;
    }
    .p-8 {
        padding: 2rem; /* 32px */
    }
    .mb-6 {
        margin-bottom: 1.5rem; /* 24px */
    }
    .text-center {  
        text-align: center;
    }
    .text-sm {
        font-size: 0.875rem; /* 14px */
    }
    .font-medium {
        font-weight: 500; /* Medium weight */
    }
    .font-semibold {
        font-weight: 600; /* Semibold weight */
    }
    .text-lg {
        font-size: 1.125rem; /* 18px */
    }
    .text-2xl {
        font-size: 1.5rem; /* 24px */
    }
    .text-3xl {
        font-size: 1.875rem; /* 30px */
    }
    .text-4xl {
        font-size: 2.25rem; /* 36px */
    }
    .text-5xl {         
        font-size: 3rem; /* 48px */
    }
    .text-6xl {
        font-size: 3.75rem; /* 60px */
    }
    .text-7xl {
        font-size: 4.5rem; /* 72px */
    }
