<x-app-layout>
    <style> [x-cloak] { display: none !important; } </style>

    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div class="flex items-center gap-4">
                <span class="px-3 py-1 bg-indigo-500/20 text-indigo-400 rounded-lg text-xs font-black uppercase tracking-widest">Master Panel</span>
                <span class="text-gray-400 font-medium italic">{{ $juego->nombre_juego }}</span>
            </div>
            <div :class="modoMaestro ? 'text-emerald-500' : 'text-gray-500'" class="flex items-center gap-2 text-[10px] font-bold uppercase transition-colors">
                <div :class="modoMaestro ? 'bg-emerald-500 animate-ping' : 'bg-gray-700'" class="w-2 h-2 rounded-full"></div>
                <span x-text="modoMaestro ? 'Control en Vivo' : 'Modo Lectura'"></span>
            </div>
        </div>
    </x-slot>

    <div id="bingo-data" 
         data-id="{{ $juego->id }}"
         data-ultima="{{ $juego->sorteos->isNotEmpty() ? $juego->sorteos->last()->bolilla->numero : '' }}"
         style="display: none;">
    </div>

    <div class="py-6" x-data="bingoControl">
        
        <div x-show="showBingoModal" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center bg-black/90 backdrop-blur-md">
            <div class="bg-[#0a0a14] border-2 border-emerald-500 rounded-[3rem] p-10 max-w-sm w-full text-center shadow-[0_0_50px_rgba(16,185,129,0.4)]">
                <div class="text-6xl mb-4 animate-bounce">🏆</div>
                <h2 class="text-5xl font-black text-white italic mb-2 tracking-tighter uppercase">¡BINGO!</h2>
                <p class="text-emerald-400 uppercase text-[10px] tracking-[0.3em] font-black mb-8">Partida Finalizada</p>
                <button @click="reiniciarPartida()" class="w-full py-4 bg-emerald-600 hover:bg-emerald-500 text-white font-black rounded-2xl uppercase tracking-widest transition-all active:scale-95 shadow-lg shadow-emerald-500/20">
                    Nueva Partida
                </button>
            </div>
        </div>

        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row gap-8 px-4">
            
            <div class="w-full lg:w-1/3 space-y-4">
                <div class="bg-[#0a0a14] border border-gray-800 rounded-[2.5rem] p-8 shadow-2xl flex flex-col items-center">
                    <span class="text-gray-500 text-[10px] font-black uppercase mb-4 tracking-[0.3em]">Última Bolilla</span>
                    
                    <div class="relative mb-6">
                        <div class="absolute -inset-4 bg-indigo-500 rounded-full blur-2xl opacity-10 animate-pulse"></div>
                        <div class="relative w-48 h-48 bg-gradient-to-b from-gray-800 to-black rounded-full border-[6px] border-gray-900 shadow-2xl flex items-center justify-center">
                            <span class="text-8xl font-black text-white italic tracking-tighter" x-text="ultimaBolilla || '--'"></span>
                        </div>
                    </div>

                    <div class="w-full space-y-3">
                        <div class="flex gap-2">
                            <button @click="lanzarSiguiente()" 
                                    :disabled="estaExtrayendo || modoAutoActivo || bingoCantado"
                                    class="flex-[2] py-4 bg-indigo-600 hover:bg-indigo-500 disabled:opacity-30 text-white font-black rounded-xl uppercase transition-all transform active:scale-95 text-xs tracking-widest shadow-lg shadow-indigo-500/20">
                                <span x-text="estaExtrayendo ? 'Extrayendo...' : 'Lanzar Siguiente'"></span>
                            </button>
                            
                            <button @click="toggleModoAuto()" 
                                    :disabled="bingoCantado"
                                    :class="modoAutoActivo ? 'bg-red-600 hover:bg-red-500' : 'bg-amber-600 hover:bg-amber-500'"
                                    class="flex-1 py-4 text-white font-black rounded-xl uppercase transition-all transform active:scale-95 text-[10px] tracking-tighter shadow-lg">
                                <span x-text="modoAutoActivo ? 'Parar' : 'Auto'"></span>
                            </button>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div class="bg-indigo-500/5 border border-indigo-500/20 p-3 rounded-xl flex items-center justify-between">
                                <span class="text-[9px] font-black text-indigo-400 uppercase">Modo Maestro</span>
                                <label class="relative inline-flex items-center cursor-pointer scale-75">
                                    <input type="checkbox" x-model="modoMaestro" @change="syncModoMaestro($el.checked)" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-800 rounded-full peer peer-checked:bg-emerald-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-gray-400 after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full peer-checked:after:bg-white"></div>
                                </label>
                            </div>
                            <a href="{{ route('admin.juegos.transmision', $juego->id) }}" target="_blank" 
                               class="bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-xl flex items-center justify-center text-[10px] font-black uppercase border border-gray-700 transition-colors">
                                📺 Transmisión
                            </a>
                        </div>

                        <div class="flex gap-2">
                            <button @click="cantarBingo()" 
                                    :disabled="bingoCantado"
                                    :class="bingoCantado ? 'bg-gray-800 text-gray-500' : 'bg-emerald-600 hover:bg-emerald-500 text-white'"
                                    class="flex-[3] py-4 font-black rounded-xl uppercase text-xs tracking-widest transition-all">
                                <span x-text="bingoCantado ? '¡BINGO CANTADO!' : '🏆 CANTAR BINGO'"></span>
                            </button>

                            <button @click="reiniciarPartida()" 
                                    class="flex-1 py-4 bg-red-900/20 border border-red-500/30 text-red-500 hover:bg-red-600 hover:text-white font-black rounded-xl uppercase text-[10px] transition-all">
                                Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-2/3 bg-[#0a0a14] border border-gray-800 rounded-[2.5rem] p-8 shadow-2xl">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-white font-black uppercase italic tracking-tighter text-xl">Monitor Global</h3>
                    <div class="flex gap-4 text-[9px] font-bold uppercase">
                        <div class="flex items-center gap-2 text-indigo-500"><span class="w-3 h-3 bg-indigo-600 rounded-full"></span> Salido</div>
                        <div class="flex items-center gap-2 text-yellow-500"><span class="w-3 h-3 bg-yellow-500 rounded-full animate-pulse"></span> En Cola (Privado)</div>
                    </div>
                </div>

                <div class="grid grid-cols-5 md:grid-cols-10 gap-3">
                    @for ($i = $juego->numero_inicio; $i <= $juego->numero_fin; $i++)
                        <button 
                            @click="toggleBolilla({{ $i }})"
                            :disabled="estaSaliendo({{ $i }}) || bingoCantado"
                            :class="{
                                'bg-indigo-600 border-indigo-400 text-white shadow-[0_0_15px_rgba(99,102,241,0.4)]': bolillasSalidas.includes({{ $i }}),
                                'bg-yellow-500 border-yellow-300 text-black animate-pulse shadow-[0_0_15px_rgba(245,158,11,0.4)]': bolillasEnCola.includes({{ $i }}),
                                'bg-gray-900/50 border-gray-800 text-gray-600': !estaSaliendo({{ $i }}) && !bolillasEnCola.includes({{ $i }}),
                                'hover:border-yellow-500 cursor-pointer': modoMaestro && !estaSaliendo({{ $i }})
                            }"
                            class="aspect-square text-sm font-numeric font-black flex items-center justify-center rounded-2xl border transition-all duration-300">
                            {{ $i }}
                        </button>
                    @endfor
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('alpine:init', () => {
        const meta = document.getElementById('bingo-data');
        const juegoId = meta.getAttribute('data-id');

        Alpine.data('bingoControl', () => ({
            modoMaestro: {{ $juego->modo_maestro_activo ? 'true' : 'false' }},
            bolillasSalidas: @json($numerosSalidos).map(Number),
            bolillasEnCola: @json($juego->bolillas_seleccionadas ?? []).map(Number),
            ultimaBolilla: meta.getAttribute('data-ultima'),
            estaExtrayendo: false,
            modoAutoActivo: false,
            bingoCantado: {{ $juego->estado === 'finalizado' ? 'true' : 'false' }},
            showBingoModal: {{ $juego->estado === 'finalizado' ? 'true' : 'false' }},
            intervaloAuto: null,

            estaSaliendo(n) { return this.bolillasSalidas.includes(n); },

            async toggleBolilla(n) {
                if (!this.modoMaestro || this.estaSaliendo(n) || this.bingoCantado) return;
                try {
                    const res = await fetch("{{ route('admin.juegos.toggle_manual', $juego->id) }}", {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
                        body: JSON.stringify({ numero: n })
                    });
                    const data = await res.json();
                    this.bolillasEnCola = data.seleccionadas.map(Number);
                } catch (e) { console.error(e); }
            },

            async lanzarSiguiente() {
                if (this.estaExtrayendo || this.bingoCantado) return;
                this.estaExtrayendo = true;
                try {
                    const res = await fetch("{{ route('admin.juegos.extraer', $juego->id) }}", {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    });
                    const data = await res.json();
                    if (data.status === 'success') {
                        const num = Number(data.numero);
                        this.ultimaBolilla = num;
                        this.bolillasSalidas.push(num);
                        this.bolillasEnCola = this.bolillasEnCola.filter(x => x !== num);
                    }
                } catch (e) { console.error(e); } finally { this.estaExtrayendo = false; }
            },

            async syncModoMaestro(val) {
                try {
                    await fetch("{{ route('admin.juegos.toggle_modo_maestro', $juego->id) }}", {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
                        body: JSON.stringify({ activo: val })
                    });
                } catch (e) { console.error(e); }
            },

            toggleModoAuto() {
                if (this.modoAutoActivo) {
                    clearInterval(this.intervaloAuto);
                    this.modoAutoActivo = false;
                } else {
                    this.modoAutoActivo = true;
                    this.lanzarSiguiente();
                    this.intervaloAuto = setInterval(() => this.lanzarSiguiente(), 5000);
                }
            },

            async cantarBingo() {
                if (!confirm("¿Confirmar BINGO y finalizar juego?")) return;
                try {
                    // Ruta corregida según tu web.php: admin.juegos.asignarGanador
                    const res = await fetch("{{ route('admin.juegos.asignarGanador', $juego->id) }}", {
                        method: 'POST',
                        headers: { 
                            'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ cliente_id: null })
                    });
                    
                    if (res.ok) {
                        this.bingoCantado = true;
                        this.showBingoModal = true;
                        if(this.modoAutoActivo) this.toggleModoAuto();
                    }
                } catch (e) { console.error(e); }
            },

            async reiniciarPartida() {
                if (!confirm("¿ESTÁS SEGURO? Se borrarán todos los sorteos.")) return;
                try {
                    const res = await fetch("{{ route('admin.juegos.reiniciar', $juego->id) }}", {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                    });
                    if (res.ok) window.location.reload();
                } catch (e) { console.error(e); }
            }
        }));
    });
    </script>
</x-app-layout>