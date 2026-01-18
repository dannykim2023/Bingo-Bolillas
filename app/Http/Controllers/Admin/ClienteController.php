<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\JuegoBingo; // Importante añadir esto
use App\Models\Ganador;    // Importante añadir esto
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClienteController extends Controller
{
    /**
     * Muestra el listado de jugadores con estadísticas de victoria.
     */
    public function index(): View
    {
        // Cargamos clientes con conteo de victorias
        $clientes = Cliente::withCount('premiosGanados')
            ->orderBy('id', 'desc')
            ->get();

        // Corregido: Variable sin espacios y traemos juegos recientes
        $juegosActivos = JuegoBingo::orderBy('id', 'desc')->take(20)->get();

        return view('admin.clientes.index', compact('clientes', 'juegosActivos'));
    }

    /**
     * Asigna manualmente un ganador a un juego desde la vista de clientes.
     */
    public function asignarGanadorManual(Request $request): RedirectResponse
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'juego_id'   => 'required|exists:juegos_bingo,id',
        ]);

        // 1. Actualizamos el juego para que refleje al ganador
        $juego = JuegoBingo::findOrFail($request->juego_id);
        $juego->update([
            'ganador_id' => $request->cliente_id,
            'estado' => 'finalizado',
            'mostrar_ganador' => true
        ]);

        // 2. Registramos la victoria en la tabla pivot/relacional 'ganadores'
        Ganador::updateOrCreate(
            ['juego_id' => $request->juego_id],
            ['cliente_id' => $request->cliente_id]
        );

        return redirect()->route('admin.clientes.index')
            ->with('success', '🏆 ¡Victoria asignada correctamente!');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre'    => 'required|string|max:255',
            'telefono'  => 'nullable|string|max:20',
            'documento' => 'nullable|string|max:20|unique:clientes,documento',
            'email'     => 'nullable|email|max:255',
        ]);

        $validated['estado'] = 'activo';
        Cliente::create($validated);

        return redirect()->route('admin.clientes.index')
            ->with('success', '¡Jugador registrado correctamente!');
    }

    public function update(Request $request, Cliente $cliente): RedirectResponse
    {
        $validated = $request->validate([
            'nombre'    => 'required|string|max:255',
            'telefono'  => 'nullable|string|max:20',
            'documento' => 'nullable|string|max:20|unique:clientes,documento,' . $cliente->id,
            'email'     => 'nullable|email|max:255',
        ]);

        $cliente->update($validated);
        return redirect()->route('admin.clientes.index')
            ->with('success', 'Datos del jugador actualizados.');
    }

    public function destroy(Cliente $cliente): RedirectResponse
    {
        $cliente->delete();
        return redirect()->route('admin.clientes.index')
            ->with('success', 'Jugador eliminado del sistema.');
    }
}