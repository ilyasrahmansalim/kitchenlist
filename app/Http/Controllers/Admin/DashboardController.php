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
                'users' => User::count(),
                'admins' => User::where('role', User::ROLE_ADMIN)->count(),
                'recipes' => Recipe::count(),
                'ingredients' => Ingredient::count(),
                'orders' => Order::count(),
            ],
            'recentUsers' => User::query()->latest()->limit(5)->get(),
        ]);
    }
}
