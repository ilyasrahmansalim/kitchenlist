<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Struktur InfinityFree: /htdocs/public/index.php, vendor & bootstrap ada di /htdocs/.
$base = dirname(__DIR__);

if (file_exists($maintenance = $base.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $base.'/vendor/autoload.php';

/** @var \Illuminate\Foundation\Application $app */
$app = require_once $base.'/bootstrap/app.php';

$app->handleRequest(Request::capture());
