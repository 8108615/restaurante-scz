<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-chart-line text-amber-400"></i>
                <span>Panel de Control — Restaurante SCZ</span>
            </h2>
            <span class="text-xs text-gray-400">
                <i class="far fa-calendar-alt mr-1 text-amber-400"></i>
                {{ now()->translatedFormat('l, d \d\e F \d\e Y') }}
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Tarjetas KPI -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase text-gray-400">Ingresos de Hoy</span>
                        <div class="w-10 h-10 rounded-lg bg-emerald-500/15 text-emerald-400 flex items-center justify-center">
                            <i class="fas fa-coins"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-extrabold text-emerald-400 mt-3">
                        Bs. {{ number_format($ventasHoy, 2) }}
                    </div>
                    <p class="text-xs text-gray-500 mt-1">{{ $ticketsHoy }} cuentas cobradas hoy</p>
                </div>

                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase text-gray-400">Ocupación Salón</span>
                        <div class="w-10 h-10 rounded-lg bg-amber-500/15 text-amber-400 flex items-center justify-center">
                            <i class="fas fa-chair"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-extrabold text-white mt-3">
                        {{ $mesasOcupadas }} / {{ $totalMesas }}
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Mesas activas en atención</p>
                </div>

                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase text-gray-400">En Cocina (KDS)</span>
                        <div class="w-10 h-10 rounded-lg bg-sky-500/15 text-sky-400 flex items-center justify-center">
                            <i class="fas fa-fire-burner"></i>
                        </div>
                    </div>
                    <div class="text-2xl font-extrabold text-sky-400 mt-3">
                        {{ $pedidosCocina }}
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Comandas pendientes o preparando</p>
                </div>

                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 shadow-lg flex flex-col justify-between">
                    <span class="text-xs font-bold uppercase text-gray-400">Accesos Directos</span>
                    <div class="grid grid-cols-2 gap-2 mt-3">
                        <a href="{{ route('admin.mesas.index') }}"
                           class="text-center py-2 px-2 bg-amber-500 hover:bg-amber-600 text-gray-950 font-bold text-xs rounded-lg transition">
                            <i class="fas fa-chair mr-1"></i> Salón
                        </a>
                        <a href="{{ route('admin.caja.index') }}"
                           class="text-center py-2 px-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-lg transition">
                            <i class="fas fa-cash-register mr-1"></i> Caja
                        </a>
                    </div>
                </div>
            </div>

            <!-- Tablas Inferiores -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Platos Más Vendidos -->
                <div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden shadow-xl">
                    <div class="px-6 py-4 border-b border-gray-800">
                        <h3 class="font-bold text-sm uppercase tracking-wider text-amber-400">
                            <i class="fas fa-trophy mr-1.5"></i> Platos Más Vendidos
                        </h3>
                    </div>
                    <div class="p-6">
                        <ul class="divide-y divide-gray-800">
                            @forelse($platosTop as $item)
                            <li class="py-3 flex items-center justify-between text-sm">
                                <div class="flex items-center gap-3">
                                    <span class="px-2.5 py-1 rounded bg-amber-500/15 text-amber-400 font-bold text-xs">
                                        {{ $item->total_vendido }} unid.
                                    </span>
                                    <span class="font-semibold text-white">{{ $item->producto->nombre ?? 'Producto' }}</span>
                                </div>
                                <span class="font-bold text-emerald-400">Bs. {{ number_format($item->ingresos, 2) }}</span>
                            </li>
                            @empty
                            <li class="py-6 text-center text-gray-500 text-sm">Aún no hay ventas cobradas registradas.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <!-- Últimos Cobros Realizados -->
                <div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden shadow-xl">
                    <div class="px-6 py-4 border-b border-gray-800">
                        <h3 class="font-bold text-sm uppercase tracking-wider text-emerald-400">
                            <i class="fas fa-receipt mr-1.5"></i> Últimos Tickets Cobrados
                        </h3>
                    </div>
                    <div class="p-6">
                        <ul class="divide-y divide-gray-800">
                            @forelse($ultimasVentas as $v)
                            <li class="py-3 flex items-center justify-between text-sm">
                                <div>
                                    <span class="font-bold text-amber-400">{{ $v->numero_ticket }}</span>
                                    <span class="text-xs text-gray-400 ml-2">
                                        {{ $v->pedido->mesa ? $v->pedido->mesa->numero : 'Para Llevar' }} • {{ strtoupper($v->metodo_pago) }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="font-bold text-emerald-400">Bs. {{ number_format($v->total, 2) }}</span>
                                    <a href="{{ route('admin.caja.ticket', $v) }}" class="text-gray-400 hover:text-white" title="Ver Ticket">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </div>
                            </li>
                            @empty
                            <li class="py-6 text-center text-gray-500 text-sm">Aún no se han emitido tickets de venta.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
