<?php

namespace App\Http\Controllers;

use App\Models\FoodItem;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(): View
    {
        return view('welcome', [
            'foodItems' => FoodItem::query()
                ->where('is_available', true)
                ->orderBy('category')
                ->orderBy('name')
                ->get(),
        ]);
    }
}
