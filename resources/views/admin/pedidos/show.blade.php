<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-receipt text-amber-400"></i>
                <span>Comanda {{ $pedido->codigo }}</span>
                <span class="text-xs uppercase px-2.5 py-1 rounded-full bg-amber-500/15 text-amber-400 border border-amber-500/30">
                    {{ str_replace('_', ' ', $pedido->estado) }}
                </span>
            </h2>

            <div class="flex items-center gap-3">
                <button type="button" onclick="window.print()"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-gray-950 font-bold text-sm rounded-lg shadow transition">
                    <i class="fas fa-print"></i> Imprimir Pre-cuenta
                </button>
                <a href="{{ route('admin.mesas.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gray-800 hover:bg-gray-700 text-gray-200 text-sm rounded-lg border border-gray-700 transition">
                    <i class="fas fa-arrow-left"></i> Volver al Salón
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Detalle Actual del Pedido -->
            <div class="lg:col-span-2 bg-gray-900 border border-gray-800 rounded-xl p-6 shadow-xl space-y-6">
                <div class="flex flex-wrap justify-between gap-4 pb-4 border-b border-gray-800 text-sm">
                    <div>
                        <span class="text-gray-400 block text-xs">Ubicación:</span>
                        <strong class="text-white text-base">
                            {{ $pedido->mesa ? $pedido->mesa->numero . ' (' . $pedido->mesa->zona . ')' : 'Para Llevar' }}
                        </strong>
                    </div>
                    <div>
                        <span class="text-gray-400 block text-xs">Atendido por:</span>
                        <strong class="text-gray-200">{{ $pedido->usuario->name ?? 'N/A' }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-400 block text-xs">Hora de Apertura:</span>
                        <strong class="text-gray-200">{{ $pedido->created_at->format('d/m/Y H:i') }}</strong>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-300">
                        <thead class="text-xs uppercase bg-gray-800/80 text-gray-400">
                            <tr>
                                <th class="px-4 py-3">Cant.</th>
                                <th class="px-4 py-3">Plato / Bebida</th>
                                <th class="px-4 py-3 text-right">P. Unit.</th>
                                <th class="px-4 py-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @foreach($pedido->detalles as $det)
                            <tr>
                                <td class="px-4 py-3 font-bold text-amber-400">{{ $det->cantidad }}x</td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-white">{{ $det->producto->nombre }}</div>
                                    @if($det->nota_cocina)
                                        <div class="text-xs text-amber-400 italic">
                                            <i class="fas fa-comment-alt mr-1"></i>{{ $det->nota_cocina }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">Bs. {{ number_format($det->precio_unitario, 2) }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-emerald-400">
                                    Bs. {{ number_format($det->subtotal, 2) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-between items-center pt-4 border-t border-gray-800">
                    <span class="text-base font-bold text-gray-300">TOTAL CONSUMO:</span>
                    <span class="text-2xl font-bold text-emerald-400">Bs. {{ number_format($pedido->total, 2) }}</span>
                </div>
            </div>

            <!-- Panel Derecho: Agregar más platos, Cambiar Mesa y Acciones -->
            <div class="space-y-6">
                @if(!in_array($pedido->estado, ['pagado', 'anulado']))
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 shadow-xl space-y-4">
                    <h3 class="font-bold text-sm uppercase tracking-wider text-amber-400">
                        <i class="fas fa-plus-circle mr-1"></i> Agregar Más Platos
                    </h3>

                    <form action="{{ route('admin.pedidos.agregar_items', $pedido) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Plato / Bebida *</label>
                            <select name="producto_id" required
                                    class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 text-sm focus:border-amber-500">
                                @foreach($categorias as $cat)
                                    <optgroup label="{{ $cat->nombre }}">
                                        @foreach($cat->productos as $prod)
                                            <option value="{{ $prod->id }}">
                                                {{ $prod->nombre }} - Bs. {{ number_format($prod->precio, 2) }}
                                                {{ $prod->controla_stock ? "(Stock: {$prod->stock_actual})" : '' }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs text-gray-400 mb-1">Cant. *</label>
                                <input type="number" name="cantidad" value="1" min="1" required
                                       class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 text-sm">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-xs text-gray-400 mb-1">Nota Cocina</label>
                                <input type="text" name="nota_cocina" placeholder="Ej. bien cocido"
                                       class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 text-sm">
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full py-2.5 bg-amber-500 hover:bg-amber-600 text-gray-950 font-bold rounded-lg text-sm transition">
                            <i class="fas fa-plus mr-1"></i> Añadir a Comanda
                        </button>
                    </form>
                </div>

                <!-- Cambiar de Mesa -->
                @if($mesasLibres->count() > 0)
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 shadow-xl space-y-4">
                    <h3 class="font-bold text-sm uppercase tracking-wider text-sky-400">
                        <i class="fas fa-exchange-alt mr-1"></i> Cambiar de Mesa
                    </h3>

                    <form action="{{ route('admin.pedidos.cambiar_mesa', $pedido) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Trasladar cuenta a mesa libre:</label>
                            <select name="nueva_mesa_id" required
                                    class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 text-sm focus:border-sky-500">
                                @foreach($mesasLibres as $m)
                                    <option value="{{ $m->id }}">{{ $m->numero }} — {{ $m->zona }} ({{ $m->capacidad }} pers.)</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit"
                                class="w-full py-2.5 bg-sky-600/20 hover:bg-sky-600 text-sky-400 hover:text-white border border-sky-500/30 font-semibold rounded-lg text-sm transition">
                            <i class="fas fa-arrows-alt-h mr-1"></i> Confirmar Traslado
                        </button>
                    </form>
                </div>
                @endif

                <!-- Cambiar Estado -->
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 shadow-xl space-y-3">
                    <h3 class="font-bold text-sm uppercase tracking-wider text-gray-300">
                        <i class="fas fa-tasks mr-1 text-sky-400"></i> Flujo de Atención
                    </h3>

                    @if($pedido->estado !== 'entregado')
                    <form action="{{ route('admin.pedidos.estado', $pedido) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="estado" value="entregado">
                        <button type="submit"
                                class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-lg text-sm transition">
                            <i class="fas fa-concierge-bell mr-1"></i> Marcar Entregado (Pedir Cuenta)
                        </button>
                    </form>
                    @endif

                    @can('pedidos.anular')
                    <form id="anular-pedido-form" action="{{ route('admin.pedidos.estado', $pedido) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="estado" value="anulado">
                        <button type="button"
                                onclick="confirmarEliminacion('anular-pedido-form', '¿Anular comanda {{ $pedido->codigo }}?', 'Se devolverá el stock, se liberará la mesa y el pedido quedará anulado.')"
                                class="w-full py-2.5 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white border border-red-500/30 font-semibold rounded-lg text-sm transition">
                            <i class="fas fa-ban mr-1"></i> Anular Pedido
                        </button>
                    </form>
                    @endcan
                </div>
                @endif
            </div>

        </div>
    </div>

    <!-- Formato Térmico 80mm oculto en pantalla, visible solo al imprimir -->
    <div id="area-precuenta" class="hidden font-mono text-xs text-black bg-white p-4">
        <div class="text-center border-b border-dashed border-gray-400 pb-2 mb-2">
            <img src="{{ asset('images/logo-scz.png') }}" alt="Logo" class="w-14 h-14 mx-auto mb-1 rounded-full grayscale contrast-125">
            <h3 class="text-sm font-extrabold uppercase">RESTAURANTE SCZ</h3>
            <p>Santa Cruz de la Sierra - Bolivia</p>
            <p class="mt-1 font-bold">PRE-CUENTA DE CONSUMO</p>
            <p>Comanda: <strong>{{ $pedido->codigo }}</strong></p>
            <p>Fecha: {{ now()->format('d/m/Y H:i') }}</p>
        </div>

        <div class="border-b border-dashed border-gray-400 pb-2 mb-2 space-y-0.5">
            <p><strong>Ubicación:</strong> {{ $pedido->mesa ? $pedido->mesa->numero : 'Para Llevar' }}</p>
            <p><strong>Mesero:</strong> {{ $pedido->usuario->name ?? 'N/A' }}</p>
        </div>

        <table class="w-full text-left border-b border-dashed border-gray-400 pb-2 mb-2">
            <thead>
                <tr class="border-b border-gray-300">
                    <th class="py-1">Cant</th>
                    <th class="py-1">Detalle</th>
                    <th class="py-1 text-right">Subt.</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pedido->detalles as $det)
                <tr>
                    <td class="py-0.5 align-top">{{ $det->cantidad }}</td>
                    <td class="py-0.5">{{ $det->producto->nombre }}</td>
                    <td class="py-0.5 text-right align-top">{{ number_format($det->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-right space-y-1">
            <p class="text-sm font-extrabold">TOTAL A PAGAR: Bs. {{ number_format($pedido->total, 2) }}</p>
            <p class="text-[10px] mt-2">Nombre / Razón Social: ______________________</p>
            <p class="text-[10px]">NIT / CI: ___________________________________</p>
        </div>

        <div class="text-center pt-3 mt-3 border-t border-dashed border-gray-400 text-[10px]">
            <p>Documento de control interno</p>
            <p>Pase por caja para su comprobante</p>
        </div>
    </div>

    <style>
        @media print {
            body * { visibility: hidden; }
            #area-precuenta, #area-precuenta * { visibility: visible; display: block; }
            #area-precuenta table { display: table; }
            #area-precuenta thead { display: table-header-group; }
            #area-precuenta tbody { display: table-row-group; }
            #area-precuenta tr { display: table-row; }
            #area-precuenta th, #area-precuenta td { display: table-cell; }
            #area-precuenta { position: absolute; left: 0; top: 0; width: 80mm; }
        }
    </style>
</x-app-layout>
