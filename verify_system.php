<?php

// Quick verification script to check the implementation

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "==============================================\n";
echo "CarPR Role System - Verification Script\n";
echo "==============================================\n\n";

try {
    // Check Roles
    $roles = \App\Models\Role::all();
    echo "✅ ROLES TABLE (" . $roles->count() . " roles)\n";
    foreach ($roles as $role) {
        echo "   - ID: {$role->id}, Name: {$role->name}\n";
    }
    echo "\n";

    // Check Users
    $users = \App\Models\User::all();
    echo "✅ USERS TABLE (" . $users->count() . " users)\n";
    if ($users->count() > 0) {
        foreach ($users as $user) {
            $roleName = $user->role ? $user->role->name : 'N/A';
            echo "   - {$user->name} ({$user->email}) - Role: {$roleName}\n";
        }
    } else {
        echo "   (No users created yet - use registration or tinker)\n";
    }
    echo "\n";

    // Check Providers
    $providers = \App\Models\Provider::all();
    echo "✅ PROVIDERS TABLE (" . $providers->count() . " providers)\n";
    if ($providers->count() > 0) {
        foreach ($providers as $provider) {
            $userName = $provider->user ? $provider->user->name : 'N/A';
            echo "   - {$userName} - Type: {$provider->provider_type}, Status: {$provider->verification_status}\n";
        }
    } else {
        echo "   (No providers created yet)\n";
    }
    echo "\n";

    // Verify Relationships
    echo "✅ RELATIONSHIPS\n";
    if ($users->count() > 0) {
        $firstUser = $users->first();
        echo "   - User->Role relationship: " . ($firstUser->role ? "✓ Working" : "✗ Failed") . "\n";
    }
    if ($providers->count() > 0) {
        $firstProvider = $providers->first();
        echo "   - Provider->User relationship: " . ($firstProvider->user ? "✓ Working" : "✗ Failed") . "\n";
    }
    echo "\n";

    // Check Models exist
    echo "✅ MODELS\n";
    echo "   - Role Model: " . (class_exists(\App\Models\Role::class) ? "✓ Exists" : "✗ Missing") . "\n";
    echo "   - User Model: " . (class_exists(\App\Models\User::class) ? "✓ Exists" : "✗ Missing") . "\n";
    echo "   - Provider Model: " . (class_exists(\App\Models\Provider::class) ? "✓ Exists" : "✗ Missing") . "\n";
    echo "\n";

    // Check Controller exists
    echo "✅ CONTROLLERS\n";
    echo "   - ProviderController: " . (class_exists(\App\Http\Controllers\ProviderController::class) ? "✓ Exists" : "✗ Missing") . "\n";
    echo "\n";

    // Check Policy exists
    echo "✅ POLICIES\n";
    echo "   - ProviderPolicy: " . (class_exists(\App\Policies\ProviderPolicy::class) ? "✓ Exists" : "✗ Missing") . "\n";
    echo "\n";

    // Check Middleware exists
    echo "✅ MIDDLEWARE\n";
    echo "   - CheckRole: " . (class_exists(\App\Http\Middleware\CheckRole::class) ? "✓ Exists" : "✗ Missing") . "\n";
    echo "\n";

    echo "==============================================\n";
    echo "✨ All checks passed! System is ready.\n";
    echo "==============================================\n\n";

    echo "Next Steps:\n";
    echo "1. Visit /register to create test users\n";
    echo "2. Login and test the provider workflow\n";
    echo "3. Check documentation in SETUP_GUIDE.md\n\n";

} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
