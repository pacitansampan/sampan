<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // ---------------------
        // Buat permission contoh
        // ---------------------
        $permissions = [
            'create posts',
            'edit posts',
            'delete posts',
            'view posts',
            'manage users',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // ---------------------
        // Buat role
        // ---------------------
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $penulisRole = Role::firstOrCreate(['name' => 'penulis']);
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin']);

        // Assign permission ke role
        $adminRole->syncPermissions(['create posts', 'edit posts', 'delete posts', 'view posts']);
        $penulisRole->syncPermissions(['create posts', 'edit posts', 'view posts']);
        $superAdminRole->syncPermissions(Permission::all()); // super-admin punya semua permission

        // ---------------------
        // Buat users default
        // ---------------------
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'uid' => '0820250000001',
                'name' => 'Admin',
                'password' => bcrypt('password123'),
            ]
        );
        $admin->assignRole($adminRole);

        $penulis = User::firstOrCreate(
            ['email' => 'penulis@example.com'],
            [
                'uid' => '0820250000002',
                'name' => 'Penulis',
                'password' => bcrypt('password123'),
            ]
        );
        $penulis->assignRole($penulisRole);

        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'uid' => '0820250000003',
                'name' => 'Super Admin',
                'password' => bcrypt('password123'),
            ]
        );
        $superAdmin->assignRole($superAdminRole);
    }
}
