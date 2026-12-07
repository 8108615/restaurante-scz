<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight flex items-center gap-2">
                <i class="fas fa-user-shield text-amber-400"></i>
                <span>Roles y Permisos del Sistema</span>
            </h2>

            @can('roles.crear')
            <a href="{{ route('admin.roles.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-gray-950 font-semibold text-sm rounded-lg shadow transition">
                <i class="fas fa-plus-circle"></i>
                <span>Nuevo Rol</span>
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
                                <th class="px-6 py-4">Rol</th>
                                <th class="px-6 py-4">Permisos Asignados</th>
                                <th class="px-6 py-4 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @foreach($roles as $role)
                            <tr class="hover:bg-gray-800/40 transition">
                                <td class="px-6 py-4 whitespace-nowrap align-top">
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-md text-xs font-bold
                                        {{ $role->name === 'SUPER ADMIN' ? 'bg-amber-500/15 text-amber-400 border border-amber-500/30' : 'bg-sky-500/15 text-sky-400 border border-sky-500/30' }}">
                                        <i class="fas fa-shield-alt"></i>
                                        {{ $role->name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($role->name === 'SUPER ADMIN')
                                        <span class="text-xs text-amber-400 italic">
                                            <i class="fas fa-crown mr-1"></i> Acceso total irrestricto a todos los módulos
                                        </span>
                                    @else
                                        <div class="flex flex-wrap gap-1.5">
                                            @forelse($role->permissions as $perm)
                                                <span class="px-2 py-0.5 text-xs rounded bg-gray-800 text-gray-300 border border-gray-700">
                                                    {{ $perm->name }}
                                                </span>
                                            @empty
                                                <span class="text-xs text-gray-500 italic">Sin permisos asignados</span>
                                            @endforelse
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap align-top">
                                    <div class="inline-flex items-center gap-2">
                                        @can('roles.editar')
                                        <a href="{{ route('admin.roles.edit', $role) }}"
                                           title="Configurar permisos"
                                           class="px-3 py-1.5 bg-sky-600/20 hover:bg-sky-600 text-sky-400 hover:text-white border border-sky-500/30 rounded-lg transition">
                                            <i class="fas fa-key"></i>
                                        </a>
                                        @endcan

                                        @can('roles.eliminar')
                                        @if($role->name !== 'SUPER ADMIN')
                                        <form id="delete-role-{{ $role->id }}" action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmarEliminacion('delete-role-{{ $role->id }}', '¿Eliminar el rol {{ $role->name }}?', 'Los usuarios con este rol perderán sus permisos asociados.')"
                                                    title="Eliminar rol"
                                                    class="px-3 py-1.5 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white border border-red-500/30 rounded-lg transition">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                        @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
