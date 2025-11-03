<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'view-dashboard',

            // Users
            'manage users', 'view-users', 'create-users', 'edit-users', 'delete-users',

            // Roles
            'manage roles', 'view-roles', 'create-roles', 'edit-roles', 'delete-roles',

            // Permissions
            'manage permissions', 'view-permissions', 'create-permissions', 'edit-permissions', 'delete-permissions',

            // Items
            'manage items', 'view-items', 'create-items', 'edit-items', 'delete-items',

            // Borrowings
            'manage borrowing', 'view-borrowing', 'create-borrowing', 'edit-borrowing', 'delete-borrowing',

            // Rooms
            'manage rooms', 'view-rooms', 'create-rooms', 'edit-rooms', 'delete-rooms',

            // Room Loans
            'manage room-loans', 'view-room-loans', 'create-room-loans', 'edit-room-loans', 'delete-room-loans',

            // Locations
            'manage locations', 'view-locations', 'create-locations', 'edit-locations', 'delete-locations',

        ];

        // Create permission if not exist
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'api']);
        }

        // Roles
        $superAdminRole = Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'api']);
        $adminRole      = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'api']);
        $userRole       = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'api']);

        //  Super Admin → semua akses 
        $superAdminRole->givePermissionTo(Permission::all());

        // Admin
        $adminRole->givePermissionTo([
            'view-dashboard',
            'manage users', 'view-users', 'create-users', 'edit-users', 'delete-users',
            'manage items', 'view-items', 'create-items', 'edit-items', 'delete-items',
            'manage borrowing', 'view-borrowing', 'create-borrowing', 'edit-borrowing',
            'manage locations', 'view-locations', 'create-locations', 'edit-locations', 'delete-locations',
        ]);

        // User biasa
        $userRole->givePermissionTo([
            'view-dashboard',
            'view-items',
            'view-borrowing',
            'create-borrowing'
        ]);
    }
}
