<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DrinkMenusSeeder extends Seeder
{
    public function run()
    {
        DB::table('drink_menus')->insert([
            [
                'name' => 'Ice Tea',
                'price' => 10000,
                'image' => 'images/lemon-tea.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Orange Juice',
                'price' => 12000,
                'image' => 'images/juice.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Americano',
                'price' => 15000,
                'image' => 'images/es-capcin.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
