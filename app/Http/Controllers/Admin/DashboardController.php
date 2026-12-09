<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Order;
use App\Models\Recipe;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'recipes' => Recipe::count(),
            'published_recipes' => Recipe::where('is_published', true)->count(),
            'ingredients' => Ingredient::count(),
            'active_ingredients' => Ingredient::where('is_active', true)->count(),
            'orders' => Order::count(),
            'pending_orders' => Order::where('status', Order::STATUS_PENDING)->count(),
        ];

        $lowStockIngredients = Ingredient::query()
            ->where('is_active', true)
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->limit(5)
            ->get();

        $recentOrders = Order::query()
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'lowStockIngredients' => $lowStockIngredients,
            'recentOrders' => $recentOrders,
        ]);
    }
}
