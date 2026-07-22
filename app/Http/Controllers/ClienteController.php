<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Rules\CedulaEcuatoriana;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Clientes/index', [
            'clientes' => Cliente::orderBy('nombre')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Clientes/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
            'cedula' => ['required', 'string', 'unique:clientes', new CedulaEcuatoriana()],
            'telefono' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'unique:clientes'],
            'direccion' => ['required', 'string', 'max:255'],
            'ciudad' => ['required', 'string', 'max:255'],
        ]);

        // Generate a unique codigo for the cliente
        do {
            $codigo = 'CL' . strtoupper(Str::random(6));
        } while (Cliente::where('codigo', $codigo)->exists());

        $data['codigo'] = $codigo;

        $cliente = Cliente::create($data);

        // Return a redirect with the new cliente data so Inertia can refresh the list
        return redirect()->route('clientes.index')->with('success', 'Cliente creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        return Inertia::render('Clientes/show', [
            'cliente' => $cliente,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cliente $cliente)
    {
        return Inertia::render('Clientes/edit', [
            'cliente' => $cliente,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cliente $cliente)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
            'cedula' => ['required', 'string', 'unique:clientes,cedula,' . $cliente->id, new CedulaEcuatoriana()],
            'telefono' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'unique:clientes,email,' . $cliente->id],
            'direccion' => ['required', 'string', 'max:255'],
            'ciudad' => ['required', 'string', 'max:255'],
        ]);

        $cliente->update($data);

        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente)
    {
        try {
            $nombreCliente = $cliente->nombre . ' ' . $cliente->apellido;
            $cliente->delete();

            return redirect()->route('clientes.index')->with('success', "Cliente '{$nombreCliente}' eliminado correctamente.");
        } catch (\Exception $e) {
            return redirect()->route('clientes.index')->with('error', 'Error al eliminar el cliente.');
        }
    }
}