<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = ['admin','user'];
        $permissions = ['create ticket', 'read ticket', 'update ticket', 'delete ticket', 'change status ticket'];

        foreach($permissions as $permission){
            Permission::firstOrCreate(['name' => $permission]);
        }

        foreach($roles as $roleName){
            $role = Role::firstOrCreate(['name' => $roleName]);
            switch($roleName) {
                case 'admin':
                    $role->syncPermissions(Permission::all());
                    break;
                case 'user':
                    $role->syncPermissions(['create ticket', 'read ticket', 'update ticket', 'delete ticket']);
                    break;
            }
        }
    }
}
