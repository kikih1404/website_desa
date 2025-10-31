<?php
include "../../config.php";

// Ambil parameter dari URL
$tabel = $_GET['tabel'] ?? '';
$id    = $_GET['id'] ?? 0;

// Validasi parameter
if (!$tabel || !$id) {
    die("<h3 style='color:red'>Parameter tidak lengkap.<br>Gunakan URL: hapus.php?tabel=nama_tabel&id=angka</h3>");
}

// Cek apakah data memiliki file yang terkait (gambar/peta/struktur)
$fileColumn = null;
if ($tabel == "profil_desa") {
    $fileColumn = "foto";
} elseif ($tabel == "perangkat_desa") {
    $fileColumn = "foto";
} elseif ($tabel == "peta_administratif") {
    $fileColumn = "file_peta";
} elseif ($tabel == "struktur_organisasi") {
    $fileColumn = "file_struktur";
} elseif ($tabel == "umkm") {
    $fileColumn = "gambar";
}

// Jika ada file terkait, cari dan hapus file lama
if ($fileColumn) {
    $sql_select_file = "SELECT `$fileColumn` FROM `$tabel` WHERE id=$id";
    $result_file = mysqli_query($conn, $sql_select_file);
    
    if ($result_file) {
        $fileData = mysqli_fetch_assoc($result_file);
        $fileName = $fileData[$fileColumn] ?? '';
        $filePath = "../../asset/uploads/" . $fileName;

        if (!empty($fileName) && file_exists($filePath)) {
            unlink($filePath);
        }
    }
}

// Query untuk menghapus data dari database
$sql_delete = "DELETE FROM `$tabel` WHERE id=$id";
if (mysqli_query($conn, $sql_delete)) {
    // Redirect kembali ke halaman index setelah berhasil
    header("Location: index.php");
    exit;
} else {
    // Tampilkan pesan error jika query gagal
    echo "<p style='color:red'>❌ Gagal menghapus data: " . mysqli_error($conn) . "</p>";
}
?>
