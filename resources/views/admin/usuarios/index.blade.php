<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-users text-amber-400"></i>
                <span>Gestión de Usuarios</span>
            </h2>

            @can('usuarios.crear')
            <a href="{{ route('admin.usuarios.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-gray-950 font-semibold text-sm rounded-lg shadow transition">
                <i class="fas fa-user-plus"></i>
                <span>Nuevo Usuario</span>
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
                                <th class="px-6 py-4">Usuario</th>
                                <th class="px-6 py-4">Correo Electrónico</th>
                                <th class="px-6 py-4">Rol</th>
                                <th class="px-6 py-4 text-center">Estado</th>
                                <th class="px-6 py-4 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @forelse($users as $user)
                            <tr class="hover:bg-gray-800/40 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $user->avatar_url }}"
                                             alt="{{ $user->name }}"
                                             class="w-10 h-10 rounded-full object-cover border border-gray-700">
                                        <div>
                                            <div class="font-semibold text-white">{{ $user->name }}</div>
                                            <div class="text-xs text-gray-500">ID #{{ $user->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-300">
                                    <i class="fas fa-envelope text-gray-500 mr-1.5"></i>{{ $user->email }}
                                </td>
                                <td class="px-6 py-4">
                                    @php $roleName = $user->getRoleNames()->first() ?? 'Sin Rol'; @endphp
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold
                                        {{ $roleName === 'SUPER ADMIN' ? 'bg-amber-500/15 text-amber-400 border border-amber-500/30' : 'bg-sky-500/15 text-sky-400 border border-sky-500/30' }}">
                                        <i class="fas fa-shield-alt text-[10px]"></i>
                                        {{ $roleName }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($user->estado)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Activo
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-red-500/15 text-red-400 border border-red-500/30">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span> Inactivo
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        @can('usuarios.editar')
                                        <a href="{{ route('admin.usuarios.edit', $user) }}"
                                           title="Editar usuario"
                                           class="px-3 py-1.5 bg-sky-600/20 hover:bg-sky-600 text-sky-400 hover:text-white border border-sky-500/30 rounded-lg transition">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @endcan

                                        @can('usuarios.eliminar')
                                        @if($user->id !== auth()->id())
                                        <form id="delete-user-{{ $user->id }}" action="{{ route('admin.usuarios.destroy', $user) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmarEliminacion('delete-user-{{ $user->id }}', '¿Eliminar a {{ $user->name }}?', 'Se borrará el usuario y su foto de perfil.')"
                                                    title="Eliminar usuario"
                                                    class="px-3 py-1.5 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white border border-red-500/30 rounded-lg transition">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                        @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    No hay usuarios registrados.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                <div class="px-6 py-4 border-t border-gray-800">
                    {{ $users->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
