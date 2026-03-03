<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;

echo "--- Fixing Admin Role ---\n";

// 1. Ensure Roles Exist
if (Role::where('name', 'super-admin')->doesntExist()) {
    echo "Creating super-admin role...\n";
    Role::create(['name' => 'super-admin']);
}

// 2. Find User
// Try to find the user from the screenshot "Administrator"
$user = User::where('name', 'Administrator')->first();

if (!$user) {
    echo "User 'Administrator' not found. Checking 'Super Admin'...\n";
    $user = User::where('name', 'Super Admin')->first();
}

if (!$user) {
    echo "User 'Super Admin' not found. Checking email 'admin@gerindra.or.id'...\n";
    $user = User::where('email', 'admin@gerindra.or.id')->first();
}

if ($user) {
    echo "Target User: " . $user->name . " (" . $user->email . ")\n";
    
    // 3. Assign Role
    if (!$user->hasRole('super-admin')) {
        echo "Assigning 'super-admin' role...\n";
        $user->assignRole('super-admin');
        echo "Role assigned.\n";
    } else {
        echo "User already has 'super-admin' role.\n";
    }
    
    // Check permissions
    echo "User Role Names: " . implode(', ', $user->getRoleNames()->toArray()) . "\n";
    
} else {
    echo "No suitable admin user found.\n";
    echo "Listing first 5 users:\n";
    foreach (User::take(5)->get() as $u) {
        echo "- ID: {$u->id}, Name: {$u->name}, Email: {$u->email}\n";
    }
}
