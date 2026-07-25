<?php

require __DIR__.'/bootstrap/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

$email = 'admin@e-testgo.hvmdigital.id';
$password = 'etestgo123!';

$existing = DB::table('users')->where('email', $email)->first();

if ($existing) {
    DB::table('users')->where('email', $email)->update([
        'password' => Hash::make($password),
        'role' => 'superadmin',
    ]);
    echo "Super Admin updated successfully!\n";
    echo "Email: $email\n";
    echo "Password: $password\n";
} else {
    DB::table('users')->insert([
        'name' => 'Super Admin E-TestGo',
        'email' => $email,
        'password' => Hash::make($password),
        'role' => 'superadmin',
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "Super Admin created successfully!\n";
    echo "Email: $email\n";
    echo "Password: $password\n";
}

echo "\n=== Daftar semua Admin/Organizer ===\n";
$admins = DB::table('users')->where('role', 'organizer')->get(['id','name','email','is_active']);
foreach ($admins as $a) {
    $status = $a->is_active ? '✅ Aktif' : '❌ Nonaktif';
    echo "ID:{$a->id} | {$a->name} | {$a->email} | {$status}\n";
}
