<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Cliente;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pagos = Pago::with('cliente')->orderBy('fecha_pago', 'desc')->paginate(10);
        return view('pagos.index', compact('pagos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = Cliente::orderBy('nombres')->get();
        return view('pagos.create', compact('clientes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cedula' => 'required|string|exists:clientes,cedula',
            'pago_mensual' => 'required|numeric|min:0',
            'fecha_pago' => 'required|date',
        ]);

        // Obtener la dirección IP del cliente
        $validated['direccion_ip'] = $request->ip();

        Pago::create($validated);

        return redirect()->route('pagos.index')
            ->with('success', 'Pago registrado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pago $pago)
    {
        $pago->load('cliente');
        return view('pagos.show', compact('pago'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pago $pago)
    {
        $clientes = Cliente::orderBy('nombres')->get();
        return view('pagos.edit', compact('pago', 'clientes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pago $pago)
    {
        $validated = $request->validate([
            'cedula' => 'required|string|exists:clientes,cedula',
            'pago_mensual' => 'required|numeric|min:0',
            'fecha_pago' => 'required|date',
        ]);

        // Actualizar la dirección IP del cliente
        $validated['direccion_ip'] = $request->ip();

        $pago->update($validated);

        return redirect()->route('pagos.index')
            ->with('success', 'Pago actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pago $pago)
    {
        $pago->delete();

        return redirect()->route('pagos.index')
            ->with('success', 'Pago eliminado exitosamente.');
    }
}

