<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Massa;
use Illuminate\Support\Facades\DB;

// 1. Check for most common coordinates
$commonCoords = Massa::select('latitude', 'longitude', DB::raw('count(*) as total'))
    ->whereNotNull('latitude')
    ->groupBy('latitude', 'longitude')
    ->orderByDesc('total')
    ->limit(10)
    ->get();

echo "Most Common Coordinates:\n";
foreach ($commonCoords as $c) {
    echo "Lat: {$c->latitude}, Lng: {$c->longitude} - Count: {$c->total}\n";
}

// 2. Check specific recent records to see what they have
$recent = Massa::orderByDesc('updated_at')->limit(5)->get();
echo "\nRecent Records:\n";
foreach ($recent as $r) {
    echo "Name: {$r->nama_lengkap}, Address: {$r->full_address} \n   -> Coords: {$r->latitude}, {$r->longitude}\n";
}
