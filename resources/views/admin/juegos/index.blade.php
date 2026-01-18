<x-app-layout>
    {{-- Solo pasamos el texto al header, sin botones --}}
    <x-slot name="header">
        <span class="text-gray-400">Panel de Control</span>
    </x-slot>

    {{-- CONTENEDOR DE LA TABLA --}}
    <div class="bg-[#0a0a14] border border-gray-800/50 rounded-[2rem] p-8 shadow-2xl">
        
        {{-- NUEVA CABECERA INTERNA --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h3 class="text-xl font-black text-white italic uppercase tracking-widest flex items-center gap-3">
                    <span class="w-2 h-8 bg-indigo-500 rounded-full"></span>
                    Listado de Partidas
                </h3>
                <p class="text-gray-500 text-xs mt-1 ml-5 uppercase tracking-wider">Gestiona tus sorteos activos</p>
            </div>

            {{-- BOTÓN AQUÍ DENTRO --}}
            <a href="{{ route('admin.juegos.create') }}" 
               class="bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-black uppercase px-6 py-3 rounded-xl transition shadow-lg shadow-indigo-600/20 flex items-center gap-2">
                <span>+</span> NUEVO JUEGO
            </a>
        </div>

        {{-- TABLA --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-indigo-400 text-[10px] uppercase tracking-[0.2em] border-b border-gray-800/50">
                        <th class="py-4 px-6">Nombre</th>
                        <th class="py-4 px-6 text-center">Estado</th>
                        <th class="py-4 px-6 text-right">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/30">
                    @forelse($juegos as $juego)
                    <tr class="group hover:bg-white/[0.02] transition-all">
                        <td class="py-5 px-6 font-bold text-gray-200">{{ $juego->nombre_juego }}</td>
                        <td class="py-5 px-6 text-center">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $juego->estado == 'activo' ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20' }}">
                                {{ $juego->estado }}
                            </span>
                        </td>
                        <td class="py-5 px-6 text-right">
                            <a href="{{ route('admin.juegos.play', $juego->id) }}" class="inline-block bg-gray-800/50 hover:bg-indigo-600 text-indigo-400 hover:text-white px-5 py-2 rounded-xl text-xs font-black transition-all border border-gray-700 hover:border-indigo-500">
                                JUGAR
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="py-20 text-center text-gray-600 uppercase text-xs tracking-widest">
                            No hay registros
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>