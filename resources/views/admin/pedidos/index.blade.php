<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-receipt text-amber-400"></i>
                <span>Historial y Control de Pedidos</span>
            </h2>

            @can('pedidos.crear')
            <a href="{{ route('admin.pedidos.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-gray-950 font-semibold text-sm rounded-lg shadow transition">
                <i class="fas fa-plus-circle"></i>
                <span>Nuevo Pedido / Comanda</span>
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 border border-gray-800 shadow-xl sm:rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-300">
                        <thead class="text-xs uppercase bg-gray-800/80 text-gray-400 border-b border-gray-700">
                            <tr>
                                <th class="px-6 py-4">Código</th>
                                <th class="px-6 py-4">Ubicación / Tipo</th>
                                <th class="px-6 py-4">Atendido por</th>
                                <th class="px-6 py-4 text-right">Total (Bs.)</th>
                                <th class="px-6 py-4 text-center">Estado</th>
                                <th class="px-6 py-4 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @forelse($pedidos as $pedido)
                            @php
                                $badgeEstado = match($pedido->estado) {
                                    'pendiente'      => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
                                    'en_preparacion' => 'bg-sky-500/15 text-sky-400 border-sky-500/30',
                                    'listo'          => 'bg-purple-500/15 text-purple-400 border-purple-500/30',
                                    'entregado'      => 'bg-indigo-500/15 text-indigo-400 border-indigo-500/30',
                                    'pagado'         => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
                                    'anulado'        => 'bg-red-500/15 text-red-400 border-red-500/30',
                                };
                            @endphp
                            <tr class="hover:bg-gray-800/40 transition">
                                <td class="px-6 py-4 font-bold text-amber-400">
                                    {{ $pedido->codigo }}
                                    <div class="text-[11px] font-normal text-gray-500">{{ $pedido->created_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($pedido->tipo === 'mesa' && $pedido->mesa)
                                        <span class="inline-flex items-center gap-1.5 text-white font-medium">
                                            <i class="fas fa-chair text-amber-400"></i> {{ $pedido->mesa->numero }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-sky-400 font-medium">
                                            <i class="fas fa-shopping-bag"></i> Para Llevar
                                        </span>
                                    @endif
                                    @if($pedido->cliente_nombre)
                                        <div class="text-xs text-gray-400">{{ $pedido->cliente_nombre }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-300">
                                    {{ $pedido->usuario->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-emerald-400">
                                    Bs. {{ number_format($pedido->total, 2) }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold uppercase border {{ $badgeEstado }}">
                                        {{ str_replace('_', ' ', $pedido->estado) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.pedidos.show', $pedido) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-500/20 hover:bg-amber-500 text-amber-400 hover:text-gray-950 border border-amber-500/30 rounded-lg text-xs font-semibold transition">
                                        <i class="fas fa-eye"></i> Detalle
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    Aún no hay pedidos registrados.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($pedidos->hasPages())
                <div class="px-6 py-4 border-t border-gray-800">
                    {{ $pedidos->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
