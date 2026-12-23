<?php

use Illuminate\Http\Request;

ini_set('display_errors', '0');
define('LARAVEL_START', microtime(true));
foreach (['views', 'cache', 'sessions'] as $dir) {
    $path = '/tmp/framework/'.$dir;
    if (! is_dir($path)) {
        @mkdir($path, 0700, true);
    }
}
$_SERVER['HTTPS'] = 'on';
$_SERVER['SERVER_PORT'] = 443;
// The function lives under api/, but the public front controller serves the root.
// Keep /api in the request path when Symfony detects the script base URL.
$_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = '/index.php';
require __DIR__.'/../vendor/autoload.php';
$app = // The function lives under api/, but the public front controller serves the root.
// Keep /api in the request path when Symfony detects the script base URL.
$_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = '/index.php';
require __DIR__.'/../bootstrap/app.php';
$app->useStoragePath('/tmp');
$app->handleRequest(Request::capture());


