<x-app-layout>
    <div class="max-w-5xl mx-auto py-10 px-4">
        <form action="{{ route('admin.juegos.store') }}" method="POST" class="bg-gray-900 border border-gray-800 p-8 rounded-3xl shadow-2xl">
            @csrf
            <div class="flex items-center gap-4 mb-8">
                <div class="h-10 w-2 bg-indigo-500 rounded-full"></div>
                <h2 class="text-3xl font-bold text-white italic uppercase tracking-widest">Configuración de Nueva Partida</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div class="md:col-span-3 bg-gray-800/50 p-6 rounded-2xl border border-gray-700">
                    <label class="text-indigo-400 text-xs font-bold uppercase tracking-wider">Nombre del Juego / Evento</label>
                    <input type="text" name="nombre_juego" required class="w-full bg-gray-900 border-none rounded-xl text-white p-4 mt-2 focus:ring-2 focus:ring-indigo-500 text-xl font-bold" placeholder="Ej: Bingo Gran Rifa DN Web">
                </div>

                <div class="bg-gray-800/30 p-6 rounded-2xl border border-gray-700">
                    <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                        <span class="text-indigo-500 text-xl">①</span> Rango del Bombo
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <label class="text-gray-400 text-xs uppercase">Número Inicial</label>
                            <input type="number" name="numero_inicio" value="1" class="w-full bg-gray-900 border-none rounded-lg text-white p-3 mt-1">
                        </div>
                        <div>
                            <label class="text-gray-400 text-xs uppercase">Número Final</label>
                            <input type="number" name="numero_fin" value="75" class="w-full bg-gray-900 border-none rounded-lg text-white p-3 mt-1">
                        </div>
                    </div>
                </div>

                <div class="bg-gray-800/30 p-6 rounded-2xl border border-gray-700">
                    <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                        <span class="text-indigo-500 text-xl">②</span> Repetición
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between bg-gray-900 p-3 rounded-lg">
                            <span class="text-gray-300 text-sm">Permitir repetición</span>
                            <input type="checkbox" name="permitir_repeticion" value="1" id="toggleRepeticion" class="rounded border-gray-700 bg-gray-800 text-indigo-600 focus:ring-indigo-500">
                        </div>
                        <div id="campoLimite" class="opacity-30 pointer-events-none transition-all">
                            <label class="text-gray-400 text-xs uppercase">Límite por bolilla</label>
                            <input type="number" name="limite_repeticion" value="1" class="w-full bg-gray-900 border-none rounded-lg text-white p-3 mt-1" placeholder="Ej: 2 veces">
                        </div>
                    </div>
                </div>

                <div class="bg-gray-800/30 p-6 rounded-2xl border border-gray-700">
                    <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                        <span class="text-indigo-500 text-xl">③</span> Modo de Sorteo
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <label class="text-gray-400 text-xs uppercase">Modo del Sistema</label>
                            <select name="modo" class="w-full bg-gray-900 border-none rounded-lg text-white p-3 mt-1">
                                <option value="normal">Modo Normal (Aleatorio)</option>
                                <option value="controlado">Modo Controlado (Manual)</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-gray-400 text-xs uppercase">Máximo Bolillas Sorteo</label>
                            <input type="number" name="max_bolillas" value="75" class="w-full bg-gray-900 border-none rounded-lg text-white p-3 mt-1">
                        </div>
                    </div>
                </div>

            </div>

            <div class="mt-10 flex justify-between items-center border-t border-gray-800 pt-8">
                <p class="text-gray-500 text-sm italic">DN Web & Marketing - Gestión de Sorteos 2025</p>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-black px-12 py-4 rounded-2xl shadow-[0_0_20px_rgba(79,70,229,0.4)] transition-all transform hover:scale-105 uppercase tracking-widest">
                    Iniciar Partida Ahora
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('toggleRepeticion').addEventListener('change', function() {
            const campo = document.getElementById('campoLimite');
            if(this.checked) {
                campo.classList.remove('opacity-30', 'pointer-events-none');
            } else {
                campo.classList.add('opacity-30', 'pointer-events-none');
            }
        });
    </script>
</x-app-layout>