<?php

// Create Admin User Script

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

echo "==============================================\n";
echo "Creating Admin User\n";
echo "==============================================\n\n";

try {
    // Get admin role
    $adminRole = Role::where('name', 'admin')->first();
    
    if (!$adminRole) {
        echo "❌ Error: Admin role not found. Please run migrations first.\n";
        exit(1);
    }
    
    // Check if admin already exists
    $existingAdmin = User::where('email', 'admin@carpr.com')->first();
    
    if ($existingAdmin) {
        echo "⚠️  Admin user already exists!\n";
        echo "Email: admin@carpr.com\n";
        echo "To reset password, delete the user first or use a different email.\n\n";
        exit(0);
    }
    
    // Create admin user
    $admin = User::create([
        'name' => 'Admin User',
        'email' => 'admin@carpr.com',
        'password' => Hash::make('password'),
        'role_id' => $adminRole->id,
        'status' => 'active',
    ]);
    
    echo "✅ Admin user created successfully!\n\n";
    echo "==============================================\n";
    echo "Login Credentials:\n";
    echo "==============================================\n";
    echo "Email:    admin@carpr.com\n";
    echo "Password: password\n";
    echo "Role:     " . $admin->role->name . "\n";
    echo "==============================================\n\n";
    echo "You can now login at: http://localhost:8000/login\n\n";
    echo "⚠️  IMPORTANT: Change the password after first login!\n\n";
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
