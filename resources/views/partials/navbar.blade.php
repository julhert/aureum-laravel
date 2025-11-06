<nav class="bg-white border-b border-stone-200 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            
            <a href="{{ route('home') }}" class="flex items-center group">
                <h1 class="text-2xl font-serif font-bold text-stone-900 group-hover:text-amber-700 transition">El Aureum</h1>
                <span class="ml-3 text-sm text-stone-600 hidden sm:block">Museo de Arte</span>
            </a>
            
            <div class="hidden md:flex space-x-8">

                <a href="{{ route('home') }}" class="transition pb-1 hover:text-stone-900 
                    {{ request()->routeIs('home') 
                        ? 'text-stone-900 font-medium border-b-2 border-amber-600 pb-1' 
                        : 'text-stone-600' }}">
                    Inicio
                </a>

                <a href="{{ route('colecciones') }}" class="transition pb-1 hover:text-stone-900
                    {{ request()->routeIs('colecciones') 
                        ? 'text-stone-900 font-medium border-b-2 border-amber-600 pb-1' 
                        : 'text-stone-600' }}">
                    Colecciones
                </a>

                <a href="{{ route('visitar') }}" class="transition pb-1 hover:text-stone-900
                    {{ request()->routeIs('visitar') 
                        ? 'text-stone-900 font-medium border-b-2 border-amber-600 pb-1' 
                        : 'text-stone-600' }}">
                    Visitar
                </a>
            </div>
            
            <button class="md:hidden text-stone-900" id="hamburger-button">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
        
        <div class="hidden md:hidden pb-4" id="mobile-menu">
            <a href="{{ route('home') }}" class="block py-2 transition
                {{ request()->routeIs('home') ? 'font-bold text-amber-700' : 'text-stone-600 hover:text-stone-900' }}">
                Inicio
            </a>
            <a href="{{ route('colecciones') }}" class="block py-2 transition
                {{ request()->routeIs('colecciones') ? 'font-bold text-amber-700' : 'text-stone-600 hover:text-stone-900' }}">
                Colecciones
            </a>
            <a href="{{ route('visitar') }}" class="block py-2 transition
                {{ request()->routeIs('visitar') ? 'font-bold text-amber-700' : 'text-stone-600 hover:text-stone-900' }}">
                Visitar
            </a>
        </div>
    </div>
</nav>