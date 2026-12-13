<?php
$host = "localhost";
$db   = "db_bank_sampah";
$user = "root";
$pass = ""; // Sesuaikan jika MySQL Anda memakai password

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die("Koneksi database gagal. Periksa konfigurasi koneksi.php dan pastikan database sudah diimpor.");
}
