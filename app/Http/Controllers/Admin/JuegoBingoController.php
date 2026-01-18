<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JuegoBingo;
use App\Models\Sorteo;
use App\Models\Bolilla;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JuegoBingoController extends Controller
{
    /**
     * Lista de partidas históricas
     */
    public function index()
    {
        $juegos = JuegoBingo::orderBy('created_at', 'desc')->get();
        return view('admin.juegos.index', compact('juegos'));
    }

    public function create()
    {
        return view('admin.juegos.create');
    }

    /**
     * Crea un nuevo juego y genera su bombo de bolillas
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre_juego'        => 'required|string',
            'numero_inicio'       => 'required|integer',
            'numero_fin'          => 'required|integer',
            'max_bolillas'        => 'required|integer',
            'permitir_repeticion' => 'boolean',
            'limite_repeticion'   => 'nullable|integer',
            'modo'                => 'required|in:normal,controlado',
        ]);

        return DB::transaction(function () use ($data) {
            $juego = JuegoBingo::create(array_merge($data, [
                'fecha_juego' => now(),
                'estado'      => 'activo'
            ]));

            // Generar bombo inicial optimizado
            $bolillas = [];
            for ($i = $data['numero_inicio']; $i <= $data['numero_fin']; $i++) {
                $bolillas[] = [
                    'juego_id'    => $juego->id,
                    'numero'      => $i,
                    'veces_salio' => 0,
                    'estado'      => 'disponible',
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];
            }
            Bolilla::insert($bolillas);

            return redirect()->route('admin.juegos.index');
        });
    }

    /**
     * Vista principal del panel de control del locutor
     */
    public function play($id)
    {
        $juego = JuegoBingo::with(['sorteos.bolilla', 'ganadorRegistrado'])->findOrFail($id);
        $clientes = Cliente::all(); 
        
        $bolillasDisponibles = Bolilla::where('juego_id', $id)
            ->where('estado', 'disponible')
            ->get();

        $numerosSalidos = $juego->sorteos->map(function($sorteo) {
            return $sorteo->bolilla ? $sorteo->bolilla->numero : null;
        })->filter()->values()->toArray();

        return view('admin.juegos.play', compact('juego', 'clientes', 'bolillasDisponibles', 'numerosSalidos'));
    }

    /**
     * Lógica de extracción de bolillas (Aleatoria o Controlada)
     */
    public function extraerBolilla(Request $request, $id)
    {
        $juego = JuegoBingo::findOrFail($id);
        
        if (Sorteo::where('juego_id', $id)->count() >= $juego->max_bolillas) {
            return response()->json(['status' => 'error', 'message' => 'Límite alcanzado'], 400);
        }

        return DB::transaction(function () use ($juego) {
            $cola = $juego->bolillas_seleccionadas ?? [];
            $numeroASacar = null;

            // PRIORIDAD: Si hay algo en la "cola" del maestro, sacamos el primero
            if (!empty($cola)) {
                $numeroASacar = array_shift($cola); // Sacamos el primer número del array
                $juego->update(['bolillas_seleccionadas' => $cola]); // Actualizamos la cola sin ese número
            }

            // Si no había nada en la cola, buscamos una al azar disponible
            if (!$numeroASacar) {
                $bolillaAlAzar = Bolilla::where('juego_id', $juego->id)
                    ->where('estado', 'disponible')
                    ->inRandomOrder()
                    ->first();
                
                if (!$bolillaAlAzar) {
                    return response()->json(['status' => 'error', 'message' => 'No hay bolillas'], 400);
                }
                $numeroASacar = $bolillaAlAzar->numero;
            }

            // Buscamos el objeto Bolilla oficial para registrar el sorteo
            $bolillaOficial = Bolilla::where('juego_id', $juego->id)
                ->where('numero', $numeroASacar)
                ->first();

            // Registrar el sorteo
            Sorteo::create([
                'juego_id'   => $juego->id,
                'bolilla_id' => $bolillaOficial->id,
                'tipo'       => 'auto' // Puedes diferenciar si quieres
            ]);

            // Actualizar la bolilla oficial
            $bolillaOficial->increment('veces_salio');
            $bolillaOficial->update(['estado' => 'agotada']);

            return response()->json([
                'status' => 'success', 
                'numero' => $numeroASacar
            ]);
        });
    }

    public function toggleSeleccionManual(Request $request, $juegoId)
    {
        $juego = JuegoBingo::findOrFail($juegoId);
        $numero = (int)$request->numero;
        
        // Gracias al cast 'array' en el modelo, Laravel lo trata como array de PHP
        $seleccionadas = $juego->bolillas_seleccionadas ?? [];

        if (in_array($numero, $seleccionadas)) {
            // Si el número ya estaba, lo quitamos (Toggle OFF)
            $seleccionadas = array_values(array_diff($seleccionadas, [$numero]));
        } else {
            // Si no está, lo añadimos al final (Toggle ON)
            $seleccionadas[] = $numero;
        }

        $juego->update(['bolillas_seleccionadas' => $seleccionadas]);

        return response()->json([
            'status' => 'success', 
            'seleccionadas' => $seleccionadas
        ]);
    }

    /**
     * Finaliza la partida. El cliente_id ahora es OPCIONAL.
     */
    public function asignarGanador(Request $request, $id)
    {
        // Validamos solo si el cliente_id viene en el request
        $request->validate(['cliente_id' => 'nullable|exists:clientes,id']);
        
        $juego = JuegoBingo::findOrFail($id);
        $juego->update([
            'ganador_id'      => $request->cliente_id ?? null, // Puede ser null
            'mostrar_ganador' => true,
            'estado'          => 'finalizado'
        ]);

        return response()->json([
            'status'  => 'success', 
            'message' => $request->cliente_id ? 'Ganador registrado' : 'Partida marcada como Bingo'
        ]);
    }

    /**
     * Reinicia el tablero por completo para una nueva ronda
     */
    public function reiniciar($id)
    {
        return DB::transaction(function () use ($id) {
            $juego = JuegoBingo::findOrFail($id);
            
            // 1. Eliminar historial de sorteos
            $juego->sorteos()->delete(); 
            
            // 2. Resetear el estado de todas las bolillas del juego
            Bolilla::where('juego_id', $id)->update([
                'veces_salio' => 0,
                'estado'      => 'disponible'
            ]);
            
            // 3. Resetear el juego a estado activo y sin ganador
            $juego->update([
                'ganador_id' => null,
                'estado'     => 'activo',
                'mostrar_ganador' => false
            ]);

            return response()->json(['status' => 'success']);
        });
    }
    
    /**
     * Vista de Transmisión (Modo Espectador)
     */
    public function transmision($id) 
    {
        $juego = JuegoBingo::with(['sorteos.bolilla'])->findOrFail($id);
        $numerosSalidos = $juego->sorteos->pluck('bolilla.numero')->toArray();
        return view('admin.juegos.transmision', compact('juego', 'numerosSalidos'));
    }

    /**
     * Endpoint de actualización en tiempo real para la transmisión
     */
    public function get_data($id) 
    {
        $juego = JuegoBingo::with(['sorteos.bolilla'])->findOrFail($id);
        return response()->json([
            'ultimo_numero'   => $juego->sorteos->isNotEmpty() ? $juego->sorteos->last()->bolilla->numero : '--',
            'numeros_salidos' => $juego->sorteos->pluck('bolilla.numero')->toArray(),
            'seleccionadas_manual' => $juego->bolillas_seleccionadas ?? [], // <--- EFICIENCIA PURA
            'estado'          => $juego->estado,
            'ganador'         => $juego->ganadorRegistrado ? $juego->ganadorRegistrado->nombre : null
        ]);
    }
}