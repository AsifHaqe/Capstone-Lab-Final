<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('food_items')->upsert([
            [
                'name' => 'Crispy Chicken Burger',
                'slug' => 'crispy-chicken-burger',
                'category' => 'Burgers',
                'description' => 'Golden, crunchy chicken, fresh lettuce and our house sauce.',
                'price' => 320,
                'image_url' => 'https://images.unsplash.com/photo-1606755962773-d324e0a13086?auto=format&fit=crop&w=900&q=85',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Classic Beef Burger',
                'slug' => 'classic-beef-burger',
                'category' => 'Burgers',
                'description' => 'Juicy grilled beef, melted cheese and a toasted brioche bun.',
                'price' => 380,
                'image_url' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=900&q=85',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Creamy Alfredo Pasta',
                'slug' => 'creamy-alfredo-pasta',
                'category' => 'Pasta',
                'description' => 'Silky parmesan cream sauce, herbs and a little cracked pepper.',
                'price' => 350,
                'image_url' => 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=900&q=85',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Garden Fresh Salad',
                'slug' => 'garden-fresh-salad',
                'category' => 'Fresh & light',
                'description' => 'Crisp greens, seasonal vegetables and a bright lemon dressing.',
                'price' => 240,
                'image_url' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=85',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Spiced Chicken Rice Bowl',
                'slug' => 'spiced-chicken-rice-bowl',
                'category' => 'Rice bowls',
                'description' => 'Warm, fluffy rice with tender spiced chicken and greens.',
                'price' => 290,
                'image_url' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=900&q=85',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Chocolate Fudge Brownie',
                'slug' => 'chocolate-fudge-brownie',
                'category' => 'Desserts',
                'description' => 'A rich, fudgy chocolate square baked fresh for your sweet tooth.',
                'price' => 160,
                'image_url' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=900&q=85',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ], ['slug'], ['name', 'category', 'description', 'price', 'image_url', 'is_available', 'updated_at']);
    }
}
