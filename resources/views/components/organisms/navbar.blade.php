<nav class="w-full bg-slate-900/80 backdrop-blur-md border-b border-slate-800 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="{{ route('home') }}" class="flex items-center gap-2 group">
            <div class="bg-blue-600 p-2 rounded-lg shadow-lg shadow-blue-500/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <span class="font-black text-2xl tracking-tighter text-white">RIWI<span
                    class="text-blue-500">SHOP</span></span>
        </a>

        <div class="flex items-center gap-8">
            <a href="{{ route('home') }}"
                class="text-sm font-bold {{ request()->routeIs('home') ? 'text-blue-500' : 'text-slate-400 hover:text-white' }}">Inicio</a>
            <a href="{{ route('products.index') }}"
                class="text-sm font-bold {{ request()->routeIs('products.*') ? 'text-blue-500' : 'text-slate-400 hover:text-white' }}">Productos</a>

        </div>
    </div>
</nav>
