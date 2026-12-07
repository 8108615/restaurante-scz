<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-key text-amber-400"></i>
                <span>Editar Rol: {{ $role->name }}</span>
            </h2>
            <a href="{{ route('admin.roles.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-gray-800 hover:bg-gray-700 text-gray-200 text-sm rounded-lg border border-gray-700 transition">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 border border-gray-800 shadow-xl sm:rounded-xl p-6 sm:p-8">
                <form action="{{ route('admin.roles.update', $role) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Nombre del Rol *</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}"
                               {{ $role->name === 'SUPER ADMIN' ? 'readonly' : 'required' }}
                               class="w-full md:w-1/2 rounded-lg bg-gray-950 border-gray-700 text-gray-100 uppercase focus:border-amber-500 focus:ring-amber-500">
                        @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="pt-4 border-t border-gray-800">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wider text-amber-400">
                                <i class="fas fa-list-check mr-1.5"></i> Permisos Asignados
                            </h3>
                            <button type="button" id="toggle-all" class="text-xs text-sky-400 hover:underline">
                                Marcar / Desmarcar todos
                            </button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($permissions as $modulo => $listaPermisos)
                            <div class="bg-gray-950 border border-gray-800 rounded-lg p-4">
                                <h4 class="font-bold text-xs uppercase text-gray-200 pb-2 mb-3 border-b border-gray-800 flex items-center gap-2">
                                    <i class="fas fa-folder text-amber-400"></i>
                                    <span>{{ $modulo }}</span>
                                </h4>
                                <div class="space-y-2">
                                    @foreach($listaPermisos as $permiso)
                                    <label class="flex items-center gap-2.5 text-sm text-gray-300 hover:text-white cursor-pointer">
                                        <input type="checkbox" name="permissions[]" value="{{ $permiso->name }}"
                                               {{ in_array($permiso->name, $rolePermissions) ? 'checked' : '' }}
                                               class="perm-checkbox rounded bg-gray-900 border-gray-700 text-amber-500 focus:ring-amber-500">
                                        <span>{{ $permiso->name }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-800">
                        <a href="{{ route('admin.roles.index') }}"
                           class="px-5 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-lg text-sm font-medium transition">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-gray-950 font-semibold rounded-lg text-sm shadow transition">
                            <i class="fas fa-sync-alt"></i> Actualizar Permisos
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('toggle-all').addEventListener('click', function () {
            const checkboxes = document.querySelectorAll('.perm-checkbox');
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            checkboxes.forEach(cb => cb.checked = !allChecked);
        });
    </script>
    @endpush
</x-app-layout>
