<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'create colocation',
            'edit colocation',
            'delete colocation',
            'view colocation',
            'manage members',
            'create expense',
            'edit expense',
            'delete expense',
            'view expense',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        $ownerRole = Role::firstOrCreate(['name' => 'owner']);
        $memberRole = Role::firstOrCreate(['name' => 'member']);

        // Assign all permissions to owner
        $ownerRole->givePermissionTo($permissions);

        // Assign limited permissions to member
        $memberRole->givePermissionTo([
            'view colocation',
            'create expense',
            'edit expense',
            'view expense',
        ]);
    }
}
