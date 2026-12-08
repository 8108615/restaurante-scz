<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Pedido;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CajaController extends Controller
{
    public function index()
    {
        $cajaAbierta = Caja::where('estado', 'abierta')->latest()->first();

        $pedidosPorCobrar = Pedido::with(['mesa', 'detalles.producto'])
            ->whereIn('estado', ['pendiente', 'en_preparacion', 'listo', 'entregado'])
            ->orderBy('created_at', 'asc')
            ->get();

        $historialCajas = Caja::with('usuario')->latest()->paginate(8);

        return view('admin.caja.index', compact('cajaAbierta', 'pedidosPorCobrar', 'historialCajas'));
    }

    public function abrir(Request $request)
    {
        $request->validate([
            'monto_inicial' => ['required', 'numeric', 'min:0'],
        ]);

        if (Caja::where('estado', 'abierta')->exists()) {
            return back()->with('error', 'Ya existe una caja abierta en este momento.');
        }

        Caja::create([
            'user_id'        => auth()->id(),
            'monto_inicial'  => $request->monto_inicial,
            'estado'         => 'abierta',
            'fecha_apertura' => now(),
        ]);

        return back()->with('success', 'Caja abierta correctamente.');
    }

    public function cobrar(Request $request, Pedido $pedido)
    {
        $cajaAbierta = Caja::where('estado', 'abierta')->latest()->first();

        if (!$cajaAbierta) {
            return back()->with('error', 'Debes abrir caja antes de cobrar un pedido.');
        }

        if ($pedido->estado === 'pagado') {
            return back()->with('error', 'Este pedido ya fue cobrado.');
        }

        $request->validate([
            'cliente_razon_social' => ['nullable', 'string', 'max:150'],
            'cliente_nit_ci'       => ['nullable', 'string', 'max:30'],
            'metodo_pago'          => ['required', 'in:efectivo,qr,tarjeta,mixto'],
            'monto_recibido'       => ['required', 'numeric', 'min:' . $pedido->total],
        ]);

        $ventaCreada = DB::transaction(function () use ($request, $pedido, $cajaAbierta) {
            $ultimoId = (Venta::max('id') ?? 0) + 1;
            $ticket = 'TCK-' . str_pad($ultimoId, 5, '0', STR_PAD_LEFT);
            $cambio = max(0, $request->monto_recibido - $pedido->total);

            $venta = Venta::create([
                'numero_ticket'        => $ticket,
                'pedido_id'            => $pedido->id,
                'caja_id'              => $cajaAbierta->id,
                'user_id'              => auth()->id(),
                'cliente_razon_social' => strtoupper($request->cliente_razon_social ?: 'SIN NOMBRE'),
                'cliente_nit_ci'       => $request->cliente_nit_ci ?: '0',
                'metodo_pago'          => $request->metodo_pago,
                'total'                => $pedido->total,
                'monto_recibido'       => $request->monto_recibido,
                'cambio'               => $cambio,
            ]);

            $pedido->update(['estado' => 'pagado']);

            if ($pedido->mesa_id) {
                $pedido->mesa->update(['estado' => 'libre']);
            }

            $cajaAbierta->increment('total_ventas', $pedido->total);

            return $venta;
        });

        return redirect()->route('admin.caja.ticket', $ventaCreada)
            ->with('success', 'Cobro registrado. Mesa liberada.');
    }

    public function ticket(Venta $venta)
    {
        $venta->load(['pedido.mesa', 'pedido.detalles.producto', 'cajero']);
        return view('admin.caja.ticket', compact('venta'));
    }

    public function cerrar(Request $request, Caja $caja)
    {
        if ($caja->estado === 'cerrada') {
            return back()->with('error', 'Esta caja ya está cerrada.');
        }

        $montoFinal = $caja->monto_inicial + $caja->total_ventas;

        $caja->update([
            'monto_final'   => $montoFinal,
            'estado'        => 'cerrada',
            'fecha_cierre'  => now(),
            'observaciones' => $request->observaciones,
        ]);

        return back()->with('success', 'Arqueo y cierre de caja completado.');
    }
}
