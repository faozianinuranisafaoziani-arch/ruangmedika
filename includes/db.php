<?php
// Deteksi otomatis environment Railway atau gunakan default lokal (Laragon)
$host     = getenv('PGHOST') ?: 'localhost';
$port     = getenv('PGPORT') ?: '5432';
$dbname   = getenv('PGDATABASE') ?: 'db_ruangmedika';
$user     = getenv('PGUSER') ?: 'postgres';
$password = getenv('PGPASSWORD') ?: 'Postgres123';

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;";
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    // Fallback jika menggunakan format URL dari Railway
    $databaseUrl = getenv('DATABASE_URL');
    if ($databaseUrl) {
        $url = parse_url($databaseUrl);
        $host = $url["host"] ?? $host;
        $port = $url["port"] ?? $port;
        $dbname = ltrim($url["path"], "/");
        $user = $url["user"] ?? $user;
        $password = $url["pass"] ?? $password;

        $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;";
        $pdo = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    } else {
        die("Koneksi ke PostgreSQL gagal: " . $e->getMessage());
    }
}
?>