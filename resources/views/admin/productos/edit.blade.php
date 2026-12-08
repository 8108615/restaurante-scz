<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-edit text-amber-400"></i>
                <span>Editar Plato: {{ $producto->nombre }}</span>
            </h2>
            <a href="{{ route('admin.productos.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-gray-800 hover:bg-gray-700 text-gray-200 text-sm rounded-lg border border-gray-700 transition">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </x-slot>

    <div class="py-8" x-data="{ controlaStock: {{ old('controla_stock', $producto->controla_stock) ? 'true' : 'false' }} }">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 border border-gray-800 shadow-xl sm:rounded-xl p-6 sm:p-8">
                <form action="{{ route('admin.productos.update', $producto) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Vista previa de Imagen Actual / Nueva -->
                    <div class="flex flex-col sm:flex-row items-center gap-6 pb-6 border-b border-gray-800">
                        <img id="preview-imagen"
                             src="{{ $producto->imagen_url }}"
                             alt="{{ $producto->nombre }}"
                             class="w-24 h-24 rounded-xl object-cover border-2 border-amber-400 shadow-lg">
                        <div class="flex-1 text-center sm:text-left">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <i class="fas fa-camera mr-1 text-amber-400"></i> Cambiar Fotografía del Plato
                            </label>
                            <input type="file" name="imagen" id="imagen" accept="image/*"
                                   class="block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-amber-500/20 file:text-amber-400 hover:file:bg-amber-500/30 cursor-pointer">
                            <p class="text-xs text-gray-500 mt-1">Deja vacío para mantener la imagen actual.</p>
                            @error('imagen') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nombre -->
                        <div>
                            <label for="nombre" class="block text-sm font-medium text-gray-300 mb-1">Nombre del Plato / Bebida *</label>
                            <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $producto->nombre) }}" required
                                   class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                            @error('nombre') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Categoría -->
                        <div>
                            <label for="categoria_id" class="block text-sm font-medium text-gray-300 mb-1">Categoría *</label>
                            <select name="categoria_id" id="categoria_id" required
                                    class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}" {{ old('categoria_id', $producto->categoria_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('categoria_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Precio en Bs. -->
                        <div>
                            <label for="precio" class="block text-sm font-medium text-gray-300 mb-1">Precio de Venta (Bs.) *</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-amber-400 font-bold text-sm">Bs.</span>
                                <input type="number" step="0.50" min="0" name="precio" id="precio" value="{{ old('precio', $producto->precio) }}" required
                                       class="w-full pl-11 rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                            </div>
                            @error('precio') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Disponibilidad -->
                        <div>
                            <label for="disponible" class="block text-sm font-medium text-gray-300 mb-1">Disponibilidad *</label>
                            <select name="disponible" id="disponible" required
                                    class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                                <option value="1" {{ old('disponible', $producto->disponible) == 1 ? 'selected' : '' }}>Disponible (En carta)</option>
                                <option value="0" {{ old('disponible', $producto->disponible) == 0 ? 'selected' : '' }}>Agotado (No disponible hoy)</option>
                            </select>
                            @error('disponible') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Control de Stock / Inventario -->
                    <div class="bg-gray-950 border border-gray-800 rounded-xl p-5 space-y-4">
                        <label class="inline-flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="controla_stock" value="1" x-model="controlaStock"
                                   class="rounded bg-gray-900 border-gray-700 text-amber-500 focus:ring-amber-500">
                            <div>
                                <span class="text-sm font-bold text-white block">Controlar Stock por Unidades</span>
                                <span class="text-xs text-gray-400">Permite reponer existencias y descontar automáticamente en cada comanda.</span>
                            </div>
                        </label>

                        <div x-show="controlaStock" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-gray-800">
                            <div>
                                <label for="stock_actual" class="block text-xs font-medium text-gray-400 mb-1">Stock Actual (Unidades) *</label>
                                <input type="number" min="0" name="stock_actual" id="stock_actual" value="{{ old('stock_actual', $producto->stock_actual) }}"
                                       class="w-full rounded-lg bg-gray-900 border-gray-700 text-white font-bold text-sm focus:border-amber-500">
                            </div>
                            <div>
                                <label for="stock_minimo" class="block text-xs font-medium text-gray-400 mb-1">Alerta de Stock Mínimo *</label>
                                <input type="number" min="0" name="stock_minimo" id="stock_minimo" value="{{ old('stock_minimo', $producto->stock_minimo) }}"
                                       class="w-full rounded-lg bg-gray-900 border-gray-700 text-amber-400 font-bold text-sm focus:border-amber-500">
                            </div>
                        </div>
                    </div>

                    <!-- Descripción -->
                    <div>
                        <label for="descripcion" class="block text-sm font-medium text-gray-300 mb-1">Descripción / Guarniciones (Opcional)</label>
                        <textarea name="descripcion" id="descripcion" rows="3"
                                  class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">{{ old('descripcion', $producto->descripcion) }}</textarea>
                        @error('descripcion') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-800">
                        <a href="{{ route('admin.productos.index') }}"
                           class="px-5 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-lg text-sm font-medium transition">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-gray-950 font-semibold rounded-lg text-sm shadow transition">
                            <i class="fas fa-sync-alt"></i> Actualizar Plato
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('imagen').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                document.getElementById('preview-imagen').src = URL.createObjectURL(file);
            }
        });
    </script>
    @endpush
</x-app-layout>
