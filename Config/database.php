<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "mahasiswa";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Koneksi berhasil!"; // Tambahkan ini
} catch (PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
}
?>
