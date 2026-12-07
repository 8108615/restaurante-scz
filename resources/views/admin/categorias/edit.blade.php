<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-edit text-amber-400"></i>
                <span>Editar Categoría: {{ $categoria->nombre }}</span>
            </h2>
            <a href="{{ route('admin.categorias.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-gray-800 hover:bg-gray-700 text-gray-200 text-sm rounded-lg border border-gray-700 transition">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 border border-gray-800 shadow-xl sm:rounded-xl p-6 sm:p-8">
                <form action="{{ route('admin.categorias.update', $categoria) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nombre" class="block text-sm font-medium text-gray-300 mb-1">Nombre de Categoría *</label>
                            <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $categoria->nombre) }}" required
                                   class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                            @error('nombre') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="icono" class="block text-sm font-medium text-gray-300 mb-1">Ícono FontAwesome *</label>
                            @php $iconoActual = old('icono', $categoria->icono); @endphp
                            <div class="flex items-center gap-3">
                                <div id="icono-preview" class="w-10 h-10 rounded-lg bg-amber-500/15 border border-amber-500/30 flex items-center justify-center text-amber-400 shrink-0">
                                    <i class="{{ $iconoActual }}"></i>
                                </div>
                                <select name="icono" id="icono" required
                                        class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                                    <option value="fas fa-utensils" {{ $iconoActual == 'fas fa-utensils' ? 'selected' : '' }}>Platos / Cubiertos (fa-utensils)</option>
                                    <option value="fas fa-fire" {{ $iconoActual == 'fas fa-fire' ? 'selected' : '' }}>Parrilla / Brasas (fa-fire)</option>
                                    <option value="fas fa-drumstick-bite" {{ $iconoActual == 'fas fa-drumstick-bite' ? 'selected' : '' }}>Carnes / Pollo (fa-drumstick-bite)</option>
                                    <option value="fas fa-hamburger" {{ $iconoActual == 'fas fa-hamburger' ? 'selected' : '' }}>Comida Rápida (fa-hamburger)</option>
                                    <option value="fas fa-pizza-slice" {{ $iconoActual == 'fas fa-pizza-slice' ? 'selected' : '' }}>Pizzas / Masas (fa-pizza-slice)</option>
                                    <option value="fas fa-glass-cheers" {{ $iconoActual == 'fas fa-glass-cheers' ? 'selected' : '' }}>Bebidas / Refrescos (fa-glass-cheers)</option>
                                    <option value="fas fa-beer" {{ $iconoActual == 'fas fa-beer' ? 'selected' : '' }}>Cervezas / Bar (fa-beer)</option>
                                    <option value="fas fa-ice-cream" {{ $iconoActual == 'fas fa-ice-cream' ? 'selected' : '' }}>Postres (fa-ice-cream)</option>
                                    <option value="fas fa-leaf" {{ $iconoActual == 'fas fa-leaf' ? 'selected' : '' }}>Ensaladas / Guarniciones (fa-leaf)</option>
                                </select>
                            </div>
                            @error('icono') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="descripcion" class="block text-sm font-medium text-gray-300 mb-1">Descripción (Opcional)</label>
                        <input type="text" name="descripcion" id="descripcion" value="{{ old('descripcion', $categoria->descripcion) }}"
                               class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                        @error('descripcion') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="estado" class="block text-sm font-medium text-gray-300 mb-1">Estado *</label>
                        <select name="estado" id="estado" required
                                class="w-full md:w-1/2 rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                            <option value="1" {{ old('estado', $categoria->estado) == 1 ? 'selected' : '' }}>Activa (Visible en la carta)</option>
                            <option value="0" {{ old('estado', $categoria->estado) == 0 ? 'selected' : '' }}>Inactiva (Oculta)</option>
                        </select>
                        @error('estado') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-800">
                        <a href="{{ route('admin.categorias.index') }}"
                           class="px-5 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-lg text-sm font-medium transition">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-gray-950 font-semibold rounded-lg text-sm shadow transition">
                            <i class="fas fa-sync-alt"></i> Actualizar Categoría
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('icono').addEventListener('change', function () {
            document.getElementById('icono-preview').innerHTML = `<i class="${this.value}"></i>`;
        });
    </script>
    @endpush
</x-app-layout>
