<?php

namespace App\Http\Controllers;

use App\Models\DetallePedido;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $fechaInicio = $request->input('fecha_inicio', now()->startOfMonth()->toDateString());
        $fechaFin = $request->input('fecha_fin', now()->toDateString());

        $ventasQuery = Venta::with(['pedido.mesa', 'pedido.usuario', 'cajero'])
            ->whereDate('created_at', '>=', $fechaInicio)
            ->whereDate('created_at', '<=', $fechaFin);

        $ventas = (clone $ventasQuery)->latest()->get();

        $totalIngresos = $ventas->sum('total');
        $cantidadTickets = $ventas->count();
        $ticketPromedio = $cantidadTickets > 0 ? $totalIngresos / $cantidadTickets : 0;

        $porMetodo = [
            'efectivo' => $ventas->where('metodo_pago', 'efectivo')->sum('total'),
            'qr'       => $ventas->where('metodo_pago', 'qr')->sum('total'),
            'tarjeta'  => $ventas->where('metodo_pago', 'tarjeta')->sum('total'),
            'mixto'    => $ventas->where('metodo_pago', 'mixto')->sum('total'),
        ];

        $platosVendidos = DetallePedido::select('producto_id', DB::raw('SUM(cantidad) as unidades'), DB::raw('SUM(subtotal) as total_bs'))
            ->whereHas('pedido', function ($q) use ($fechaInicio, $fechaFin) {
                $q->where('estado', 'pagado')
                  ->whereHas('venta', function ($vq) use ($fechaInicio, $fechaFin) {
                      $vq->whereDate('created_at', '>=', $fechaInicio)
                         ->whereDate('created_at', '<=', $fechaFin);
                  });
            })
            ->with('producto.categoria')
            ->groupBy('producto_id')
            ->orderByDesc('unidades')
            ->get();

        return view('admin.reportes.index', compact(
            'fechaInicio',
            'fechaFin',
            'ventas',
            'totalIngresos',
            'cantidadTickets',
            'ticketPromedio',
            'porMetodo',
            'platosVendidos'
        ));
    }

    public function exportarCsv(Request $request)
    {
        $fechaInicio = $request->input('fecha_inicio', now()->startOfMonth()->toDateString());
        $fechaFin = $request->input('fecha_fin', now()->toDateString());

        $ventas = Venta::with(['pedido.mesa', 'cajero'])
            ->whereDate('created_at', '>=', $fechaInicio)
            ->whereDate('created_at', '<=', $fechaFin)
            ->orderBy('created_at', 'asc')
            ->get();

        $nombreArchivo = "ventas_restaurante_scz_{$fechaInicio}_al_{$fechaFin}.csv";

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nombreArchivo\"",
        ];

        $callback = function () use ($ventas) {
            $file = fopen('php://output', 'w');
            // BOM UTF-8 para que Excel reconozca tildes y ñ correctamente
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'Ticket',
                'Fecha y Hora',
                'Ubicacion',
                'Cliente / Razon Social',
                'NIT / CI',
                'Metodo de Pago',
                'Cajero',
                'Total (Bs.)',
            ], ';');

            foreach ($ventas as $v) {
                fputcsv($file, [
                    $v->numero_ticket,
                    $v->created_at->format('d/m/Y H:i'),
                    $v->pedido && $v->pedido->mesa ? $v->pedido->mesa->numero : 'Para Llevar',
                    $v->cliente_razon_social,
                    $v->cliente_nit_ci,
                    strtoupper($v->metodo_pago),
                    $v->cajero->name ?? 'N/A',
                    number_format($v->total, 2, ',', ''),
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
