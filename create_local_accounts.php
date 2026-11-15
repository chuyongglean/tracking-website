<?php
// One-off local helper: create an admin + a regular user with hashed passwords.
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

$now = now();

// --- Admin (guard: admin, table: admins) ---
$adminEmail = 'admin@roddy.test';
$adminCols = [
    'firstName'  => 'Roddy',
    'lastName'   => 'Admin',
    'password'   => Hash::make('password'),
    'status'     => 'active',
    // The admin sidebar hides every management page unless type is
    // 'Admin'/'Super Admin' (resources/views/admin/sidebar.blade.php).
    'type'       => 'Super Admin',
    // Admin views style against 'light'/'dark'; NULL leaves the theme
    // half-applied with unreadable text.
    'dashboard_style' => 'light',
    'updated_at' => $now,
];
if (Schema::hasColumn('admins', 'enable_2fa')) {
    $adminCols['enable_2fa'] = 'disabled';
}
DB::table('admins')->updateOrInsert(['email' => $adminEmail], $adminCols + ['created_at' => $now]);
echo "Admin ready: {$adminEmail} / password\n";

// --- Regular user (guard: web, table: users) ---
$userEmail = 'user@roddy.test';
$userCols = [
    'name'              => 'Roddy User',
    'password'          => Hash::make('password'),
    'updated_at'        => $now,
    'email_verified_at' => $now,
];
foreach (['status' => 'active', 'acnt_type_active' => 'active'] as $col => $val) {
    if (Schema::hasColumn('users', $col)) {
        $userCols[$col] = $val;
    }
}
DB::table('users')->updateOrInsert(['email' => $userEmail], $userCols + ['created_at' => $now]);
echo "User ready:  {$userEmail} / password\n";
