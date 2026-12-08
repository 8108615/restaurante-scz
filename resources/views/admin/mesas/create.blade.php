<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-plus-circle text-amber-400"></i>
                <span>Registrar Nueva Mesa</span>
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
                <form action="{{ route('admin.mesas.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="numero" class="block text-sm font-medium text-gray-300 mb-1">Nombre / Número de Mesa *</label>
                            <input type="text" name="numero" id="numero" value="{{ old('numero') }}" required
                                   placeholder="Ej. Mesa 05 o Terraza 03"
                                   class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                            @error('numero') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="zona" class="block text-sm font-medium text-gray-300 mb-1">Zona / Ubicación *</label>
                            <select name="zona" id="zona" required
                                    class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                                <option value="Salón Principal" {{ old('zona') == 'Salón Principal' ? 'selected' : '' }}>Salón Principal</option>
                                <option value="Terraza" {{ old('zona') == 'Terraza' ? 'selected' : '' }}>Terraza</option>
                                <option value="Salón VIP" {{ old('zona') == 'Salón VIP' ? 'selected' : '' }}>Salón VIP</option>
                                <option value="Barra" {{ old('zona') == 'Barra' ? 'selected' : '' }}>Barra</option>
                            </select>
                            @error('zona') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="capacidad" class="block text-sm font-medium text-gray-300 mb-1">Capacidad (Personas) *</label>
                            <input type="number" min="1" max="30" name="capacidad" id="capacidad" value="{{ old('capacidad', 4) }}" required
                                   class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                            @error('capacidad') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="activa" class="block text-sm font-medium text-gray-300 mb-1">Habilitada *</label>
                            <select name="activa" id="activa" required
                                    class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                                <option value="1" {{ old('activa', '1') == '1' ? 'selected' : '' }}>Sí (Disponible para atención)</option>
                                <option value="0" {{ old('activa') == '0' ? 'selected' : '' }}>No (En mantenimiento)</option>
                            </select>
                            @error('activa') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-800">
                        <a href="{{ route('admin.mesas.index') }}"
                           class="px-5 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-lg text-sm font-medium transition">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-gray-950 font-semibold rounded-lg text-sm shadow transition">
                            <i class="fas fa-save"></i> Guardar Mesa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
