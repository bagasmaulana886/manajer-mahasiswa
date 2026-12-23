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
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->useStoragePath('/tmp');
$app->handleRequest(Request::capture());

