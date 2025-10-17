<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Jalankan RoleSeeder terlebih dahulu
        $this->call(RoleSeeder::class);
        
        // Kemudian jalankan AdminUserSeeder
        $this->call(AdminUserSeeder::class);
        
        // Jalankan IIEFKuesionerSeeder
        $this->call(IIEFKuesionerSeeder::class);
        
        // Jalankan FSFIKuesionerSeeder
        $this->call(FSFIKuesionerSeeder::class);
        
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
