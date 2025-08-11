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
        // User::factory(10)->create();
        $this->call([
        DrinkMenusSeeder::class,
        ]); 

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@cafe.com',
            'password' => bcrypt('passwordku'),
            'role' => 'admin'
        ]);

        User::factory()->create([
            'name' => 'Kasir',
            'email' => 'kasir@cafe.com',
            'password' => bcrypt('kasir123'),
            'role' => 'kasir'
        ]);
    }
}
