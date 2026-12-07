<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;

/**
 * Route darurat bertoken untuk hosting tanpa SSH. Lihat .ai/skills/infinityfree-compat.md
 */
class MaintenanceController extends Controller
{
    /** aksi => daftar [perintah, argumen] */
    private const ACTIONS = [
        'config-clear' => [['config:clear', []]],
        'view-clear' => [['view:clear', []]],
        'cache-clear' => [['cache:clear', []]],
        'route-clear' => [['route:clear', []]],
        'optimize-clear' => [['optimize:clear', []]],
        'migrate' => [['migrate', ['--force' => true]]],
        'seed-content' => [
            ['db:seed', ['--class' => 'IngredientSeeder', '--force' => true]],
            ['db:seed', ['--class' => 'RecipeSeeder', '--force' => true]],
        ],
        'seed-admin' => [['db:seed', ['--class' => 'UserSeeder', '--force' => true]]],
    ];

    public function run(string $action, string $token)
    {
        $expected = (string) config('kitchenlist.maintenance_token');

        // Token kosong / pendek / salah => pura-pura tidak ada.
        if (strlen($expected) < 24 || ! hash_equals($expected, $token) || ! isset(self::ACTIONS[$action])) {
            abort(404);
        }

        $output = '';
        foreach (self::ACTIONS[$action] as [$command, $arguments]) {
            Artisan::call($command, $arguments);
            $output .= '$ php artisan '.$command."\n".Artisan::output()."\n";
        }

        return response($output, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
