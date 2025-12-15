<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Asesores</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">
    <nav class="bg-blue-700 text-white p-4">
        <a href="{{ route('asesores.index') }}" class="font-bold">Inicio</a> |
        <a href="{{ route('asesores.create') }}">Nuevo Asesor</a>
    </nav>

    <main class="p-6">
        @yield('content')
    </main>
</body>
</html>
