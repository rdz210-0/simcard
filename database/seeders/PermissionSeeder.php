<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions
        $permissions = [
            'products-view',
            'products-create',
            'products-edit',
            'products-destroy',
            'users-manage',
            'roles-manage',
            'permissions-manage',
            'customers-view',
            'orders-manage',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create super-admin role
        $role = Role::firstOrCreate(['name' => 'super-admin']);

        // Give all permissions to super-admin
        $role->syncPermissions(Permission::all());

        // Assign to User ID 1
        $user = User::find(1);
        if ($user) {
            $user->assignRole($role);
            $this->command->info('User ID 1 has been assigned super-admin role.');
        } else {
            $this->command->warn('User ID 1 not found. Please make sure user exists before seeding permissions.');
        }
    }
}
