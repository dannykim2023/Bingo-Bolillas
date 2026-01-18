<nav x-data="{ open: false }" class="bg-gray-900/50 backdrop-blur-md border-b border-indigo-500/20 shadow-[0_4px_20px_rgba(0,0,0,0.3)] sticky top-0 z-50">
    <div class="max-w-full px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            
            <div class="flex items-center">
                <div class="flex items-center space-x-2">
                    <div class="h-2 w-2 rounded-full bg-indigo-500 shadow-[0_0_10px_#6366f1]"></div>
                    <span class="text-indigo-100 text-xs font-bold tracking-[0.2em] uppercase">
                        Sistema Bingo v2.0
                    </span>
                </div>
            </div>

            <div class="flex items-center">
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="group flex items-center p-1 pr-3 rounded-full bg-gray-800/40 border border-gray-700/50 hover:border-indigo-500/50 transition-all duration-300">
                            <div class="h-9 w-9 rounded-full bg-gradient-to-tr from-indigo-600 to-purple-500 flex items-center justify-center text-white shadow-[0_0_15px_rgba(99,102,241,0.4)] group-hover:shadow-[0_0_20px_rgba(99,102,241,0.6)] transition-all">
                                <span class="text-sm font-black uppercase">{{ substr(Auth::user()->name, 0, 1) }}</span>
                            </div>
                            
                            <div class="ml-3 text-left">
                                <p class="text-xs text-gray-400 font-medium leading-none mb-1">Bienvenido,</p>
                                <p class="text-sm text-white font-bold leading-none">{{ Auth::user()->name }}</p>
                            </div>

                            <svg class="ml-2 h-4 w-4 text-gray-500 group-hover:text-indigo-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="bg-gray-900 border border-indigo-500/30 rounded-xl overflow-hidden backdrop-blur-xl">
                            <div class="px-4 py-3 bg-indigo-600/10 border-b border-indigo-500/20">
                                <p class="text-xs text-indigo-300 uppercase font-black tracking-widest">Cuenta</p>
                            </div>

                            <x-dropdown-link :href="route('profile.edit')" class="flex items-center text-gray-300 hover:bg-indigo-600 hover:text-white py-3 transition-all">
                                <svg class="w-5 h-5 mr-3 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                {{ __('Mi Perfil') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                        class="flex items-center text-red-400 hover:bg-red-600/20 py-3 border-t border-gray-800 transition-all">
                                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                    {{ __('Desconectarse') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>
            
        </div>
    </div>
</nav>