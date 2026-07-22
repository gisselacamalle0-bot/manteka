<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EquipoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Equipos/index', [
            'equipos' => Equipo::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Equipos/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'marca' => ['nullable', 'string', 'max:255'],
            'modelo' => ['nullable', 'string', 'max:255'],
            'numero_serie' => ['nullable', 'string', 'max:255'],
            'f_ingreso' => ['required', 'date'],
            'f_salida' => ['nullable', 'date'],
        ]);

        Equipo::create($data);

        return redirect()->route('equipos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Equipo $equipo)
    {
        return Inertia::render('Equipos/show', [
            'equipo' => $equipo,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Equipo $equipo)
    {
        return Inertia::render('Equipos/edit', [
            'equipo' => $equipo,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Equipo $equipo)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'marca' => ['nullable', 'string', 'max:255'],
            'modelo' => ['nullable', 'string', 'max:255'],
            'numero_serie' => ['nullable', 'string', 'max:255'],
            'f_ingreso' => ['required', 'date'],
            'f_salida' => ['nullable', 'date'],
        ]);

        $equipo->update($data);

        return redirect()->route('equipos.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Equipo $equipo)
    {
        try {
            $nombreEquipo = $equipo->nombre;
            $equipo->delete();

            return redirect()->route('equipos.index')->with('success', "Equipo '{$nombreEquipo}' eliminado correctamente.");
        } catch (\Exception $e) {
            return redirect()->route('equipos.index')->with('error', 'Error al eliminar el equipo. Intenta de nuevo.');
        }
    }
}