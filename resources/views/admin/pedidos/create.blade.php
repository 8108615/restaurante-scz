<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-cash-register text-amber-400"></i>
                <span>Toma de Pedido (POS)</span>
            </h2>
            <a href="{{ route('admin.mesas.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-gray-800 hover:bg-gray-700 text-gray-200 text-sm rounded-lg border border-gray-700 transition">
                <i class="fas fa-arrow-left"></i> Volver al Salón
            </a>
        </div>
    </x-slot>

    <div class="py-6" x-data="posPedido()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                <!-- Columna Izquierda: Carta / Menú por Categorías -->
                <div class="lg:col-span-7 space-y-6">
                    <!-- Pestañas de Categorías -->
                    <div class="flex flex-wrap gap-2 bg-gray-900 border border-gray-800 p-3 rounded-xl">
                        <button type="button"
                                @click="categoriaActiva = 'todas'"
                                :class="categoriaActiva === 'todas' ? 'bg-amber-500 text-gray-950 font-bold' : 'bg-gray-800 text-gray-300 hover:bg-gray-700'"
                                class="px-3.5 py-2 rounded-lg text-xs transition">
                            Todas
                        </button>
                        @foreach($categorias as $cat)
                        <button type="button"
                                @click="categoriaActiva = {{ $cat->id }}"
                                :class="categoriaActiva === {{ $cat->id }} ? 'bg-amber-500 text-gray-950 font-bold' : 'bg-gray-800 text-gray-300 hover:bg-gray-700'"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs transition">
                            <i class="{{ $cat->icono }}"></i>
                            <span>{{ $cat->nombre }}</span>
                        </button>
                        @endforeach
                    </div>

                    <!-- Cuadrícula de Platos -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($categorias as $cat)
                            @foreach($cat->productos as $prod)
                            <div x-show="categoriaActiva === 'todas' || categoriaActiva === {{ $cat->id }}"
                                 @click="agregarProducto({{ $prod->id }}, '{{ addslashes($prod->nombre) }}', {{ $prod->precio }})"
                                 class="bg-gray-900 border border-gray-800 hover:border-amber-500 rounded-xl p-4 cursor-pointer transition flex items-center gap-3 group shadow">
                                <img src="{{ $prod->imagen_url }}" alt="{{ $prod->nombre }}"
                                     class="w-16 h-16 rounded-lg object-cover border border-gray-700 shrink-0">
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-semibold text-white text-sm truncate group-hover:text-amber-400 transition">
                                        {{ $prod->nombre }}
                                    </h4>
                                    <p class="text-xs text-gray-400 line-clamp-1 mt-0.5">{{ $prod->descripcion }}</p>
                                    <div class="mt-2 flex items-center justify-between">
                                        <span class="font-bold text-emerald-400 text-sm">Bs. {{ number_format($prod->precio, 2) }}</span>
                                        <span class="text-xs bg-amber-500/20 text-amber-400 px-2 py-0.5 rounded group-hover:bg-amber-500 group-hover:text-gray-950 transition">
                                            <i class="fas fa-plus"></i> Agregar
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>

                <!-- Columna Derecha: Resumen de Comanda -->
                <div class="lg:col-span-5">
                    <form action="{{ route('admin.pedidos.store') }}" method="POST"
                          class="bg-gray-900 border border-gray-800 rounded-xl p-5 shadow-xl space-y-5 sticky top-6">
                        @csrf

                        <h3 class="font-bold text-base text-white border-b border-gray-800 pb-3 flex items-center gap-2">
                            <i class="fas fa-clipboard-list text-amber-400"></i>
                            <span>Detalle de la Comanda</span>
                        </h3>

                        <!-- Tipo y Mesa -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-1">Tipo de Pedido *</label>
                                <select name="tipo" x-model="tipoPedido"
                                        class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 text-sm focus:border-amber-500 focus:ring-amber-500">
                                    <option value="mesa">En Mesa</option>
                                    <option value="llevar">Para Llevar</option>
                                </select>
                            </div>

                            <div x-show="tipoPedido === 'mesa'">
                                <label class="block text-xs font-medium text-gray-400 mb-1">Seleccionar Mesa *</label>
                                <select name="mesa_id"
                                        class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 text-sm focus:border-amber-500 focus:ring-amber-500">
                                    @if($mesaSeleccionada)
                                        <option value="{{ $mesaSeleccionada->id }}" selected>
                                            {{ $mesaSeleccionada->numero }} ({{ $mesaSeleccionada->zona }})
                                        </option>
                                    @endif
                                    @foreach($mesasLibres as $m)
                                        @if(!$mesaSeleccionada || $mesaSeleccionada->id !== $m->id)
                                            <option value="{{ $m->id }}">{{ $m->numero }} ({{ $m->zona }})</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div x-show="tipoPedido === 'llevar'">
                                <label class="block text-xs font-medium text-gray-400 mb-1">Nombre del Cliente</label>
                                <input type="text" name="cliente_nombre" placeholder="Ej. Carlos Gómez"
                                       class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 text-sm focus:border-amber-500 focus:ring-amber-500">
                            </div>
                        </div>

                        <!-- Lista de Ítems en el Carrito -->
                        <div class="space-y-3 max-h-80 overflow-y-auto pr-1">
                            <template x-if="carrito.length === 0">
                                <div class="text-center py-8 text-gray-500 text-sm border border-dashed border-gray-800 rounded-lg">
                                    <i class="fas fa-utensils text-2xl mb-2 block text-gray-600"></i>
                                    Haz clic en los platos de la izquierda para agregarlos.
                                </div>
                            </template>

                            <template x-for="(item, index) in carrito" :key="item.producto_id">
                                <div class="bg-gray-950 border border-gray-800 rounded-lg p-3 space-y-2">
                                    <input type="hidden" :name="`items[${index}][producto_id]`" :value="item.producto_id">
                                    <input type="hidden" :name="`items[${index}][cantidad]`" :value="item.cantidad">

                                    <div class="flex items-center justify-between gap-2">
                                        <div class="font-semibold text-sm text-white" x-text="item.nombre"></div>
                                        <div class="font-bold text-sm text-emerald-400"
                                             x-text="'Bs. ' + (item.precio * item.cantidad).toFixed(2)"></div>
                                    </div>

                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <button type="button" @click="cambiarCantidad(index, -1)"
                                                    class="w-7 h-7 rounded bg-gray-800 hover:bg-gray-700 text-white font-bold">-</button>
                                            <span class="w-6 text-center text-sm font-bold text-amber-400" x-text="item.cantidad"></span>
                                            <button type="button" @click="cambiarCantidad(index, 1)"
                                                    class="w-7 h-7 rounded bg-gray-800 hover:bg-gray-700 text-white font-bold">+</button>
                                        </div>

                                        <input type="text" :name="`items[${index}][nota_cocina]`" x-model="item.nota_cocina"
                                               placeholder="Nota cocina (ej. sin cebolla)"
                                               class="flex-1 text-xs rounded bg-gray-900 border-gray-700 text-gray-200 px-2.5 py-1.5 focus:border-amber-500">

                                        <button type="button" @click="quitarItem(index)"
                                                class="text-red-400 hover:text-red-300 px-1.5">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Observaciones Generales -->
                        <div>
                            <input type="text" name="observaciones" placeholder="Observaciones generales del pedido (opcional)..."
                                   class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-200 text-xs focus:border-amber-500">
                        </div>

                        <!-- Total y Botón Enviar -->
                        <div class="pt-4 border-t border-gray-800 space-y-4">
                            <div class="flex items-center justify-between text-lg font-bold">
                                <span class="text-gray-300">TOTAL A PAGAR:</span>
                                <span class="text-2xl text-emerald-400" x-text="'Bs. ' + totalGeneral.toFixed(2)"></span>
                            </div>

                            <button type="submit" :disabled="carrito.length === 0"
                                    :class="carrito.length === 0 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-amber-600'"
                                    class="w-full py-3 bg-amber-500 text-gray-950 font-bold rounded-xl text-sm shadow-lg transition flex items-center justify-center gap-2">
                                <i class="fas fa-paper-plane"></i>
                                <span>Enviar Comanda a Cocina</span>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function posPedido() {
            return {
                categoriaActiva: 'todas',
                tipoPedido: '{{ request("tipo", "mesa") }}',
                carrito: [],

                agregarProducto(id, nombre, precio) {
                    const existente = this.carrito.find(i => i.producto_id === id);
                    if (existente) {
                        existente.cantidad++;
                    } else {
                        this.carrito.push({
                            producto_id: id,
                            nombre: nombre,
                            precio: parseFloat(precio),
                            cantidad: 1,
                            nota_cocina: ''
                        });
                    }
                },

                cambiarCantidad(index, delta) {
                    this.carrito[index].cantidad += delta;
                    if (this.carrito[index].cantidad <= 0) {
                        this.carrito.splice(index, 1);
                    }
                },

                quitarItem(index) {
                    this.carrito.splice(index, 1);
                },

                get totalGeneral() {
                    return this.carrito.reduce((sum, item) => sum + (item.precio * item.cantidad), 0);
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
