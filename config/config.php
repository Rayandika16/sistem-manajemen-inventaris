<?php

// ============================================
// Konfigurasi Sistem Inventori - Hamparan Artha Citra
// ============================================

// --- BASE_URL (otomatis deteksi root folder project) ---
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));

    // Cari root project: cari folder 'hamparan'
    $parts = explode('/', trim($scriptDir, '/'));
    $baseParts = [];
    foreach ($parts as $part) {
        $baseParts[] = $part;
        if ($part === 'hamparan') break;
    }
    $basePath = !empty($baseParts) ? '/' . implode('/', $baseParts) : '/hamparan';

    define('BASE_URL', rtrim($protocol . '://' . $host . $basePath, '/'));
}

// --- Parameter Koneksi Database ---
mysqli_report(MYSQLI_REPORT_OFF);

$db_host = getenv('DB_HOST') ?: 'localhost';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$db_name = getenv('DB_NAME') ?: 'db_hac';

// Koneksi MySQLi
$conn = @mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Fallback host '127.0.0.1' jika 'localhost' mengalami kendala socket di beberapa OS
if (!$conn && $db_host === 'localhost') {
    $conn = @mysqli_connect('127.0.0.1', $db_user, $db_pass, $db_name);
    if ($conn) {
        $db_host = '127.0.0.1';
    }
}

// Fallback container Docker jika ada
if (!$conn && getenv('DB_HOST') === false) {
    $docker_host = 'db';
    $docker_user = 'hac_user';
    $docker_pass = getenv('DB_DOCKER_PASS') ?: '';
    if ($docker_pass) {
        $conn = @mysqli_connect($docker_host, $docker_user, $docker_pass, $db_name);
        if ($conn) {
            $db_host = $docker_host;
            $db_user = $docker_user;
            $db_pass = $docker_pass;
        }
    }
}

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// Koneksi PDO (untuk modul laporan & query terstruktur)
try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    $pdo = null;
}
