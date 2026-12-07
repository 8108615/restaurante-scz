<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-user-edit text-amber-400"></i>
                <span>Editar Usuario: {{ $user->name }}</span>
            </h2>
            <a href="{{ route('admin.usuarios.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-gray-800 hover:bg-gray-700 text-gray-200 text-sm rounded-lg border border-gray-700 transition">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 border border-gray-800 shadow-xl sm:rounded-xl p-6 sm:p-8">
                <form action="{{ route('admin.usuarios.update', $user) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Vista previa de Foto Actual / Nueva -->
                    <div class="flex flex-col sm:flex-row items-center gap-6 pb-6 border-b border-gray-800">
                        <img id="preview-avatar"
                             src="{{ $user->avatar_url }}"
                             alt="{{ $user->name }}"
                             class="w-24 h-24 rounded-full object-cover border-2 border-amber-400 shadow-lg">
                        <div class="flex-1 text-center sm:text-left">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <i class="fas fa-camera mr-1 text-amber-400"></i> Cambiar Foto de Perfil
                            </label>
                            <input type="file" name="avatar" id="avatar" accept="image/*"
                                   class="block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-amber-500/20 file:text-amber-400 hover:file:bg-amber-500/30 cursor-pointer">
                            <p class="text-xs text-gray-500 mt-1">Deja vacío si deseas conservar la foto actual.</p>
                            @error('avatar') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nombre Completo -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Nombre Completo *</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                            @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Correo Electrónico -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Correo Electrónico *</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                            @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Nueva Contraseña (Opcional) -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-300 mb-1">Nueva Contraseña (Opcional)</label>
                            <input type="password" name="password" id="password"
                                   placeholder="Dejar vacío para no cambiar"
                                   class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                            @error('password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Confirmar Nueva Contraseña -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-1">Confirmar Nueva Contraseña</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                   placeholder="Repite la nueva contraseña"
                                   class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                        </div>

                        <!-- Rol -->
                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-300 mb-1">Rol del Sistema *</label>
                            @php $currentRole = old('role', $user->getRoleNames()->first()); @endphp
                            <select name="role" id="role" required
                                    class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ $currentRole == $role->name ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Estado -->
                        <div>
                            <label for="estado" class="block text-sm font-medium text-gray-300 mb-1">Estado *</label>
                            <select name="estado" id="estado" required
                                    class="w-full rounded-lg bg-gray-950 border-gray-700 text-gray-100 focus:border-amber-500 focus:ring-amber-500">
                                <option value="1" {{ old('estado', $user->estado) == 1 ? 'selected' : '' }}>Activo (Puede iniciar sesión)</option>
                                <option value="0" {{ old('estado', $user->estado) == 0 ? 'selected' : '' }}>Inactivo (Bloqueado)</option>
                            </select>
                            @error('estado') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-800">
                        <a href="{{ route('admin.usuarios.index') }}"
                           class="px-5 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-300 rounded-lg text-sm font-medium transition">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-gray-950 font-semibold rounded-lg text-sm shadow transition">
                            <i class="fas fa-sync-alt"></i> Actualizar Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('avatar').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                document.getElementById('preview-avatar').src = URL.createObjectURL(file);
            }
        });
    </script>
    @endpush
</x-app-layout>
