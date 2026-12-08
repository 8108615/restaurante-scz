<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-chair text-amber-400"></i>
                <span>Salón y Mapa de Mesas</span>
            </h2>

            <div class="flex flex-wrap items-center gap-3">
                @can('pedidos.crear')
                <a href="{{ route('admin.pedidos.create', ['tipo' => 'llevar']) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold text-sm rounded-lg shadow transition">
                    <i class="fas fa-shopping-bag"></i>
                    <span>Pedido Para Llevar</span>
                </a>
                @endcan

                @can('mesas.gestionar')
                <a href="{{ route('admin.mesas.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-gray-950 font-semibold text-sm rounded-lg shadow transition">
                    <i class="fas fa-plus-circle"></i>
                    <span>Nueva Mesa</span>
                </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-wrap items-center gap-6 bg-gray-900 border border-gray-800 px-6 py-3 rounded-xl text-xs font-medium">
                <span class="text-gray-400 uppercase tracking-wider font-bold">Estados:</span>
                <div class="flex items-center gap-2 text-emerald-400">
                    <span class="w-3 h-3 rounded-full bg-emerald-500"></span> Libre (Disponible)
                </div>
                <div class="flex items-center gap-2 text-amber-400">
                    <span class="w-3 h-3 rounded-full bg-amber-500"></span> Ocupada (En atención)
                </div>
                <div class="flex items-center gap-2 text-rose-400">
                    <span class="w-3 h-3 rounded-full bg-rose-500"></span> Por Pagar (Cuenta solicitada)
                </div>
            </div>

            @forelse($mesasPorZona as $zona => $listaMesas)
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-amber-400 mb-4 flex items-center gap-2">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>{{ $zona }}</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                    @foreach($listaMesas as $mesa)
                    @php
                        $colores = match($mesa->estado) {
                            'libre'     => 'border-emerald-500/40 bg-gray-900 hover:border-emerald-400',
                            'ocupada'   => 'border-amber-500/50 bg-amber-950/20 hover:border-amber-400',
                            'por_pagar' => 'border-rose-500/50 bg-rose-950/20 hover:border-rose-400',
                        };
                        $badge = match($mesa->estado) {
                            'libre'     => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
                            'ocupada'   => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
                            'por_pagar' => 'bg-rose-500/15 text-rose-400 border-rose-500/30',
                        };
                        $textoEstado = match($mesa->estado) {
                            'libre'     => 'Libre',
                            'ocupada'   => 'Ocupada',
                            'por_pagar' => 'Por Pagar',
                        };
                    @endphp

                    <div class="rounded-xl border {{ $colores }} p-5 shadow-lg transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-lg font-bold text-white">{{ $mesa->numero }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badge }}">
                                    {{ $textoEstado }}
                                </span>
                            </div>

                            <div class="text-xs text-gray-400 flex items-center gap-2 mb-4">
                                <i class="fas fa-users text-gray-500"></i>
                                <span>Capacidad: <strong class="text-gray-200">{{ $mesa->capacidad }} pers.</strong></span>
                            </div>

                            @if($mesa->pedidoActivo)
                            <div class="bg-gray-950/80 border border-gray-800 rounded-lg p-3 mb-4 text-xs space-y-1">
                                <div class="flex justify-between text-gray-400">
                                    <span>Comanda:</span>
                                    <span class="font-bold text-amber-400">{{ $mesa->pedidoActivo->codigo }}</span>
                                </div>
                                <div class="flex justify-between text-gray-400">
                                    <span>Consumo:</span>
                                    <span class="font-bold text-emerald-400">Bs. {{ number_format($mesa->pedidoActivo->total, 2) }}</span>
                                </div>
                            </div>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-gray-800/80 flex items-center justify-between gap-2">
                            @if($mesa->estado === 'libre' && $mesa->activa)
                                @can('pedidos.crear')
                                <a href="{{ route('admin.pedidos.create', ['mesa_id' => $mesa->id]) }}"
                                   class="flex-1 text-center py-2 px-3 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold rounded-lg transition">
                                    <i class="fas fa-plus mr-1"></i> Abrir Mesa
                                </a>
                                @endcan
                            @elseif($mesa->pedidoActivo)
                                <a href="{{ route('admin.pedidos.show', $mesa->pedidoActivo) }}"
                                   class="flex-1 text-center py-2 px-3 bg-amber-500 hover:bg-amber-600 text-gray-950 text-xs font-bold rounded-lg transition">
                                    <i class="fas fa-eye mr-1"></i> Ver Comanda
                                </a>
                            @endif

                            @can('mesas.gestionar')
                            <a href="{{ route('admin.mesas.edit', $mesa) }}"
                               title="Configurar mesa"
                               class="p-2 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-lg transition">
                                <i class="fas fa-cog"></i>
                            </a>
                            @endcan
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @empty
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-8 text-center text-gray-500">
                No hay mesas configuradas en el salón.
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
