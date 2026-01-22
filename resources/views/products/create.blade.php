<x-templates.layout>
    <x-slot:title>Nuevo Producto | Riwi Shop</x-slot>

    <div class="min-h-screen bg-slate-900 p-4 md:p-8 flex justify-center items-center">

        <div class="w-full max-w-2xl bg-slate-800 border border-slate-700 rounded-2xl shadow-2xl p-8 animate-fade-in">

            <div class="mb-8 border-b border-slate-700 pb-6">
                <div class="flex items-center gap-3 mb-2">
                    <div class="p-2 bg-blue-500/10 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold text-white">Registrar Producto</h2>
                </div>
                <p class="text-slate-400">Completa la información para añadir un nuevo artículo al inventario.</p>
            </div>

            <form action="#" method="POST" class="space-y-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-300 ml-1">Nombre del Producto</label>
                        <x-atoms.input placeholder="Ej: Teclado Mecánico RGB" class="!bg-slate-900 !border-slate-700 text-white placeholder:text-slate-600 focus:!border-blue-500" />
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-300 ml-1">Categoría</label>
                        <select class="w-full bg-slate-900 border-2 border-slate-700 p-2.5 rounded-lg text-slate-300 focus:border-blue-500 outline-none transition cursor-pointer">
                            <option value="">Seleccionar...</option>
                            <option value="perifericos">Periféricos</option>
                            <option value="hardware">Hardware</option>
                            <option value="software">Software</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-300 ml-1">Precio (USD)</label>
                        <x-atoms.input type="number" placeholder="0.00" class="!bg-slate-900 !border-slate-700 text-white" />
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-300 ml-1">Stock Inicial</label>
                        <x-atoms.input type="number" placeholder="99" class="!bg-slate-900 !border-slate-700 text-white" />
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium text-slate-300 ml-1">Descripción Detallada</label>
                    <textarea
                        rows="4"
                        class="w-full bg-slate-900 border-2 border-slate-700 p-3 rounded-lg text-white placeholder:text-slate-600 focus:border-blue-500 outline-none transition"
                        placeholder="Describe las características principales..."></textarea>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-slate-700">
                    <a href="{{ route('products.index') }}" class="text-slate-400 hover:text-white transition-colors text-sm font-medium">
                        Cancelar
                    </a>

                    <x-atoms.button color="blue" size="lg" class="px-8 shadow-lg shadow-blue-500/20 hover:scale-105 transition-transform">
                        Guardar Producto
                    </x-atoms.button>
                </div>

            </form>
        </div>
    </div>
</x-layout>
