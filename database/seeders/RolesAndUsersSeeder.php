<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndUsersSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permisos = [
            'usuarios.ver', 'usuarios.crear', 'usuarios.editar', 'usuarios.eliminar',
            'roles.ver', 'roles.crear', 'roles.editar', 'roles.eliminar',
            'productos.ver', 'productos.crear', 'productos.editar', 'productos.eliminar',
            'mesas.ver', 'mesas.gestionar',
            'pedidos.crear', 'pedidos.ver', 'pedidos.editar', 'pedidos.anular',
            'cocina.ver', 'cocina.despachar',
            'caja.abrir_cerrar', 'caja.cobrar', 'reportes.ver',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso]);
        }

        // SUPER ADMIN + 4 Roles operativos
        $roleSuperAdmin = Role::firstOrCreate(['name' => 'SUPER ADMIN']);
        $roleAdmin      = Role::firstOrCreate(['name' => 'ADMINISTRADOR']);
        $roleCajero     = Role::firstOrCreate(['name' => 'CAJERO']);
        $roleMesero     = Role::firstOrCreate(['name' => 'MESERO']);
        $roleCocina     = Role::firstOrCreate(['name' => 'COCINA']);

        $roleAdmin->syncPermissions([
            'usuarios.ver', 'usuarios.crear', 'usuarios.editar',
            'productos.ver', 'productos.crear', 'productos.editar', 'productos.eliminar',
            'mesas.ver', 'mesas.gestionar',
            'pedidos.ver', 'pedidos.anular',
            'caja.abrir_cerrar', 'caja.cobrar', 'reportes.ver',
        ]);

        $roleCajero->syncPermissions([
            'mesas.ver', 'pedidos.ver', 'pedidos.crear',
            'caja.abrir_cerrar', 'caja.cobrar',
        ]);

        $roleMesero->syncPermissions([
            'productos.ver', 'mesas.ver',
            'pedidos.crear', 'pedidos.ver', 'pedidos.editar',
        ]);

        $roleCocina->syncPermissions([
            'cocina.ver', 'cocina.despachar',
        ]);

        // Usuario SUPER ADMIN
        $superAdmin = User::firstOrCreate(
            ['email' => 'erick@gmail.com'],
            [
                'name'     => 'Erick Fernando Morales Gil',
                'password' => Hash::make('12345678'),
                'estado'   => true,
            ]
        );
        $superAdmin->assignRole($roleSuperAdmin);
    }
}
