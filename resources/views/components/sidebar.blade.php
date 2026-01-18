<div class="fixed top-0 left-0 h-full w-64 bg-gray-900 shadow-xl z-30 transition-all duration-300">
    
    <div class="flex items-center justify-center h-16 border-b border-gray-700">
        <a href="{{ route('dashboard') }}" class="flex items-center text-xl font-bold text-indigo-400">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 15.04V20a1 1 0 001 1h2a1 1 0 001-1v-4.96L17.2 13.8a1 1 0 00.7-1.16l-.8-4.8a1 1 0 00-1.16-.7l-4.24 1.8A1 1 0 0011 8.8V4a1 1 0 00-1-1H8a1 1 0 00-1 1v4.8a1 1 0 00.24 1.16l4.24 1.8L11 15.04z"></path></svg>
            BINGO ADMIN
        </a>
    </div>

    <nav class="mt-4 px-4">
        
        <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l-2 2m-2 2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            {{ __('Dashboard') }}
        </x-sidebar-link>

        <x-sidebar-link :href="route('admin.juegos.index')" :active="request()->routeIs('admin.juegos.*')">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.284-8.284z"></path></svg>
            {{ __('Juegos de Bingo') }}
        </x-sidebar-link>
        
        <x-sidebar-link :href="route('admin.clientes.index')">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20v-2a3 3 0 00-5.356-1.857M9 20h5v-2a3 3 0 00-5.356-1.857M11 10a5 5 0 11-10 0 5 5 0 0110 0z"></path></svg>
            {{ __('Jugadores') }}
        </x-sidebar-link>
        
        </nav>
</div>