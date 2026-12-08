<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\DetallePedido;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with(['mesa', 'usuario', 'detalles.producto'])
            ->latest()
            ->paginate(12);

        return view('admin.pedidos.index', compact('pedidos'));
    }

    public function create(Request $request)
    {
        $mesaSeleccionada = $request->mesa_id ? Mesa::find($request->mesa_id) : null;
        $mesasLibres = Mesa::where('activa', true)->where('estado', 'libre')->orderBy('numero')->get();
        $categorias = Categoria::where('estado', true)
            ->with(['productos' => function ($q) {
                $q->where('disponible', true);
            }])
            ->get();

        return view('admin.pedidos.create', compact('mesaSeleccionada', 'mesasLibres', 'categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo'                   => ['required', 'in:mesa,llevar'],
            'mesa_id'                => ['nullable', 'required_if:tipo,mesa', 'exists:mesas,id'],
            'cliente_nombre'         => ['nullable', 'string', 'max:150'],
            'observaciones'          => ['nullable', 'string', 'max:500'],
            'items'                  => ['required', 'array', 'min:1'],
            'items.*.producto_id'    => ['required', 'exists:productos,id'],
            'items.*.cantidad'       => ['required', 'integer', 'min:1'],
            'items.*.nota_cocina'    => ['nullable', 'string', 'max:200'],
        ]);

        DB::transaction(function () use ($request) {
            $ultimoId = (Pedido::max('id') ?? 0) + 1;
            $codigo = 'PED-' . str_pad($ultimoId, 5, '0', STR_PAD_LEFT);

            $pedido = Pedido::create([
                'codigo'         => $codigo,
                'mesa_id'        => $request->tipo === 'mesa' ? $request->mesa_id : null,
                'user_id'        => auth()->id(),
                'tipo'           => $request->tipo,
                'cliente_nombre' => $request->cliente_nombre,
                'total'          => 0,
                'estado'         => 'pendiente',
                'observaciones'  => $request->observaciones,
            ]);

            $total = 0;

            foreach ($request->items as $item) {
                $producto = Producto::lockForUpdate()->findOrFail($item['producto_id']);

                if ($producto->controla_stock) {
                    if ($producto->stock_actual < $item['cantidad']) {
                        throw ValidationException::withMessages([
                            'items' => "Stock insuficiente para {$producto->nombre}. Disponible: {$producto->stock_actual} unid.",
                        ]);
                    }
                    $producto->decrement('stock_actual', $item['cantidad']);
                }

                $subtotal = $producto->precio * $item['cantidad'];
                $total += $subtotal;

                DetallePedido::create([
                    'pedido_id'       => $pedido->id,
                    'producto_id'     => $producto->id,
                    'cantidad'        => $item['cantidad'],
                    'precio_unitario' => $producto->precio,
                    'subtotal'        => $subtotal,
                    'nota_cocina'     => $item['nota_cocina'] ?? null,
                ]);
            }

            $pedido->update(['total' => $total]);

            if ($pedido->mesa_id) {
                Mesa::where('id', $pedido->mesa_id)->update(['estado' => 'ocupada']);
            }
        });

        return redirect()->route('admin.mesas.index')
            ->with('success', 'Comanda enviada a cocina correctamente.');
    }

    public function show(Pedido $pedido)
    {
        $pedido->load(['mesa', 'usuario', 'detalles.producto']);
        $categorias = Categoria::where('estado', true)
            ->with(['productos' => function ($q) {
                $q->where('disponible', true);
            }])
            ->get();
        $mesasLibres = Mesa::where('activa', true)->where('estado', 'libre')->orderBy('numero')->get();

        return view('admin.pedidos.show', compact('pedido', 'categorias', 'mesasLibres'));
    }

    // Agregar más platos a un pedido activo de mesa
    public function agregarItems(Request $request, Pedido $pedido)
    {
        $request->validate([
            'producto_id' => ['required', 'exists:productos,id'],
            'cantidad'    => ['required', 'integer', 'min:1'],
            'nota_cocina' => ['nullable', 'string', 'max:200'],
        ]);

        if (in_array($pedido->estado, ['pagado', 'anulado'])) {
            return back()->with('error', 'No se pueden agregar ítems a un pedido cerrado.');
        }

        DB::transaction(function () use ($request, $pedido) {
            $producto = Producto::lockForUpdate()->findOrFail($request->producto_id);

            if ($producto->controla_stock) {
                if ($producto->stock_actual < $request->cantidad) {
                    throw ValidationException::withMessages([
                        'cantidad' => "Stock insuficiente para {$producto->nombre}. Disponible: {$producto->stock_actual} unid.",
                    ]);
                }
                $producto->decrement('stock_actual', $request->cantidad);
            }

            $subtotal = $producto->precio * $request->cantidad;

            DetallePedido::create([
                'pedido_id'       => $pedido->id,
                'producto_id'     => $producto->id,
                'cantidad'        => $request->cantidad,
                'precio_unitario' => $producto->precio,
                'subtotal'        => $subtotal,
                'nota_cocina'     => $request->nota_cocina,
            ]);

            $pedido->update([
                'total'  => $pedido->detalles()->sum('subtotal'),
                'estado' => 'pendiente', // Vuelve a alertar a cocina del nuevo plato
            ]);
        });

        return back()->with('success', 'Plato agregado a la comanda.');
    }

    public function cambiarMesa(Request $request, Pedido $pedido)
    {
        $request->validate([
            'nueva_mesa_id' => ['required', 'exists:mesas,id'],
        ]);

        if (in_array($pedido->estado, ['pagado', 'anulado'])) {
            return back()->with('error', 'No se puede cambiar de mesa un pedido cerrado.');
        }

        $nuevaMesa = Mesa::findOrFail($request->nueva_mesa_id);

        if ($nuevaMesa->estado !== 'libre') {
            return back()->with('error', 'La mesa seleccionada ya está ocupada.');
        }

        DB::transaction(function () use ($pedido, $nuevaMesa) {
            if ($pedido->mesa) {
                $pedido->mesa->update(['estado' => 'libre']);
            }
            $pedido->update([
                'tipo'    => 'mesa',
                'mesa_id' => $nuevaMesa->id,
            ]);
            $nuevaMesa->update(['estado' => 'ocupada']);
        });

        return back()->with('success', "Comanda trasladada a {$nuevaMesa->numero}.");
    }

    public function cambiarEstado(Request $request, Pedido $pedido)
    {
        $request->validate([
            'estado' => ['required', 'in:pendiente,en_preparacion,listo,entregado,anulado'],
        ]);

        DB::transaction(function () use ($request, $pedido) {
            // Si se anula un pedido que no estaba anulado, devolver stock
            if ($request->estado === 'anulado' && $pedido->estado !== 'anulado') {
                foreach ($pedido->detalles as $det) {
                    if ($det->producto && $det->producto->controla_stock) {
                        $det->producto->increment('stock_actual', $det->cantidad);
                    }
                }
            }

            $pedido->update(['estado' => $request->estado]);

            if ($pedido->mesa_id) {
                if ($request->estado === 'anulado') {
                    $pedido->mesa->update(['estado' => 'libre']);
                } elseif ($request->estado === 'entregado') {
                    $pedido->mesa->update(['estado' => 'por_pagar']);
                }
            }
        });

        return back()->with('success', 'Estado del pedido actualizado.');
    }
}
