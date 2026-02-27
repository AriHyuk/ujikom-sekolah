<?php 

// Fungsi sederhana untuk meload file .env
function loadEnv($path) {
    if (!file_exists($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        $_ENV[trim($name)] = trim($value);
    }
}

// Load path dari folder root
loadEnv(__DIR__ . '/../.env');

$host = $_ENV['DB_HOST'] ?? "localhost"; 
$user = $_ENV['DB_USER'] ?? "root"; 
$pass = $_ENV['DB_PASS'] ?? ""; 
$db   = $_ENV['DB_NAME'] ?? "sekolah"; 
 
$conn = mysqli_connect($host, $user, $pass, $db); 
 
if (!$conn) { 
    die("Koneksi gagal: " . mysqli_connect_error()); 
} 
?> 