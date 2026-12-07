<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-tags text-amber-400"></i>
                <span>Categorías de la Carta</span>
            </h2>

            @can('productos.crear')
            <a href="{{ route('admin.categorias.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-gray-950 font-semibold text-sm rounded-lg shadow transition">
                <i class="fas fa-plus-circle"></i>
                <span>Nueva Categoría</span>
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
                                <th class="px-6 py-4">Categoría</th>
                                <th class="px-6 py-4">Descripción</th>
                                <th class="px-6 py-4 text-center">Platos / Productos</th>
                                <th class="px-6 py-4 text-center">Estado</th>
                                <th class="px-6 py-4 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @forelse($categorias as $categoria)
                            <tr class="hover:bg-gray-800/40 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-amber-400">
                                            <i class="{{ $categoria->icono }}"></i>
                                        </div>
                                        <span class="font-semibold text-white">{{ $categoria->nombre }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-400">
                                    {{ $categoria->descripcion ?? 'Sin descripción' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-gray-800 text-amber-400 border border-gray-700">
                                        {{ $categoria->productos_count }} ítems
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($categoria->estado)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Activa
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-red-500/15 text-red-400 border border-red-500/30">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span> Inactiva
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        @can('productos.editar')
                                        <a href="{{ route('admin.categorias.edit', $categoria) }}"
                                           title="Editar categoría"
                                           class="px-3 py-1.5 bg-sky-600/20 hover:bg-sky-600 text-sky-400 hover:text-white border border-sky-500/30 rounded-lg transition">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @endcan

                                        @can('productos.eliminar')
                                        <form id="delete-cat-{{ $categoria->id }}" action="{{ route('admin.categorias.destroy', $categoria) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmarEliminacion('delete-cat-{{ $categoria->id }}', '¿Eliminar {{ $categoria->nombre }}?', 'Solo se eliminará si no tiene platos asociados.')"
                                                    title="Eliminar categoría"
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
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    No hay categorías registradas.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($categorias->hasPages())
                <div class="px-6 py-4 border-t border-gray-800">
                    {{ $categorias->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
