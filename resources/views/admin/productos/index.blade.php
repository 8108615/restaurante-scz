<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-hamburger text-amber-400"></i>
                <span>Carta / Menú del Restaurante</span>
            </h2>

            <div class="flex flex-wrap items-center gap-3">
                <!-- Filtro por Categoría -->
                <form method="GET" action="{{ route('admin.productos.index') }}" class="flex items-center gap-2">
                    <select name="categoria_id" onchange="this.form.submit()"
                            class="rounded-lg bg-gray-950 border-gray-700 text-gray-200 text-sm focus:border-amber-500 focus:ring-amber-500">
                        <option value="">Todas las categorías</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->id }}" {{ request('categoria_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nombre }}
                            </option>
                        @endforeach
                    </select>
                </form>

                @can('productos.crear')
                <a href="{{ route('admin.productos.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-gray-950 font-semibold text-sm rounded-lg shadow transition">
                    <i class="fas fa-plus-circle"></i>
                    <span>Nuevo Plato / Producto</span>
                </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 border border-gray-800 shadow-xl sm:rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-300">
                        <thead class="text-xs uppercase bg-gray-800/80 text-gray-400 border-b border-gray-700">
                            <tr>
                                <th class="px-6 py-4">Plato / Producto</th>
                                <th class="px-6 py-4">Categoría</th>
                                <th class="px-6 py-4 text-right">Precio (Bs.)</th>
                                <th class="px-6 py-4 text-center">Stock</th>
                                <th class="px-6 py-4 text-center">Disponibilidad</th>
                                <th class="px-6 py-4 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @forelse($productos as $producto)
                            <tr class="hover:bg-gray-800/40 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $producto->imagen_url }}"
                                             alt="{{ $producto->nombre }}"
                                             class="w-12 h-12 rounded-lg object-cover border border-gray-700 shrink-0">
                                        <div>
                                            <div class="font-semibold text-white">{{ $producto->nombre }}</div>
                                            <div class="text-xs text-gray-400 line-clamp-1 max-w-md">
                                                {{ $producto->descripcion ?? 'Sin descripción' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-gray-800 text-amber-400 border border-gray-700">
                                        <i class="{{ $producto->categoria->icono ?? 'fas fa-utensils' }}"></i>
                                        {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <span class="font-bold text-base text-emerald-400">
                                        Bs. {{ number_format($producto->precio, 2) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @if($producto->controla_stock)
                                        @if($producto->stock_actual <= 0)
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-red-500/15 text-red-400 border border-red-500/30">
                                                Sin stock (0)
                                            </span>
                                        @elseif($producto->stock_bajo)
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-500/15 text-amber-400 border border-amber-500/30">
                                                <i class="fas fa-exclamation-triangle mr-1"></i> {{ $producto->stock_actual }} unid.
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-sky-500/15 text-sky-400 border border-sky-500/30">
                                                {{ $producto->stock_actual }} unid.
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-xs text-gray-500 italic">A la orden</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @if($producto->disponible)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Disponible
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-red-500/15 text-red-400 border border-red-500/30">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span> Agotado
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        @can('productos.editar')
                                        <a href="{{ route('admin.productos.edit', $producto) }}"
                                           title="Editar plato"
                                           class="px-3 py-1.5 bg-sky-600/20 hover:bg-sky-600 text-sky-400 hover:text-white border border-sky-500/30 rounded-lg transition">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @endcan

                                        @can('productos.eliminar')
                                        <form id="delete-prod-{{ $producto->id }}" action="{{ route('admin.productos.destroy', $producto) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmarEliminacion('delete-prod-{{ $producto->id }}', '¿Eliminar {{ $producto->nombre }}?', 'Se eliminará este producto de la carta.')"
                                                    title="Eliminar plato"
                                                    class="px-3 py-1.5 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white border border-red-500/30 rounded-lg transition">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    No hay platos o productos registrados en esta categoría.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($productos->hasPages())
                <div class="px-6 py-4 border-t border-gray-800">
                    {{ $productos->withQueryString()->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
