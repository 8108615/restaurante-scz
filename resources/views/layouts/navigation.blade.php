<nav x-data="{ open: false }" class="bg-gray-900 border-b border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo Restaurante SCZ -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-amber-400 font-bold text-lg">
                        <i class="fas fa-utensils text-xl"></i>
                        <span>Restaurante <span class="text-white">SCZ</span></span>
                    </a>
                </div>

                <!-- Enlaces de Navegación -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        <i class="fas fa-chart-line mr-2"></i> Panel
                    </x-nav-link>

                    @can('usuarios.ver')
                    <x-nav-link :href="route('admin.usuarios.index')" :active="request()->routeIs('admin.usuarios.*')">
                        <i class="fas fa-users mr-2"></i> Usuarios
                    </x-nav-link>
                    @endcan

                    @can('roles.ver')
                    <x-nav-link :href="route('admin.roles.index')" :active="request()->routeIs('admin.roles.*')">
                        <i class="fas fa-user-shield mr-2"></i> Roles y Permisos
                    </x-nav-link>
                    @endcan

                    @can('productos.ver')
                    <x-nav-link :href="route('admin.categorias.index')" :active="request()->routeIs('admin.categorias.*')">
                        <i class="fas fa-tags mr-2"></i> Categorías
                    </x-nav-link>

                    <x-nav-link :href="route('admin.productos.index')" :active="request()->routeIs('admin.productos.*')">
                        <i class="fas fa-hamburger mr-2"></i> Carta / Menú
                    </x-nav-link>
                    @endcan
                </div>
            </div>

            <!-- Perfil de Usuario con Foto y Rol -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-3 px-3 py-1.5 border border-gray-700 text-sm leading-4 font-medium rounded-lg text-gray-200 bg-gray-800 hover:bg-gray-750 focus:outline-none transition">
                            <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-8 h-8 rounded-full object-cover border border-amber-400">
                            <div class="text-left">
                                <div class="font-semibold text-gray-100 leading-tight">{{ Auth::user()->name }}</div>
                                <div class="text-[11px] text-amber-400 font-medium">
                                    {{ Auth::user()->getRoleNames()->first() ?? 'Sin Rol' }}
                                </div>
                            </div>
                            <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            <i class="fas fa-user-cog mr-2"></i> Mi Perfil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                <i class="fas fa-sign-out-alt mr-2 text-red-400"></i> Cerrar Sesión
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>
