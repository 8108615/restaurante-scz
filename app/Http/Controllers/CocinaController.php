<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;

class CocinaController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with(['mesa', 'usuario', 'detalles.producto'])
            ->whereIn('estado', ['pendiente', 'en_preparacion'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('admin.cocina.index', compact('pedidos'));
    }

    public function actualizarEstado(Request $request, Pedido $pedido)
    {
        $request->validate([
            'estado' => ['required', 'in:en_preparacion,listo'],
        ]);

        $pedido->update(['estado' => $request->estado]);

        $mensaje = $request->estado === 'en_preparacion'
            ? 'Comanda marcada EN PREPARACIÓN.'
            : '¡Pedido LISTO para servir!';

        return back()->with('success', $mensaje);
    }
}
