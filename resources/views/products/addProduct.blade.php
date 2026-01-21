<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Add Products</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="flex items-center justify-center bg-slate-900 text-white mt-5 flex-col gap-5">
    <section>
        <h1 class="italic text-4xl font-semibold">Add products</h1>
    </section>
    <form>
        <x-atoms-input>Nombre</x-atoms-input>
    </form>
    <x-atoms.button color='text-blue-400' :href="url('/')">
        Back to home
    </x-atoms.button>
</body>
</html>
