<x-templates.layout>
    <x-slot:title>Inicio | Riwi Shop</x-slot>

    <div class="flex-grow flex flex-col items-center justify-center text-center px-4 relative">

        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 -z-10 w-[600px] h-[600px] bg-blue-600/5 blur-[120px] rounded-full"></div>

        <div class="max-w-4xl mx-auto">
            <h1 class="text-6xl md:text-8xl font-black tracking-tighter mb-6 bg-gradient-to-b from-white to-slate-500 bg-clip-text text-transparent">
                <br> <span class="text-blue-500">Inventario</span>
            </h1>

            <p class="max-w-2xl mx-auto text-slate-400 text-lg md:text-xl leading-relaxed mb-10">
                Bienvenido a Mi tienda
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ route('products.index') }}">
                    <x-atoms.button color="blue" size="lg" class="px-10 py-4 shadow-2xl shadow-blue-500/20">
                        Explorar Productos
                    </x-atoms.button>
                </a>

                <a href="{{ route('products.create') }}">
                    <x-atoms.button color="slate" size="lg" class="!bg-slate-800 border border-slate-700 px-10 py-4 hover:!bg-slate-700">
                        Añadir Nuevo
                    </x-atoms.button>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 mt-20 border-t border-slate-800/50 pt-10 w-full max-w-3xl">
            <div>
                <p class="text-3xl font-bold text-white">500+</p>
                <p class="text-slate-500 text-sm uppercase tracking-widest">Productos</p>
            </div>
            <div class="border-y sm:border-y-0 sm:border-x border-slate-800/50 py-4 sm:py-0">
                <p class="text-3xl font-bold text-white">24/7</p>
                <p class="text-slate-500 text-sm uppercase tracking-widest">Disponibilidad</p>
            </div>
            <div>
                <p class="text-3xl font-bold text-white">100%</p>
                <p class="text-slate-500 text-sm uppercase tracking-widest">Optimizado</p>
            </div>
        </div>
    </div>
</x-templates.layout>
