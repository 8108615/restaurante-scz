<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-fire-burner text-amber-400"></i>
                <span>Pantalla de Cocina (KDS en Vivo)</span>
            </h2>

            <div class="flex items-center gap-4">
                <button type="button" id="btn-probar-sonido" onclick="tocarCampanaCocina()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-800 hover:bg-gray-700 text-amber-400 border border-gray-700 rounded-lg text-xs font-semibold transition">
                    <i class="fas fa-volume-up"></i> Probar Timbre
                </button>
                <span class="text-xs text-gray-400 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    Actualización automática cada 15 seg.
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($pedidos->isEmpty())
                <div class="bg-gray-900 border border-gray-800 rounded-2xl p-12 text-center space-y-3">
                    <div class="w-14 h-14 mx-auto rounded-full bg-emerald-500/15 text-emerald-400 flex items-center justify-center text-2xl">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white">¡Cocina al día!</h3>
                    <p class="text-sm text-gray-400">No hay comandas pendientes en este momento.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($pedidos as $pedido)
                    @php
                        $esNuevo = $pedido->estado === 'pendiente';
                        $bordeCard = $esNuevo ? 'border-amber-500/60' : 'border-sky-500/60';
                        $badgeColor = $esNuevo ? 'bg-amber-500 text-gray-950' : 'bg-sky-500 text-white';
                    @endphp
                    <div class="bg-gray-900 border-2 {{ $bordeCard }} rounded-2xl p-5 shadow-xl flex flex-col justify-between space-y-4">
                        <div>
                            <div class="flex items-center justify-between border-b border-gray-800 pb-3">
                                <span class="text-lg font-extrabold text-white">{{ $pedido->codigo }}</span>
                                <span class="px-2.5 py-0.5 rounded text-xs font-extrabold uppercase {{ $badgeColor }}">
                                    {{ $esNuevo ? 'NUEVO' : 'PREPARANDO' }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between text-xs text-gray-400 mt-3">
                                <span class="font-bold text-amber-400 flex items-center gap-1.5">
                                    <i class="fas fa-chair"></i>
                                    {{ $pedido->mesa ? $pedido->mesa->numero : 'Para Llevar' }}
                                </span>
                                <span><i class="far fa-clock mr-1"></i> {{ $pedido->created_at->diffForHumans() }}</span>
                            </div>

                            <div class="mt-4 space-y-2">
                                @foreach($pedido->detalles as $det)
                                <div class="bg-gray-950 border border-gray-800 rounded-lg px-3 py-2.5">
                                    <div class="flex items-center gap-2.5">
                                        <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-400 font-extrabold text-xs">
                                            {{ $det->cantidad }}x
                                        </span>
                                        <span class="font-bold text-gray-100 text-sm">{{ $det->producto->nombre }}</span>
                                    </div>
                                    @if($det->notas)
                                        <p class="text-xs text-rose-400 mt-1 pl-8 font-medium">
                                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $det->notas }}
                                        </p>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-3 border-t border-gray-800">
                            @if($pedido->estado === 'pendiente')
                                <form action="{{ route('admin.cocina.estado', $pedido) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="estado" value="en_preparacion">
                                    <button type="submit"
                                            class="w-full py-2.5 bg-sky-600 hover:bg-sky-500 text-white font-bold text-sm rounded-xl shadow transition flex items-center justify-center gap-2">
                                        <i class="fas fa-fire"></i> Empezar a Preparar
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.cocina.estado', $pedido) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="estado" value="listo">
                                    <button type="submit"
                                            class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm rounded-xl shadow transition flex items-center justify-center gap-2">
                                        <i class="fas fa-check-double"></i> ¡Pedido Listo para Servir!
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        function tocarCampanaCocina() {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const notas = [880, 1174.66]; // La5 -> Re6 (Timbre de servicio)
                notas.forEach((freq, i) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, ctx.currentTime + i * 0.18);
                    gain.gain.setValueAtTime(0.3, ctx.currentTime + i * 0.18);
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + i * 0.18 + 0.45);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(ctx.currentTime + i * 0.18);
                    osc.stop(ctx.currentTime + i * 0.18 + 0.45);
                });
            } catch (e) {
                console.log('Audio bloqueado hasta interacción del usuario');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const totalActual = {{ $pedidos->count() }};
            const totalAnterior = parseInt(sessionStorage.getItem('kds_pedidos_count') || '0', 10);

            if (totalActual > totalAnterior) {
                tocarCampanaCocina();
            }
            sessionStorage.setItem('kds_pedidos_count', totalActual);

            setTimeout(() => {
                window.location.reload();
            }, 15000);
        });
    </script>
    @endpush
</x-app-layout>
