<x-templates.layout>
    <x-slot:title>Inventario | Riwi Shop</x-slot>

    <div class="space-y-8">
        <div class="flex justify-between items-end">
            <div>
                <h2 class="text-4xl font-black text-white">Inventario</h2>
                <p class="text-slate-400">Datos cargados desde Mock Services</p>
            </div>
        </div>

        <div class="bg-slate-800/40 border border-slate-700/50 rounded-2xl overflow-hidden backdrop-blur-sm">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-800/50 text-slate-400 text-xs uppercase tracking-widest border-b border-slate-700">
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Producto</th>
                        <th class="px-6 py-4">Categoría</th>
                        <th class="px-6 py-4 text-right">Precio</th>
                        <th class="px-6 py-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @foreach($products as $product)
                    <tr class="hover:bg-slate-700/20 transition-colors">
                        <td class="px-6 py-4 text-slate-500 font-mono">#{{ $product['id'] }}</td>
                        <td class="px-6 py-4 font-bold text-white">{{ $product['nombre'] }}</td>
                        <td class="px-6 py-4 text-slate-400">{{ $product['categoria'] }}</td>
                        <td class="px-6 py-4 text-right font-bold text-emerald-400">${{ number_format($product['precio'], 2) }}</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('products.show', $product['id']) }}" class="text-blue-500 hover:underline">Ver</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-templates.layout>
