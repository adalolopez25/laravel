<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Riwi Shop' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html { overflow-y: scroll; } /* Evita que el navbar salte */
    </style>
</head>
<body class="bg-slate-900 text-white min-h-screen flex flex-col items-stretch">

    <x-organisms.navbar />

    <main class="flex-grow w-full max-w-7xl mx-auto px-6 py-12">
        {{ $slot }}
    </main>

    <footer class="p-6 text-center text-slate-600 border-t border-slate-800">
        &copy; 2026 Riwi Shop - Diseño Atómico
    </footer>
</body>
</html>
