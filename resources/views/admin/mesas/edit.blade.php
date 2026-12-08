<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-cog text-amber-400"></i>
                <span>Configurar {{ $mesa->numero }}</span>
            </h2>
            <a href="{{ route('admin.mesas.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-gray-800 hover:bg-gray-700 text-gray-200 text-sm rounded-lg border border-gray-700 transition">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 border border-gray-800 shadow-xl sm:rounded-xl p-6 sm:p-8">
                <form action="{{ route('admin.mesas.update', $mesa) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="numero" class="block text-sm font-medium text-gray-300 mb-1">Nombre / Número de Mesa *</label>
                            <input type="text" name="numero" id="numero" value="{{ old('numero', $mesa->numero) }}" required
                                   class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                            @error('numero') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="zona" class="block text-sm font-medium text-gray-300 mb-1">Zona / Ubicación *</label>
                            <select name="zona" id="zona" required
                                    class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                                @foreach(['Salón Principal', 'Terraza', 'Salón VIP', 'Barra'] as $z)
                                    <option value="{{ $z }}" {{ old('zona', $mesa->zona) == $z ? 'selected' : '' }}>{{ $z }}</option>
                                @endforeach
                            </select>
                            @error('zona') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="capacidad" class="block text-sm font-medium text-gray-300 mb-1">Capacidad (Personas) *</label>
                            <input type="number" min="1" max="30" name="capacidad" id="capacidad" value="{{ old('capacidad', $mesa->capacidad) }}" required
                                   class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                            @error('capacidad') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="estado" class="block text-sm font-medium text-gray-300 mb-1">Estado Actual *</label>
                            <select name="estado" id="estado" required
                                    class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                                <option value="libre" {{ old('estado', $mesa->estado) == 'libre' ? 'selected' : '' }}>Libre</option>
                                <option value="ocupada" {{ old('estado', $mesa->estado) == 'ocupada' ? 'selected' : '' }}>Ocupada</option>
                                <option value="por_pagar" {{ old('estado', $mesa->estado) == 'por_pagar' ? 'selected' : '' }}>Por Pagar</option>
                            </select>
                            @error('estado') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="activa" class="block text-sm font-medium text-gray-300 mb-1">Habilitada *</label>
                            <select name="activa" id="activa" required
                                    class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                                <option value="1" {{ old('activa', $mesa->activa) == 1 ? 'selected' : '' }}>Sí (Disponible)</option>
                                <option value="0" {{ old('activa', $mesa->activa) == 0 ? 'selected' : '' }}>No (Mantenimiento)</option>
                            </select>
                            @error('activa') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-800">
                        @if($mesa->estado === 'libre')
                        <button type="button"
                                onclick="confirmarEliminacion('delete-mesa-form', '¿Eliminar {{ $mesa->numero }}?', 'Esta mesa se eliminará permanentemente.')"
                                class="px-4 py-2.5 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white border border-red-500/30 rounded-lg text-sm font-medium transition">
                            <i class="fas fa-trash-alt mr-1"></i> Eliminar Mesa
                        </button>
                        @else
                        <div></div>
                        @endif

                        <div class="flex gap-3">
                            <a href="{{ route('admin.mesas.index') }}"
                               class="px-5 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-lg text-sm font-medium transition">
                                Cancelar
                            </a>
                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-gray-950 font-semibold rounded-lg text-sm shadow transition">
                                <i class="fas fa-sync-alt"></i> Actualizar Mesa
                            </button>
                        </div>
                    </div>
                </form>

                @if($mesa->estado === 'libre')
                <form id="delete-mesa-form" action="{{ route('admin.mesas.destroy', $mesa) }}" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
