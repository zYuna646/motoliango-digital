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
        // Buat role admin jika belum ada
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        
        // Buat role user jika belum ada
        $userRole = Role::firstOrCreate(['name' => 'user']);
        
        // Disini bisa ditambahkan permission jika diperlukan
        // Contoh:
        // $permission = Permission::create(['name' => 'edit articles']);
        // $adminRole->givePermissionTo($permission);
    }
}