<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$nullLat = App\Models\Massa::whereNull('latitude')->count();
$zeroLat = App\Models\Massa::where('latitude', 0)->count();
$valid = App\Models\Massa::whereNotNull('latitude')->where('latitude', '!=', 0)->count();

echo "NULL_LAT:{$nullLat}\n";
echo "ZERO_LAT:{$zeroLat}\n";
echo "VALID:{$valid}\n";
