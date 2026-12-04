<?php
$host     = "localhost";
$port     = "5432";
$dbname   = "db_ruangmedika";
$user     = "postgres";
$password = "Postgres123"; // Ganti dengan password PostgreSQL di laptopmu

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;";
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    // Jika berhasil terhubung, tidak muncul error
} catch (PDOException $e) {
    die("Koneksi ke PostgreSQL gagal: " . $e->getMessage());
}
?>