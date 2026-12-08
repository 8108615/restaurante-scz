<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-chart-pie text-amber-400"></i>
                <span>Reportes de Ventas y Rendimiento (Bs.)</span>
            </h2>

            <a href="{{ route('admin.reportes.exportar', ['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin]) }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-lg shadow transition">
                <i class="fas fa-file-excel"></i> Exportar Excel (CSV)
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Filtro de Fechas -->
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-5 shadow-lg">
                <form method="GET" action="{{ route('admin.reportes.index') }}" class="flex flex-col sm:flex-row sm:items-end gap-4">
                    <div class="flex-1">
                        <label for="fecha_inicio" class="block text-xs font-semibold uppercase text-gray-400 mb-1">Fecha Inicio</label>
                        <input type="date" name="fecha_inicio" id="fecha_inicio" value="{{ $fechaInicio }}"
                               class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 text-sm focus:border-amber-500">
                    </div>

                    <div class="flex-1">
                        <label for="fecha_fin" class="block text-xs font-semibold uppercase text-gray-400 mb-1">Fecha Fin</label>
                        <input type="date" name="fecha_fin" id="fecha_fin" value="{{ $fechaFin }}"
                               class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 text-sm focus:border-amber-500">
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit"
                                class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-gray-950 font-bold text-sm rounded-lg shadow transition flex items-center gap-2">
                            <i class="fas fa-filter"></i> Filtrar
                        </button>
                        <a href="{{ route('admin.reportes.index') }}"
                           class="px-4 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-300 text-sm rounded-lg border border-gray-700 transition">
                            Mes Actual
                        </a>
                    </div>
                </form>
            </div>

            <!-- Tarjetas KPI del Rango -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-5 shadow-lg">
                    <span class="text-xs font-bold uppercase text-gray-400">Ingresos Totales</span>
                    <div class="text-2xl font-extrabold text-emerald-400 mt-2">
                        Bs. {{ number_format($totalIngresos, 2) }}
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Del {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}</p>
                </div>

                <div class="bg-gray-900 border border-gray-800 rounded-xl p-5 shadow-lg">
                    <span class="text-xs font-bold uppercase text-gray-400">Cuentas Cobradas</span>
                    <div class="text-2xl font-extrabold text-white mt-2">
                        {{ $cantidadTickets }}
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Tickets emitidos en el periodo</p>
                </div>

                <div class="bg-gray-900 border border-gray-800 rounded-xl p-5 shadow-lg">
                    <span class="text-xs font-bold uppercase text-gray-400">Ticket Promedio</span>
                    <div class="text-2xl font-extrabold text-amber-400 mt-2">
                        Bs. {{ number_format($ticketPromedio, 2) }}
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Consumo promedio por cuenta</p>
                </div>

                <div class="bg-gray-900 border border-gray-800 rounded-xl p-5 shadow-lg space-y-1.5">
                    <span class="text-xs font-bold uppercase text-gray-400 block mb-2">Por Método de Pago</span>
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-400">Efectivo:</span>
                        <span class="font-bold text-emerald-400">Bs. {{ number_format($porMetodo['efectivo'], 2) }}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-400">QR Simple:</span>
                        <span class="font-bold text-sky-400">Bs. {{ number_format($porMetodo['qr'], 2) }}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-400">Tarjeta / Mixto:</span>
                        <span class="font-bold text-indigo-400">Bs. {{ number_format($porMetodo['tarjeta'] + $porMetodo['mixto'], 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Ranking de Platos Vendidos en el Periodo -->
            <div class="bg-gray-900 border border-gray-800 shadow-xl sm:rounded-xl overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-800 flex items-center justify-between">
                    <h3 class="font-bold text-sm uppercase tracking-wider text-amber-400">
                        <i class="fas fa-utensils mr-1.5"></i> Platos y Bebidas Vendidos en el Periodo
                    </h3>
                    <span class="text-xs text-gray-400">{{ $platosVendidos->sum('unidades') }} unidades totales</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-300">
                        <thead class="text-xs uppercase bg-gray-800/80 text-gray-400 border-b border-gray-700">
                            <tr>
                                <th class="px-6 py-3">#</th>
                                <th class="px-6 py-3">Plato / Producto</th>
                                <th class="px-6 py-3">Categoría</th>
                                <th class="px-6 py-3 text-center">Unidades Vendidas</th>
                                <th class="px-6 py-3 text-right">Ingresos Generados (Bs.)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @forelse($platosVendidos as $index => $item)
                            <tr class="hover:bg-gray-800/40 transition">
                                <td class="px-6 py-3.5 font-bold text-gray-500">{{ $index + 1 }}</td>
                                <td class="px-6 py-3.5 font-semibold text-white">{{ $item->producto->nombre ?? 'Producto eliminado' }}</td>
                                <td class="px-6 py-3.5 text-xs text-gray-400">{{ $item->producto->categoria->nombre ?? 'Sin categoría' }}</td>
                                <td class="px-6 py-3.5 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-500/15 text-amber-400 border border-amber-500/30">
                                        {{ $item->unidades }} unid.
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right font-bold text-emerald-400">
                                    Bs. {{ number_format($item->total_bs, 2) }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    No se registraron ventas de productos en este rango de fechas.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Listado Detallado de Tickets Emitidos -->
            <div class="bg-gray-900 border border-gray-800 shadow-xl sm:rounded-xl overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-800">
                    <h3 class="font-bold text-sm uppercase tracking-wider text-gray-300">Detalle de Comprobantes Emitidos</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-300">
                        <thead class="text-xs uppercase bg-gray-800/80 text-gray-400 border-b border-gray-700">
                            <tr>
                                <th class="px-6 py-3">Ticket</th>
                                <th class="px-6 py-3">Fecha y Hora</th>
                                <th class="px-6 py-3">Ubicación</th>
                                <th class="px-6 py-3">Cliente / NIT</th>
                                <th class="px-6 py-3 text-center">Método</th>
                                <th class="px-6 py-3">Cajero</th>
                                <th class="px-6 py-3 text-right">Total (Bs.)</th>
                                <th class="px-6 py-3 text-center">Ver</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @forelse($ventas as $venta)
                            <tr class="hover:bg-gray-800/40 transition">
                                <td class="px-6 py-3.5 font-bold text-amber-400">{{ $venta->numero_ticket }}</td>
                                <td class="px-6 py-3.5 text-xs text-gray-400">{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-3.5 text-white font-medium">
                                    {{ $venta->pedido && $venta->pedido->mesa ? $venta->pedido->mesa->numero : 'Para Llevar' }}
                                </td>
                                <td class="px-6 py-3.5 text-xs">
                                    <span class="text-gray-200 font-semibold block">{{ $venta->cliente_razon_social }}</span>
                                    <span class="text-gray-500">NIT/CI: {{ $venta->cliente_nit_ci }}</span>
                                </td>
                                <td class="px-6 py-3.5 text-center">
                                    <span class="px-2 py-0.5 rounded text-xs font-bold uppercase bg-gray-800 text-gray-300 border border-gray-700">
                                        {{ $venta->metodo_pago }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-gray-400">{{ $venta->cajero->name ?? 'N/A' }}</td>
                                <td class="px-6 py-3.5 text-right font-bold text-emerald-400">
                                    Bs. {{ number_format($venta->total, 2) }}
                                </td>
                                <td class="px-6 py-3.5 text-center">
                                    <a href="{{ route('admin.caja.ticket', $venta) }}"
                                       class="text-amber-400 hover:text-amber-300" title="Imprimir Ticket">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                    No hay comprobantes emitidos en el rango seleccionado.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
