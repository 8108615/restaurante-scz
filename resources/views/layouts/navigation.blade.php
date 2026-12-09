<nav x-data="{ open: false }" class="bg-gray-900 border-b border-gray-800">
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo Restaurante SCZ -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 text-amber-400 font-bold text-lg whitespace-nowrap">
                        <img src="{{ asset('images/logo-scz.png') }}"
                             alt="Logo Restaurante SCZ"
                             class="w-9 h-9 rounded-full object-cover border border-amber-500/60 shadow">
                        <span>Restaurante <span class="text-white">SCZ</span></span>
                    </a>
                </div>

                <!-- Enlaces de Navegación -->
                <div class="hidden space-x-3 lg:space-x-4 sm:-my-px sm:ms-6 sm:flex items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="whitespace-nowrap">
                        <i class="fas fa-chart-line mr-1.5"></i> Panel
                    </x-nav-link>

                    @can('usuarios.ver')
                    <x-nav-link :href="route('admin.usuarios.index')" :active="request()->routeIs('admin.usuarios.*')" class="whitespace-nowrap">
                        <i class="fas fa-users mr-1.5"></i> Usuarios
                    </x-nav-link>
                    @endcan

                    @can('roles.ver')
                    <x-nav-link :href="route('admin.roles.index')" :active="request()->routeIs('admin.roles.*')" class="whitespace-nowrap">
                        <i class="fas fa-user-shield mr-1.5"></i> Roles
                    </x-nav-link>
                    @endcan

                    @can('productos.ver')
                    <x-nav-link :href="route('admin.categorias.index')" :active="request()->routeIs('admin.categorias.*')" class="whitespace-nowrap">
                        <i class="fas fa-tags mr-1.5"></i> Categorías
                    </x-nav-link>

                    <x-nav-link :href="route('admin.productos.index')" :active="request()->routeIs('admin.productos.*')" class="whitespace-nowrap">
                        <i class="fas fa-hamburger mr-1.5"></i> Carta
                    </x-nav-link>
                    @endcan

                    @can('mesas.ver')
                    <x-nav-link :href="route('admin.mesas.index')" :active="request()->routeIs('admin.mesas.*')" class="whitespace-nowrap">
                        <i class="fas fa-chair mr-1.5"></i> Mesas
                    </x-nav-link>
                    @endcan

                    @can('pedidos.ver')
                    <x-nav-link :href="route('admin.pedidos.index')" :active="request()->routeIs('admin.pedidos.*')" class="whitespace-nowrap">
                        <i class="fas fa-receipt mr-1.5"></i> Pedidos
                    </x-nav-link>
                    @endcan

                    @can('cocina.ver')
                    <x-nav-link :href="route('admin.cocina.index')" :active="request()->routeIs('admin.cocina.*')" class="whitespace-nowrap">
                        <i class="fas fa-fire-burner mr-1.5"></i> Cocina
                    </x-nav-link>
                    @endcan

                    @can('caja.cobrar')
                    <x-nav-link :href="route('admin.caja.index')" :active="request()->routeIs('admin.caja.*')" class="whitespace-nowrap">
                        <i class="fas fa-cash-register mr-1.5"></i> Caja
                    </x-nav-link>
                    @endcan

                    @can('reportes.ver')
                    <x-nav-link :href="route('admin.reportes.index')" :active="request()->routeIs('admin.reportes.*')" class="whitespace-nowrap">
                        <i class="fas fa-chart-pie mr-1.5"></i> Reportes
                    </x-nav-link>
                    @endcan
                </div>
            </div>

            <!-- Perfil de Usuario con Foto y Rol -->
            <div class="hidden sm:flex sm:items-center sm:ms-4 shrink-0">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2.5 px-3 py-1.5 border border-gray-700 text-sm leading-4 font-medium rounded-lg text-gray-200 bg-gray-800 hover:bg-gray-750 focus:outline-none transition whitespace-nowrap">
                            <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-8 h-8 rounded-full object-cover border border-amber-400">
                            <div class="text-left">
                                <div class="font-semibold text-gray-100 leading-tight text-xs">{{ Auth::user()->name }}</div>
                                <div class="text-[10px] text-amber-400 font-medium">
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
