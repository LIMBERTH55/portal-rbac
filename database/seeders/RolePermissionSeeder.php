<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'ver-usuarios',
            'crear-usuarios',
            'editar-usuarios',
            'eliminar-usuarios',
            'gestionar-roles',
            'ver-notas',
            'crear-notas',
            'editar-notas',
            'eliminar-notas',
            'ver-todas-las-notas',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        Role::firstOrCreate(['name' => 'admin'])
            ->syncPermissions(Permission::all());

        Role::firstOrCreate(['name' => 'docente'])
            ->syncPermissions([
                'ver-usuarios',
                'ver-notas',
                'crear-notas',
                'editar-notas',
                'eliminar-notas',
                'ver-todas-las-notas',
            ]);

        Role::firstOrCreate(['name' => 'estudiante'])
            ->syncPermissions([
                'ver-notas',
                'crear-notas',
                'editar-notas',
                'eliminar-notas',
            ]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@uatf.edu.bo'],
            ['name' => 'Administrador', 'password' => Hash::make('password')],
        );
        $admin->syncRoles(['admin']);

        $docente = User::firstOrCreate(
            ['email' => 'huascar@uatf.edu.bo'],
            ['name' => 'Huascar Gonzales', 'password' => Hash::make('password')],
        );
        $docente->syncRoles(['docente']);

        $estudiante = User::firstOrCreate(
            ['email' => 'juan@uatf.edu.bo'],
            ['name' => 'Juan Flores', 'password' => Hash::make('password')],
        );
        $estudiante->syncRoles(['estudiante']);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
