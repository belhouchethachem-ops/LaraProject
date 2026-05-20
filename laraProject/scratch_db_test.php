<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    Illuminate\Support\Facades\DB::connection()->getPdo();
    echo "Connected successfully to " . Illuminate\Support\Facades\DB::getDatabaseName() . "\n";
} catch (\Exception $e) {
    echo "Could not connect to the database. Error: " . $e->getMessage() . "\n";
}
