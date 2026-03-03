<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$leaders = \App\Models\LandingLeader::where('type', 'dpd')->get();
foreach ($leaders as $l) {
    echo $l->name . " | EDU: " . (is_array($l->education) ? count($l->education) : 0) . " | EXP: " . (is_array($l->experience) ? count($l->experience) : 0) . "\n";
}
