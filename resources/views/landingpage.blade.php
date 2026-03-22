<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity 9 - Inicio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">

    <nav class="bg-indigo-600 p-4 text-white shadow-md">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="font-bold text-xl">Activity 9</div>
            
            <div>
                @auth
                    <a href="{{ url('/dashboard') }}" class="hover:text-indigo-200 font-semibold">Ir a mi Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="mr-4 hover:text-indigo-200 font-semibold">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="bg-white text-indigo-600 px-4 py-2 rounded font-bold hover:bg-indigo-100">Registrarse</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="flex items-center justify-center min-h-screen">
        <div class="text-center p-8 bg-white shadow-lg rounded-xl max-w-2xl">
            <h1 class="text-4xl font-extrabold text-gray-800 mb-4">¡Bienvenido a la Landing Page!</h1>
            <p class="text-lg text-gray-600">Esta es la vista pública para usuarios no registrados. Si inicias sesión, la barra de navegación de arriba cambiará mágicamente.</p>
        </div>
    </div>

</body>
</html>