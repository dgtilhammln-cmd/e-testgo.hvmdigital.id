<?php
/**
 * Script langsung untuk membuat akun Super Admin E-TestGo
 * Gunakan: php create_superadmin.php
 * HAPUS file ini setelah dijalankan untuk keamanan!
 */

$envFile = __DIR__ . '/.env';
$env = [];
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            [$key, $val] = explode('=', $line, 2);
            $env[trim($key)] = trim($val, " \t\n\r\0\x0B\"'");
        }
    }
}

$host     = $env['DB_HOST']     ?? '127.0.0.1';
$port     = $env['DB_PORT']     ?? '3306';
$database = $env['DB_DATABASE'] ?? '';
$username = $env['DB_USERNAME'] ?? '';
$password = $env['DB_PASSWORD'] ?? '';

echo "=== E-TestGo Super Admin Creator ===\n";
echo "Host     : $host\n";
echo "Database : $database\n";
echo "User     : $username\n\n";

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "Koneksi database berhasil!\n\n";
} catch (PDOException $e) {
    echo "Gagal koneksi database: " . $e->getMessage() . "\n";
    exit(1);
}

// Pastikan kolom role support superadmin
try {
    $pdo->exec("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin','organizer','participant') NOT NULL DEFAULT 'participant'");
    echo "Kolom role sudah mendukung superadmin\n";
} catch (Exception $e) {
    echo "role column: " . $e->getMessage() . "\n";
}

$email    = 'admin@e-testgo.hvmdigital.id';
$plainPw  = 'etestgo123!';
$hashedPw = password_hash($plainPw, PASSWORD_BCRYPT, ['cost' => 12]);
$now      = date('Y-m-d H:i:s');

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
$existing = $stmt->fetch();

if ($existing) {
    $stmt = $pdo->prepare("UPDATE users SET password = ?, role = 'superadmin', updated_at = ? WHERE email = ?");
    $stmt->execute([$hashedPw, $now, $email]);
    echo "Akun Super Admin diperbarui!\n";
} else {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, is_active, created_at, updated_at) VALUES (?, ?, ?, 'superadmin', 1, ?, ?)");
    $stmt->execute(['Super Admin E-TestGo', $email, $hashedPw, $now, $now]);
    echo "Akun Super Admin dibuat!\n";
}

echo "\n=== Akses Login Super Admin ===\n";
echo "URL      : https://e-testgo.hvmdigital.id/admin/login\n";
echo "Email    : $email\n";
echo "Password : $plainPw\n\n";
echo "PENTING: Hapus file ini dari server setelah selesai!\n";
echo "   Jalankan: rm create_superadmin.php\n";
