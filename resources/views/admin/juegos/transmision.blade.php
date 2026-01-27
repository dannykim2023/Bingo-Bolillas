<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Bingo Pro - Senior Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@1,400;1,700;1,900&display=swap');
        
        :root { --accent-blue: #0088ff; }

        body { 
            background-color: #000; 
            font-family: 'Roboto', sans-serif; 
            color: white; 
            overflow-y: auto; 
            overscroll-behavior-y: contain;
            touch-action: pan-y;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            transition: background-image 0.6s ease-in-out;
        }

        .header-box { background: rgba(0,0,0,0.8); border: 2px solid #fff; border-radius: 8px; text-align: center; font-size: 1.5rem; padding: 2px 10px; min-width: 70px; font-weight: bold; }
        .header-label { font-style: italic; color: #ccc; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }

        .btn-main {
            background: linear-gradient(to bottom, #0088ff 0%, #0044aa 100%);
            border: 2px solid #33aaff; border-radius: 25px; padding: 10px 35px; 
            font-style: italic; font-weight: 800; color: white; text-transform: lowercase;
            box-shadow: 0 4px 15px rgba(0,136,255,0.3);
            transition: all 0.2s;
            cursor: pointer;
        }
        .btn-main:active { transform: scale(0.95); opacity: 0.9; }

        .bolilla-wrapper {
            position: relative; width: 340px; height: 340px;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.7);
            background-size: contain !important;
            background-repeat: no-repeat !important;
            background-position: center !important;
            transition: transform 0.1s ease;
            margin-top: 40px;
            cursor: pointer;
        }

        .numero-texto { font-size: 130px; font-weight: 900; font-style: italic; line-height: 1; text-shadow: 2px 2px 0px rgba(255,255,255,0.1); }
        
        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            70% { transform: scale(1.05); }
            100% { transform: scale(1); opacity: 1; }
        }
        .anim-win { animation: bounceIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) both; }

        .thumb-card { 
            aspect-ratio: 1/1; border-radius: 50%; border: 3px solid #333;
            cursor: pointer; background-size: cover; background-repeat: no-repeat; background-position: center;
            transition: all 0.2s;
        }
        .thumb-card.active { border-color: var(--accent-blue); transform: scale(1.1); box-shadow: 0 0 15px var(--accent-blue); }

        .bg-thumb { aspect-ratio: 16/9; border-radius: 8px; border: 2px solid #333; cursor: pointer; background-size: cover; background-position: center; }
        .bg-thumb.active { border-color: var(--accent-blue); }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        footer { min-height: 180px; }


        .bolilla-3d {
    position: relative;
    width: 340px;
    height: 340px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;

    /* 1. Base de la bola con profundidad radial sutil */
    background: radial-gradient(circle at 50% 40%, 
                var(--color-bola) 0%, 
                var(--color-bola) 40%, 
                rgba(0, 0, 0, 0.4) 100%);

    /* 2. Sombra proyectada en el suelo y borde de relieve */
    box-shadow: 
        0 40px 60px -15px rgba(0,0,0,0.8),
        inset 0 -15px 30px rgba(0,0,0,0.4);
}

/* 3. El Brillo "Highlight" (Luz fuerte arriba) */
.bolilla-3d::before {
    content: '';
    position: absolute;
    top: 5%;
    left: 15%;
    width: 70%;
    height: 40%;
    /* Gradiente blanco traslúcido para el efecto cristal */
    background: linear-gradient(180deg, 
                rgba(255,255,255,0.6) 0%, 
                rgba(255,255,255,0.1) 60%, 
                transparent 100%);
    border-radius: 50% 50% 45% 45%;
    filter: blur(2px);
    pointer-events: none;
}

/* 4. El Resplandor Inferior (Luz de rebote) */
.bolilla-3d::after {
    content: '';
    position: absolute;
    bottom: 5%;
    width: 60%;
    height: 20%;
    background: radial-gradient(ellipse at center, 
                rgba(255,255,255,0.4) 0%, 
                transparent 80%);
    filter: blur(8px);
    pointer-events: none;
}

        /* 4. Reflejo secundario en la base (para que parezca que brilla) */
        .bolilla-3d::after {
            content: '';
            position: absolute;
            bottom: 5%;
            width: 40%;
            height: 15%;
            background: rgba(255,255,255,0.15);
            filter: blur(10px);
            border-radius: 50%;
            pointer-events: none;
        }
                


    </style>
</head>
<body x-data="bingoApp" :style="config.fondoUrl ? `background-image: url('${config.fondoUrl}')` : 'background-color: #000'">

    <button @click="showSettings = true" class="absolute top-6 right-6 z-50 text-white/50 hover:text-white transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
    </button>

    <main class="flex flex-col min-h-screen p-6 justify-between relative z-10">        
        <header class="flex flex-col items-center gap-6">
            <div class="flex justify-around w-full items-end">
                <div class="flex flex-col items-center">
                    <span class="header-label">Desde</span>
                    <div class="header-box" x-text="numero_inicio"></div>
                </div>
                <div class="flex flex-col items-center">
                    <span class="header-label">Hasta</span>
                    <div class="header-box" x-text="numero_fin"></div>
                </div>
                <div class="flex flex-col items-center">
                    <span class="header-label">Repetir</span>
                    <div class="header-box" x-text="1"></div>
                </div>
            </div>

            <div class="w-full flex justify-center mb-10">
                <button @click="reiniciarJuego()" class="btn-main shadow-lg px-12">
                    reiniciar
                </button>
            </div>
        </header>        

        <section class="flex flex-col items-center justify-center flex-grow">
            <div @mousedown="iniciarSorteo()" 
                class="active:scale-95 transition-transform"
                :class="config.bolillaId === 'default' ? 'bolilla-3d' : 'bolilla-wrapper'"
                :style="config.bolillaId === 'default' 
                        ? `--color-bola: ${config.colorPersonalizado}` 
                        : `background-image: url('/bolillas/${config.bolillaId}.png')` ">
                
                <div class="w-[240px] h-[240px] rounded-full flex items-center justify-center transition-all duration-500 shadow-[inset_0_4px_10px_rgba(0,0,0,0.3)] border-4 border-black/5" 
                    :style="config.esTransparente ? 'background-color: transparent; shadow: none;' : `background-color: ${config.colorCirculo}`">
                    
                    <span x-text="numeroVisual" 
                        class="numero-texto"
                        :style="`color: ${config.colorTexto}`" 
                        :class="!estaGirando && numeroVisual && 'anim-win'">
                    </span>
                </div>
                            </div>

            <div class="mt-10 flex flex-col items-center gap-2">
                <button @click="toggleAuto()" class="btn-main w-56 text-xl" x-text="isAuto ? 'detener auto' : 'Automático'"></button>
                <p class="text-white/30 text-xs italic" x-show="!isAuto">pulsa la bolilla para jugar</p>
            </div>
        </section>

        <footer class="py-10 border-t border-white/10">
            <div x-ref="historyScroll" class="flex flex-nowrap gap-6 px-6 overflow-x-auto no-scrollbar snap-x shadow-inner">
                <template x-for="(num, index) in historialAscendente" :key="index">
                    <div class="flex flex-col items-center flex-none min-w-[28%] snap-center">
                        <span class="text-white italic text-[10px] mb-3 font-black uppercase tracking-widest whitespace-nowrap" 
                            x-text="(index + 1) +' Completo '">
                        </span>
                        
                        <div class="w-full aspect-square flex items-center justify-center border-2 border-solid border-white rounded-2xl bg-black shadow-[0_0_15px_rgba(255,255,255,0.2)]">
                            <span class="text-white text-4xl font-black italic leading-none" x-text="num"></span>
                        </div>
                    </div>
                </template>
            </div>
            <div x-show="numeros_salidos.length === 0" class="text-center text-white/10 italic text-sm py-10 uppercase tracking-widest">
                No hay sorteos realizados
            </div>
        </footer>

    </main>

    <div x-show="showSettings" 
        x-transition.opacity 
        class="fixed inset-0 z-[100] flex flex-col p-8 overflow-y-auto" 
        style="background: rgba(74, 74, 74, 0.973); backdrop-filter: blur(8px);">
        
        <div class="flex justify-between items-center mb-10 border-b border-white/10 pb-4">
            <h2 class="text-3xl font-black italic text-blue-500 uppercase tracking-tighter">Configuración</h2>
            <button @click="showSettings = false" class="text-5xl font-light hover:text-red-500">&times;</button>
        </div>

        <section class="mb-10">
            <p class="italic text-zinc-400 mb-6 uppercase text-sm font-bold tracking-widest border-l-4 border-blue-500 pl-3">
                Estilos de Bolilla
            </p>
            
            <div class="grid grid-cols-4 gap-6 mb-8">
                <div class="relative w-20 h-20 mx-auto">
                    <div @click.stop="showColorPalette = !showColorPalette" 
                        class="absolute -top-2 -right-2 z-[70] bg-blue-600 text-white w-8 h-8 flex items-center justify-center 
                                border-2 border-white rounded-[5px] cursor-pointer shadow-lg active:scale-90 transition-all">
                        <span class="text-2xl font-black leading-none" style="margin-top: -2px;">+</span>
                    </div>

                    <div @click="config.bolillaId = 'default'" 
                        class="w-full h-full flex items-center justify-center border-2 border-solid transition-all cursor-pointer bg-black/50 rounded-[5px]"
                        :class="config.bolillaId === 'default' ? 'border-blue-500 scale-110 shadow-[0_0_15px_rgba(59,130,246,0.5)]' : 'border-white'">
                        <div class="w-12 h-12 rounded-full border border-white/20 shadow-inner"
                            :style="`background-color: ${config.colorPersonalizado}`">
                        </div>
                    </div>
                </div>

                <template x-for="i in 3" :key="i">
                    <div class="relative w-20 h-20 mx-auto">
                        <div @click="config.bolillaId = i; showColorPalette = false" 
                            class="w-full h-full border-2 border-solid transition-all cursor-pointer bg-black/50 rounded-[5px] flex items-center justify-center overflow-hidden" 
                            :class="config.bolillaId == i ? 'border-blue-500 scale-110 shadow-[0_0_15px_rgba(59,130,246,0.5)]' : 'border-white'">
                            <div class="w-14 h-14 bg-cover bg-center rounded-full"
                                :style="`background-image: url('/bolillas/${i}.png')` ">
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </section>

        <section class="mb-10">
            <p class="mb-4">Ambiente / Fondos</p>
            <div class="grid grid-cols-3 gap-3">
                <div @click="config.fondoUrl = ''" 
                    class="bg-zinc-900 aspect-video rounded-lg flex items-center justify-center cursor-pointer border-2 border-transparent" 
                    :class="!config.fondoUrl && 'active border-blue-500 text-blue-500'">OFF</div>
                
                <template x-for="f in [
                    'https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?w=1200',
                    'https://images.unsplash.com/photo-1513297845512-1c15eb6d4770?w=1200',
                    'https://images.unsplash.com/photo-1534156039819-c89418369a4f?w=1200'
                ]" :key="f">
                    <div @click="config.fondoUrl = f" 
                        class="bg-thumb" 
                        :class="config.fondoUrl === f && 'active'"
                        :style="`background-image: url('${f}')` ">
                    </div>
                </template>
            </div>
        </section>

        <section class="grid grid-cols-2 gap-4 mb-10">
            <div class="bg-zinc-900 p-4 rounded-2xl">
                <p class="text-[10px] uppercase font-bold text-zinc-500 mb-2 italic">Color Números</p>
                <input type="color" x-model="config.colorTexto" class="w-full h-10 bg-transparent cursor-pointer rounded">
            </div>
            <div class="bg-zinc-900 p-4 rounded-2xl">
                <div class="flex justify-between items-center mb-2">
                    <p class="text-[10px] uppercase font-bold text-zinc-500 italic">Fondo Círculo</p>
                    
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" x-model="config.esTransparente" class="w-4 h-4 accent-blue-500">
                        <span class="text-[9px] text-white uppercase font-bold">Transparente</span>
                    </label>
                </div>

                <div :class="config.esTransparente && 'opacity-20 pointer-events-none'">
                    <input type="color" x-model="config.colorCirculo" class="w-full h-10 bg-transparent cursor-pointer rounded">
                </div>
            </div>
        </section>

        <section class="bg-zinc-900 p-6 rounded-3xl mb-12">
            <div class="flex justify-between mb-4">
                <span class="italic text-sm uppercase font-bold">Velocidad Ruleta</span>
                <span class="text-blue-500 font-black text-xl" x-text="config.velocidad + 'x'"></span>
            </div>
            <input type="range" min="0.5" max="4" step="0.1" x-model="config.velocidad" class="w-full h-3 bg-zinc-800 rounded-lg appearance-none accent-blue-500">
        </section>

        

        <div x-show="showColorPalette" 
        x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="translate-y-full"
        x-transition:enter-end="translate-y-0"
        x-transition:leave="transition ease-in duration-200 transform"
        x-transition:leave-start="translate-y-0"
        x-transition:leave-end="translate-y-full"
        class="fixed bottom-0 left-0 right-0 z-[200] bg-zinc-900 border-t-4 border-blue-600 p-6 rounded-t-[30px] shadow-[0_-20px_50px_rgba(0,0,0,0.8)]"
        style="display: none;"
        @click.away="showColorPalette = false">
    
    <div class="w-16 h-1 bg-zinc-700 rounded-full mx-auto mb-6"></div>
    
    <div class="flex justify-between items-center mb-6">
        <span class="text-white italic font-black uppercase text-sm tracking-widest">Elige un color</span>
        <button @click="showColorPalette = false" class="text-white text-3xl font-light">&times;</button>
    </div>

    <div class="grid grid-cols-6 gap-3 max-h-60 overflow-y-auto no-scrollbar pb-10">
        <template x-for="color in coloresPredefinidos" :key="color">
            <div @click="config.colorPersonalizado = color; showColorPalette = false"
                 class="aspect-square rounded-[8px] border-2 border-white/10 cursor-pointer active:scale-95 transition-transform"
                 :style="`background-color: ${color}`"
                 :class="config.colorPersonalizado === color ? 'border-white scale-110 shadow-lg' : ''">
            </div>
        </template>
    </div>
</div>

        <button @click="showSettings = false" class="btn-main w-full py-6 text-2xl uppercase tracking-tighter">Guardar y Salir</button>
    </div>

        <button @click="showFullHistory = true" class="fixed right-0 top-1/2 -translate-y-1/2 bg-zinc-800/80 p-3 rounded-l-2xl border-l-2 border-y-2 border-zinc-600 z-40 animate-pulse">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <div x-show="showFullHistory" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="fixed inset-0 z-[150] bg-zinc-900/95 flex flex-col overflow-hidden"
            style="display: none;">
            
            <div class="p-4 border-b border-white/10 flex justify-between items-center bg-black shadow-lg">
                <h2 class="text-xl font-bold italic uppercase tracking-tighter text-blue-500">Historial de Sorteo</h2>
                <button @click="showFullHistory = false" class="p-2 bg-red-600 rounded-lg active:scale-90 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="flex-grow overflow-y-auto p-4 space-y-3 bg-zinc-800/50">
                <template x-for="(num, index) in historialAscendente" :key="index">
                    <div class="flex items-center bg-white rounded-xl overflow-hidden shadow-md border-b-4 border-zinc-400">
                        <div class="bg-zinc-100 px-4 py-4 border-r border-zinc-300 min-w-[120px]">
                            <span class="text-zinc-500 italic font-bold text-xs uppercase tracking-tight">al azar n <span x-text="index + 1"></span></span>
                        </div>
                        <div class="flex-grow text-center py-2 pr-4">
                            <span class="text-blue-700 text-5xl font-black italic leading-none" x-text="num"></span>
                        </div>
                    </div>
                </template>
            </div>
        </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('bingoApp', () => ({
                juegoId: {{ $juego->id }},
                numero_inicio: {{ $juego->numero_inicio }},
                numero_fin: {{ $juego->numero_fin }},
                
                numeroVisual: '0',
                numeros_salidos: [],
                isAuto: false,
                estaGirando: false,
                showSettings: false,
                showColorPalette: false, // Controla la visibilidad de la paleta
                showFullHistory: false,
                // Paleta de colores
                coloresPredefinidos: [
                    '#FFFFFF', '#808080', '#000000', '#FF0000', '#800000', '#FFFF00', 
                    '#00FF00', '#008000', '#00FFFF', '#0000FF', '#FF00FF', '#800080', 
                    '#FFA500', '#FFC0CB', '#FF5733', '#C70039', '#900C3F', '#581845',
                    '#FF8D1A', '#FFC300', '#DAF7A6', '#2ECC71', '#27AE60', '#16A085',
                    '#3498DB', '#2980B9', '#8E44AD', '#2C3E50', '#F1C40F', '#E67E22'
                ],

                config: {
                    fondoUrl: '',
                    bolillaId: 'default', // Por defecto, es la bolilla personalizable
                    colorPersonalizado: '#FF0000', // Color inicial rojo para la bolilla personalizable
                    colorTexto: '#000000',
                    colorCirculo: '#FFFFFF',
                    esTransparente: false,
                    velocidad: 1.0
                },

                audioTick: new Audio('https://www.soundjay.com/buttons/button-27.mp3'),
                audioWin: new Audio('https://www.soundjay.com/buttons/button-09.mp3'),

                init() {
                    this.fetchInitialData();
                    
                    this.$watch('numeros_salidos', () => {
                        this.$nextTick(() => {
                            const el = this.$refs.historyScroll;
                            if (el) el.scrollTo({ left: el.scrollWidth, behavior: 'smooth' });
                        });
                    });

                    setInterval(() => { 
                        if(!this.estaGirando && !this.showSettings && !this.showFullHistory) {
                            this.fetchInitialData();
                        }
                    }, 3000);
                },

                get historialAscendente() { 
                    return [...this.numeros_salidos]; 
                },

                async fetchInitialData() {
                    try {
                        let r = await fetch(`/admin/juegos/${this.juegoId}/data`);
                        let d = await r.json();
                        this.numeros_salidos = d.numeros_salidos || [];
                        
                        if (!this.estaGirando) {
                            this.numeroVisual = (d.ultimo_numero && d.ultimo_numero !== '--') 
                                                ? d.ultimo_numero 
                                                : '0';
                        }
                    } catch (e) { 
                        console.error("Error sincronizando data", e); 
                    }
                },

                async iniciarSorteo() {
                    if (this.estaGirando) return;
                    
                    if(this.showFullHistory) this.showFullHistory = false;
                    
                    this.estaGirando = true;

                    try {
                        let response = await fetch(`/admin/juegos/extraer/${this.juegoId}`, {
                            method: 'POST',
                            headers: { 
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json' 
                            }
                        });
                        let res = await response.json();

                        if (res.status === 'success') {
                            this.animarRuleta(res.numero);
                        } else {
                            this.estaGirando = false;
                        }
                    } catch (e) {
                        this.estaGirando = false;
                    }
                },

                animarRuleta(numeroFinal) {
                    let ticks = 0;
                    const maxTicks = 15;
                    const baseInterval = 80 / this.config.velocidad;

                    let interval = setInterval(() => {
                        this.numeroVisual = Math.floor(Math.random() * (this.numero_fin - this.numero_inicio + 1)) + this.numero_inicio;
                        this.audioTick.currentTime = 0;
                        this.audioTick.play();
                        
                        ticks++;
                        if (ticks >= maxTicks) {
                            clearInterval(interval);
                            this.finalizar(numeroFinal);
                        }
                    }, baseInterval);
                },

                finalizar(num) {
                    this.numeroVisual = num;
                    this.estaGirando = false;
                    this.audioWin.play();
                    this.cantarNumero(num);
                    this.fetchInitialData();
                },

                cantarNumero(num) {
                    if ('speechSynthesis' in window) {
                        const utterance = new SpeechSynthesisUtterance(num);
                        const voces = window.speechSynthesis.getVoices();
                        const vozFemenina = voces.find(voz => 
                            (voz.lang.includes('es') || voz.lang.includes('MX')) && 
                            (voz.name.includes('Helena') || voz.name.includes('Mexico') || voz.name.includes('Google español'))
                        );

                        if (vozFemenina) {
                            utterance.voice = vozFemenina;
                        }

                        utterance.lang = 'es-ES';
                        utterance.rate = 0.9;
                        utterance.pitch = 1.1;
                        
                        window.speechSynthesis.speak(utterance);
                    }
                },

                toggleAuto() {
                    this.isAuto = !this.isAuto;
                    if (this.isAuto) {
                        this.iniciarSorteo();
                        this.autoTimer = setInterval(() => this.iniciarSorteo(), 5000);
                    } else {
                        clearInterval(this.autoTimer);
                    }
                },

                async reiniciarJuego() {
                    if (!confirm("¿Deseas resetear el tablero actual?")) return;
                    try {
                        await fetch(`/admin/juegos/reiniciar/${this.juegoId}`, {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                        });
                        window.location.reload();
                    } catch (e) { alert("Error al reiniciar"); }
                }
            }));
        });
    </script>
</body>
</html>