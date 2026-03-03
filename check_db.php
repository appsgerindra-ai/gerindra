<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "--- DB CHECK ---\n";
try {
    echo "Gallery Count: " . \App\Models\LandingGallery::count() . "\n";
    echo "News Count: " . \App\Models\LandingNews::count() . "\n";
} catch (\Exception $e) {
    echo "DB Error: " . $e->getMessage() . "\n";
}

echo "--- API CHECK ---\n";
try {
    $api = file_get_contents('http://localhost/api/v1/landing-content');
    echo "API Response Length: " . strlen($api) . "\n";
    echo "API Response Sample: " . substr($api, 0, 100) . "...\n";
} catch (\Exception $e) {
    echo "API Error: " . $e->getMessage() . "\n";
}
