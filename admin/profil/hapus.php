<?php
include "../../config.php";

$tabel = $_GET['tabel'] ?? '';
$id    = $_GET['id'] ?? 0;

// --- Ambil data lama dulu untuk cek ada file upload nggak ---
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM $tabel WHERE id=$id"));

// Tentukan nama kolom file (supaya file ikut dihapus kalau ada)
$fileCol = null;
if ($tabel == "profil_desa") $fileCol = "foto";
elseif ($tabel == "perangkat_desa") $fileCol = "foto";
elseif ($tabel == "peta_administratif") $fileCol = "file_peta";
elseif ($tabel == "struktur_organisasi") $fileCol = "file_struktur";

// Hapus file dari folder kalau ada
if ($fileCol && !empty($data[$fileCol])) {
    $filePath = "../../asset/uploads/" . $data[$fileCol];
    if (file_exists($filePath)) unlink($filePath);
}

// Hapus data dari database
mysqli_query($conn, "DELETE FROM $tabel WHERE id=$id");

header("Location: index.php");
exit;
