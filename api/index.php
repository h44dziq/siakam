<?php

// Vercel read-only kecuali /tmp: arahkan cache & storage Laravel ke /tmp.
$tmp = '/tmp/laravel';
foreach ([
    "$tmp/storage/app/private",
    "$tmp/storage/app/public",
    "$tmp/storage/framework/cache/data",
    "$tmp/storage/framework/sessions",
    "$tmp/storage/framework/views",
    "$tmp/storage/logs",
    "$tmp/bootstrap/cache",
] as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

putenv("APP_CONFIG_CACHE=$tmp/bootstrap/cache/config.php");
putenv("APP_EVENTS_CACHE=$tmp/bootstrap/cache/events.php");
putenv("APP_PACKAGES_CACHE=$tmp/bootstrap/cache/packages.php");
putenv("APP_ROUTES_CACHE=$tmp/bootstrap/cache/routes-v7.php");
putenv("APP_SERVICES_CACHE=$tmp/bootstrap/cache/services.php");
putenv("VIEW_COMPILED_PATH=$tmp/storage/framework/views");

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath("$tmp/storage");

$app->handleRequest(Illuminate\Http\Request::capture());
