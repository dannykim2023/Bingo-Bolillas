@props(['title'])

<header class="bg-[#0a0a14] border-b border-gray-800/50 sticky top-0 z-40">
    <div class="px-8 py-4 flex justify-between items-center">
        
        <div class="flex items-center gap-6">
            <div class="text-gray-400 text-lg font-medium tracking-tight">
                {{ $title }}
            </div>
        </div>

        <div class="flex items-center gap-6">
            <div class="text-right">
                <p class="text-white font-bold text-sm leading-none">{{ Auth::user()->name }}</p>
                <p class="text-indigo-500 text-[10px] font-bold uppercase tracking-widest mt-1">Administrador</p>
            </div>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="p-2.5 bg-gray-800/40 border border-gray-700/50 rounded-xl hover:bg-red-500/10 hover:text-red-500 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</header>