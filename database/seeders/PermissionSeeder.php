<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role_admin = Role::updateOrCreate(
            [
                'name' => 'admin',
            ],
            [
                'name' => 'admin',
            ]
        );
        $role_walimurid = Role::updateOrCreate(
            [
                'name' => 'walimurid',
            ],
            [
                'name' => 'walimurid',
            ]
        );
        $permission = Permission::updateOrCreate(
            [
                'name' => 'dashboard',
            ],
            [
                'name' => 'dashboard',
            ]
        );
        $permission2 = Permission::updateOrCreate(
            [
                'name' => 'dashboard-wali',
            ],
            [
                'name' => 'dashboard-wali',
            ]
        );

        $role_admin->givePermissionTo($permission);
        $role_walimurid->givePermissionTo($permission2);

        $user = User::find(1);

        $user->assignRole($role_admin);
    }
}
