<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MesaController extends Controller
{
    public function index()
    {
        $mesas = Mesa::with('pedidoActivo.detalles.producto')->orderBy('zona')->orderBy('numero')->get();
        $mesasPorZona = $mesas->groupBy('zona');

        return view('admin.mesas.index', compact('mesas', 'mesasPorZona'));
    }

    public function create()
    {
        return view('admin.mesas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero'    => ['required', 'string', 'max:50', 'unique:mesas,numero'],
            'zona'      => ['required', 'string', 'max:100'],
            'capacidad' => ['required', 'integer', 'min:1', 'max:30'],
            'activa'    => ['required', 'boolean'],
        ]);

        Mesa::create([
            'numero'    => $request->numero,
            'zona'      => $request->zona,
            'capacidad' => $request->capacidad,
            'estado'    => 'libre',
            'activa'    => $request->activa,
        ]);

        return redirect()->route('admin.mesas.index')
            ->with('success', 'Mesa registrada correctamente.');
    }

    public function edit(Mesa $mesa)
    {
        return view('admin.mesas.edit', compact('mesa'));
    }

    public function update(Request $request, Mesa $mesa)
    {
        $request->validate([
            'numero'    => ['required', 'string', 'max:50', Rule::unique('mesas')->ignore($mesa->id)],
            'zona'      => ['required', 'string', 'max:100'],
            'capacidad' => ['required', 'integer', 'min:1', 'max:30'],
            'estado'    => ['required', 'in:libre,ocupada,por_pagar'],
            'activa'    => ['required', 'boolean'],
        ]);

        $mesa->update($request->only(['numero', 'zona', 'capacidad', 'estado', 'activa']));

        return redirect()->route('admin.mesas.index')
            ->with('success', 'Mesa actualizada correctamente.');
    }

    public function destroy(Mesa $mesa)
    {
        if ($mesa->estado !== 'libre') {
            return back()->with('error', 'No puedes eliminar una mesa que está ocupada o pendiente de cobro.');
        }

        $mesa->delete();

        return redirect()->route('admin.mesas.index')
            ->with('success', 'Mesa eliminada del salón.');
    }
}
