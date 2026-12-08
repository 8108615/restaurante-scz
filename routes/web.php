<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CocinaController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CajaController;
use App\Http\Controllers\ReporteController;
use App\Models\DetallePedido;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Venta;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::get('/dashboard', function () {
    $ventasHoy = Venta::whereDate('created_at', today())->sum('total');
    $ticketsHoy = Venta::whereDate('created_at', today())->count();
    $mesasOcupadas = Mesa::where('estado', '!=', 'libre')->count();
    $totalMesas = Mesa::where('activa', true)->count();
    $pedidosCocina = Pedido::whereIn('estado', ['pendiente', 'en_preparacion'])->count();

    $platosTop = DetallePedido::select('producto_id', DB::raw('SUM(cantidad) as total_vendido'), DB::raw('SUM(subtotal) as ingresos'))
        ->whereHas('pedido', fn($q) => $q->where('estado', 'pagado'))
        ->with('producto')
        ->groupBy('producto_id')
        ->orderByDesc('total_vendido')
        ->take(5)
        ->get();

    $ultimasVentas = Venta::with(['pedido.mesa', 'cajero'])->latest()->take(6)->get();

    return view('dashboard', compact(
        'ventasHoy',
        'ticketsHoy',
        'mesasOcupadas',
        'totalMesas',
        'pedidosCocina',
        'platosTop',
        'ultimasVentas'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Grupo Administrativo (/admin/...)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('usuarios', UserController::class)
            ->parameters(['usuarios' => 'user'])
            ->middleware('permission:usuarios.ver');

        Route::resource('roles', RoleController::class)
            ->middleware('permission:roles.ver');

        Route::resource('categorias', CategoriaController::class)
            ->middleware('permission:productos.ver');

        Route::resource('productos', ProductoController::class)
            ->middleware('permission:productos.ver');

        // Salón y Mesas
        Route::resource('mesas', MesaController::class)
            ->middleware('permission:mesas.ver');

        // Pedidos / POS
        Route::resource('pedidos', PedidoController::class)
            ->only(['index', 'create', 'store', 'show'])
            ->middleware('permission:pedidos.ver');
        Route::post('pedidos/{pedido}/agregar-items', [PedidoController::class, 'agregarItems'])
            ->name('pedidos.agregar_items')
            ->middleware('permission:pedidos.editar');
        Route::patch('pedidos/{pedido}/estado', [PedidoController::class, 'cambiarEstado'])
            ->name('pedidos.estado')
            ->middleware('permission:pedidos.editar');

        Route::patch('pedidos/{pedido}/cambiar-mesa', [PedidoController::class, 'cambiarMesa'])
            ->name('pedidos.cambiar_mesa')
            ->middleware('permission:pedidos.editar');

        // Pantalla de Cocina (KDS)
        Route::get('cocina', [CocinaController::class, 'index'])
            ->name('cocina.index')
            ->middleware('permission:cocina.ver');
        Route::patch('cocina/{pedido}/estado', [CocinaController::class, 'actualizarEstado'])
            ->name('cocina.estado')
            ->middleware('permission:cocina.despachar');

        // Caja y Cobros
        Route::get('caja', [CajaController::class, 'index'])
            ->name('caja.index')
            ->middleware('permission:caja.cobrar');
        Route::post('caja/abrir', [CajaController::class, 'abrir'])
            ->name('caja.abrir')
            ->middleware('permission:caja.abrir_cerrar');
        Route::post('caja/cobrar/{pedido}', [CajaController::class, 'cobrar'])
            ->name('caja.cobrar')
            ->middleware('permission:caja.cobrar');
        Route::get('caja/ticket/{venta}', [CajaController::class, 'ticket'])
            ->name('caja.ticket')
            ->middleware('permission:caja.cobrar');
        Route::post('caja/{caja}/cerrar', [CajaController::class, 'cerrar'])
            ->name('caja.cerrar')
            ->middleware('permission:caja.abrir_cerrar');

        Route::post('caja/egreso', [CajaController::class, 'registrarEgreso'])
            ->name('caja.egreso')
            ->middleware('permission:caja.cobrar');
        Route::get('caja/{caja}/cierre-ticket', [CajaController::class, 'cierreTicket'])
            ->name('caja.cierre_ticket')
            ->middleware('permission:caja.abrir_cerrar');

        // Reportes Gerenciales
        Route::get('reportes', [ReporteController::class, 'index'])
            ->name('reportes.index')
            ->middleware('permission:reportes.ver');
        Route::get('reportes/exportar-csv', [ReporteController::class, 'exportarCsv'])
            ->name('reportes.exportar')
            ->middleware('permission:reportes.ver');

    });
});

require __DIR__.'/auth.php';
