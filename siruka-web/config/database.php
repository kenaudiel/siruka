<?php
// Ambil baseurl dari app.php atau fallback ke default Docker port 8080
include_once $_SERVER['DOCUMENT_ROOT'] . '/config/app.php';

// Gunakan environment variables dari Docker Compose, dengan fallback lokal
$servername = getenv('DB_HOST')     ?: "db";       // <-- PENTING: Pakai "db", bukan "localhost"
$database   = getenv('DB_NAME')     ?: "dbsiruka";
$username   = getenv('DB_USER')     ?: "root";
$password   = getenv('DB_PASSWORD') ?: "";
$port       = getenv('DB_PORT')     ?: 3306;

try {
    // Hubungkan PHP ke container MySQL menggunakan port dan host Docker
    $conn = mysqli_connect($servername, $username, $password, $database, $port);
} catch (mysqli_sql_exception $e) {
    // Jika koneksi gagal, arahkan ke halaman error
    $redirect_url = isset($baseurl) ? $baseurl . '/config/error.php' : '/config/error.php';
    header('Location: ' . $redirect_url);
    exit;   
}

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

return $conn;
?>