<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Chicken Burger', 'category' => 'Burger', 'price' => 180, 'available' => true],
            ['name' => 'Beef Burger', 'category' => 'Burger', 'price' => 220, 'available' => true],
            ['name' => 'Margherita Pizza', 'category' => 'Pizza', 'price' => 250, 'available' => true],
            ['name' => 'Chicken Sandwich', 'category' => 'Snacks', 'price' => 150, 'available' => true],
            ['name' => 'French Fries', 'category' => 'Snacks', 'price' => 100, 'available' => false],
            ['name' => 'Cold Coffee', 'category' => 'Drinks', 'price' => 120, 'available' => true],
        ];

        foreach ($items as $item) {
            MenuItem::updateOrCreate(
                ['name' => $item['name'], 'category' => $item['category']],
                ['price' => $item['price'], 'available' => $item['available']]
            );
        }
    }
}
