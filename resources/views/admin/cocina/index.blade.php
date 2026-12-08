<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-fire-burner text-amber-400"></i>
                <span>Pantalla de Cocina (KDS en Vivo)</span>
            </h2>

            <span class="text-xs text-gray-400 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                Actualización automática cada 15 seg.
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($pedidos as $pedido)
                @php
                    $esPendiente = $pedido->estado === 'pendiente';
                @endphp
                <div class="rounded-xl border-2 {{ $esPendiente ? 'border-amber-500 bg-gray-900' : 'border-sky-500 bg-sky-950/20' }} shadow-xl flex flex-col justify-between overflow-hidden">
                    <div>
                        <!-- Cabecera del Ticket de Cocina -->
                        <div class="px-5 py-3 {{ $esPendiente ? 'bg-amber-500 text-gray-950' : 'bg-sky-600 text-white' }} flex items-center justify-between font-bold">
                            <span class="text-base">{{ $pedido->codigo }}</span>
                            <span class="text-xs uppercase px-2 py-0.5 rounded bg-black/20">
                                {{ $esPendiente ? 'NUEVO' : 'PREPARANDO' }}
                            </span>
                        </div>

                        <div class="p-5 space-y-4">
                            <div class="flex items-center justify-between text-xs text-gray-400 border-b border-gray-800 pb-2">
                                <span class="font-bold text-white text-sm">
                                    @if($pedido->mesa)
                                        <i class="fas fa-chair text-amber-400 mr-1"></i> {{ $pedido->mesa->numero }}
                                    @else
                                        <i class="fas fa-shopping-bag text-sky-400 mr-1"></i> PARA LLEVAR
                                    @endif
                                </span>
                                <span><i class="far fa-clock mr-1"></i>{{ $pedido->created_at->diffForHumans() }}</span>
                            </div>

                            <!-- Lista de Platos a Preparar -->
                            <ul class="space-y-3">
                                @foreach($pedido->detalles as $det)
                                <li class="bg-gray-950/80 border border-gray-800 rounded-lg p-3">
                                    <div class="flex items-start gap-2.5">
                                        <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-400 font-extrabold text-sm">
                                            {{ $det->cantidad }}x
                                        </span>
                                        <div class="flex-1">
                                            <div class="font-bold text-white text-sm">{{ $det->producto->nombre }}</div>
                                            @if($det->nota_cocina)
                                                <div class="mt-1 text-xs font-semibold text-rose-400 bg-rose-500/10 border border-rose-500/30 px-2 py-1 rounded">
                                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $det->nota_cocina }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </li>
                                @endforeach
                            </ul>

                            @if($pedido->observaciones)
                            <div class="text-xs text-amber-300 bg-amber-500/10 border border-amber-500/30 p-2.5 rounded-lg">
                                <strong>Obs:</strong> {{ $pedido->observaciones }}
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Botón de Despacho -->
                    @can('cocina.despachar')
                    <div class="p-4 bg-gray-950/60 border-t border-gray-800">
                        <form action="{{ route('admin.cocina.estado', $pedido) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            @if($esPendiente)
                                <input type="hidden" name="estado" value="en_preparacion">
                                <button type="submit"
                                        class="w-full py-2.5 bg-sky-600 hover:bg-sky-500 text-white font-bold rounded-lg text-sm transition">
                                    <i class="fas fa-fire mr-1"></i> Empezar a Preparar
                                </button>
                            @else
                                <input type="hidden" name="estado" value="listo">
                                <button type="submit"
                                        class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-lg text-sm transition">
                                    <i class="fas fa-check-double mr-1"></i> ¡Pedido Listo para Servir!
                                </button>
                            @endif
                        </form>
                    </div>
                    @endcan
                </div>
                @empty
                <div class="col-span-full bg-gray-900 border border-gray-800 rounded-xl p-12 text-center">
                    <i class="fas fa-check-circle text-4xl text-emerald-400 mb-3"></i>
                    <h3 class="text-lg font-bold text-white">¡Cocina al día!</h3>
                    <p class="text-sm text-gray-400 mt-1">No hay comandas pendientes en este momento.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        setTimeout(() => {
            window.location.reload();
        }, 15000);
    </script>
    @endpush
</x-app-layout>
