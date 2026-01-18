<x-app-layout>
    <x-slot name="header">
        <span class="text-gray-400 font-medium tracking-widest uppercase text-[10px]">Sistema Administrativo</span>
    </x-slot>

    {{-- El x-data debe envolver TODO para que los botones abran los modales --}}
    <div class="py-6" x-data="{ 
        showCreate: false, 
        showEdit: false, 
        showAssign: false,
        currentCliente: { id: '', nombre: '', documento: '', telefono: '', email: '' } 
    }">
        
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 bg-emerald-500/10 border border-emerald-500/50 text-emerald-400 px-6 py-4 rounded-2xl flex items-center gap-3 animate-fade-in-down">
                    <span class="text-xl">✨</span>
                    <span class="font-black uppercase text-[10px] tracking-[0.2em]">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-[#0a0a14] border border-gray-800/50 rounded-[2.5rem] shadow-2xl overflow-hidden backdrop-blur-sm">
                
                <div class="p-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-gray-800/30">
                    <div>
                        <h2 class="text-2xl font-black text-white italic uppercase tracking-tighter flex items-center gap-3">
                            <span class="w-2 h-8 bg-indigo-500 rounded-full shadow-[0_0_15px_rgba(99,102,241,0.5)]"></span>
                            Panel de Jugadores
                        </h2>
                    </div>

                    {{-- ESTE BOTÓN ABRE EL MODAL DE REGISTRO --}}
                    <button @click="showCreate = true" 
                            class="bg-indigo-600 hover:bg-indigo-500 text-white text-[11px] font-black uppercase px-8 py-4 rounded-2xl transition-all shadow-lg active:scale-95 flex items-center gap-2">
                        + Registrar Nuevo
                    </button>
                </div>

                <div class="p-4 overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-indigo-400/70 text-[10px] uppercase tracking-[0.25em]">
                                <th class="px-6 py-5 font-black">Jugador</th>
                                <th class="px-6 py-5 font-black text-center">Victorias</th>
                                <th class="px-6 py-5 font-black text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800/40">
                            @forelse($clientes as $cliente)
                            <tr class="group hover:bg-white/[0.02] transition-colors">
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 bg-indigo-500/10 rounded-xl flex items-center justify-center text-indigo-400 font-black border border-indigo-500/20">
                                            {{ substr($cliente->nombre, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-gray-200">{{ $cliente->nombre }}</div>
                                            <div class="text-[9px] text-gray-500 font-mono">{{ $cliente->documento ?? 'SIN ID' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="px-3 py-1 bg-emerald-500/10 text-emerald-400 rounded-full text-xs font-black border border-emerald-500/20">
                                        {{ $cliente->premios_ganados_count }} Wins
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button @click="currentCliente = { id: '{{ $cliente->id }}', nombre: '{{ $cliente->nombre }}' }; showAssign = true" 
                                                class="p-2.5 bg-emerald-600/20 text-emerald-400 rounded-xl hover:bg-emerald-600 hover:text-white transition-all border border-emerald-500/30">🏆</button>

                                        <button @click="currentCliente = { id: '{{ $cliente->id }}', nombre: '{{ $cliente->nombre }}', documento: '{{ $cliente->documento }}', telefono: '{{ $cliente->telefono }}', email: '{{ $cliente->email }}' }; showEdit = true" 
                                                class="p-2.5 bg-gray-800/40 text-indigo-400 rounded-xl hover:bg-indigo-600 hover:text-white transition-all border border-gray-700">✏️</button>

                                        <form action="{{ route('admin.clientes.destroy', $cliente->id) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('¿Eliminar?')" class="p-2.5 bg-gray-800/40 text-red-400 rounded-xl hover:bg-red-600 hover:text-white transition-all border border-gray-700">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="p-10 text-center text-gray-600 uppercase text-[10px] font-black tracking-widest">No hay registros</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <template x-if="showCreate">
            <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/95 backdrop-blur-sm" @click="showCreate = false"></div>
                <div class="relative bg-[#0d0d1a] border border-gray-800 w-full max-w-lg rounded-[2.5rem] p-10 shadow-3xl">
                    <h3 class="text-2xl font-black text-white italic uppercase tracking-tighter mb-8">Nuevo Jugador</h3>
                    <form action="{{ route('admin.clientes.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <div>
                            <label class="text-[10px] font-black text-gray-500 uppercase ml-1">Nombre</label>
                            <input type="text" name="nombre" required class="w-full bg-black/50 border border-gray-800 rounded-2xl px-5 py-4 text-white focus:border-indigo-500">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-[10px] font-black text-gray-500 uppercase ml-1">Documento</label>
                                <input type="text" name="documento" class="w-full bg-black/50 border border-gray-800 rounded-2xl px-5 py-4 text-white">
                            </div>
                            <div>
                                <label class="text-[10px] font-black text-gray-500 uppercase ml-1">Teléfono</label>
                                <input type="text" name="telefono" class="w-full bg-black/50 border border-gray-800 rounded-2xl px-5 py-4 text-white">
                            </div>
                        </div>
                        <button type="submit" class="w-full py-4 bg-indigo-600 text-white font-black uppercase text-[10px] rounded-2xl shadow-lg hover:bg-indigo-500">Guardar Registro</button>
                    </form>
                </div>
            </div>
        </template>

        <template x-if="showEdit">
            <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/95 backdrop-blur-sm" @click="showEdit = false"></div>
                <div class="relative bg-[#0d0d1a] border border-gray-800 w-full max-w-lg rounded-[2.5rem] p-10 shadow-3xl">
                    <h3 class="text-2xl font-black text-white italic uppercase tracking-tighter mb-8">Editar Perfil</h3>
                    <form :action="`/admin/clientes/${currentCliente.id}`" method="POST" class="space-y-5">
                        @csrf @method('PUT')
                        <div>
                            <label class="text-[10px] font-black text-gray-500 uppercase ml-1">Nombre</label>
                            <input type="text" name="nombre" x-model="currentCliente.nombre" required class="w-full bg-black/50 border border-gray-800 rounded-2xl px-5 py-4 text-white focus:border-indigo-500">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-[10px] font-black text-gray-500 uppercase ml-1">Documento</label>
                                <input type="text" name="documento" x-model="currentCliente.documento" class="w-full bg-black/50 border border-gray-800 rounded-2xl px-5 py-4 text-white">
                            </div>
                            <div>
                                <label class="text-[10px] font-black text-gray-500 uppercase ml-1">Teléfono</label>
                                <input type="text" name="telefono" x-model="currentCliente.telefono" class="w-full bg-black/50 border border-gray-800 rounded-2xl px-5 py-4 text-white">
                            </div>
                        </div>
                        <button type="submit" class="w-full py-4 bg-indigo-600 text-white font-black uppercase text-[10px] rounded-2xl shadow-lg hover:bg-indigo-500">Actualizar Datos</button>
                    </form>
                </div>
            </div>
        </template>

        <template x-if="showAssign">
            <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/95 backdrop-blur-sm" @click="showAssign = false"></div>
                <div class="relative bg-[#0d0d1a] border border-emerald-500/30 w-full max-w-md rounded-[2.5rem] p-10 shadow-3xl">
                    <h3 class="text-xl font-black text-white italic uppercase mb-1">Asignar Victoria</h3>
                    <p class="text-emerald-400 text-[10px] font-bold uppercase tracking-widest mb-6" x-text="'Jugador: ' + currentCliente.nombre"></p>
                    <form action="{{ route('admin.juegos.asignarGanadorManual') }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="cliente_id" :value="currentCliente.id">
                        <select name="juego_id" required class="w-full bg-black/50 border border-gray-800 rounded-2xl px-5 py-4 text-white focus:border-emerald-500">
                            <option value="">-- Selecciona el juego --</option>
                            @foreach($juegosActivos as $juego)
                                <option value="{{ $juego->id }}">{{ $juego->nombre_juego }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full py-4 bg-emerald-600 text-white font-black uppercase text-[10px] rounded-2xl shadow-lg hover:bg-emerald-500 transition-all">Confirmar Ganador</button>
                    </form>
                </div>
            </div>
        </template>

    </div>
</x-app-layout>