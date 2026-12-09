<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Order;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'recipes' => Recipe::count(),
                'published_recipes' => Recipe::where('is_published', true)->count(),
                'ingredients' => Ingredient::count(),
                'active_ingredients' => Ingredient::where('is_active', true)->count(),
                'users' => User::count(),
                'admins' => User::where('role', User::ROLE_ADMIN)->count(),
                'orders' => Order::count(),
                'pending_orders' => Order::where('status', Order::STATUS_PENDING)->count(),
            ],
            'recentOrders' => Order::query()->latest()->limit(8)->get(),
            'lowStockIngredients' => Ingredient::query()->where('is_active', true)->where('stock', '<=', 5)->orderBy('stock')->limit(8)->get(),
        ]);
    }
}
