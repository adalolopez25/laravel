<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 text-white min-h-screen flex flex-col items-center justify-center">

    <h1 class="text-5xl font-bold">Welcome</h1>
    <p class="text-blue-400 italic font-semibold">-- <span> Instructions </span>--</p>
    <strong class="mt-4">Haz click en los botones para navegar</strong>

    <div class="flex mt-6">
        <x-atoms.button color='blue' href='/products/create'>
            Go to add Products
        </x-atoms.button>
    </div>

</body>
</html>
