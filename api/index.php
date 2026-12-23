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
// Keep /api in the URI even though the function is inside api/.
$_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = '/index.php';
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->useStoragePath('/tmp');
$app->handleRequest(Request::capture());
