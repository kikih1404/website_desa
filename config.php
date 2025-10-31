<?php
// ========================
// Konfigurasi Dasar
// ========================

// Tampilkan semua error saat pengembangan
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ========================
// Konfigurasi Database (Hostinger)
// ========================
$host = "localhost";
$user = "root";      
$pass = "";          
$db   = "desa_situihang";

// Buat koneksi ke database
$conn = mysqli_connect($host, $user, $pass, $db);

// Periksa koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set karakter ke UTF-8 untuk mencegah masalah karakter
mysqli_set_charset($conn, "utf8");

// ========================
// Konfigurasi URL Dasar
// ========================
// Sesuaikan dengan domain kamu
$base_url = 'https://desasituhiang.shop/';

// ========================
// Helper Function
// ========================
function asset_url($path) {
    global $base_url;
    return $base_url . 'asset/' . ltrim($path, '/');
}
?>
