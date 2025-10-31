<?php
// admin/pesan/hapus_pesan.php
session_start();

// Pastikan jalur ke config.php benar (di root folder)
require_once '../../config.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_pesan = intval($_GET['id']); // Ambil ID dan pastikan integer

    // Gunakan Prepared Statement untuk keamanan
    $sql = "DELETE FROM kontak_pesan WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id_pesan);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['status_pesan'] = "Pesan dengan ID " . $id_pesan . " berhasil dihapus.";
            $_SESSION['status_type'] = "success";
        } else {
            $_SESSION['status_pesan'] = "Gagal menghapus pesan: " . mysqli_error($conn);
            $_SESSION['status_type'] = "danger";
        }
        mysqli_stmt_close($stmt);
    } else {
        $_SESSION['status_pesan'] = "Error menyiapkan query: " . mysqli_error($conn);
        $_SESSION['status_type'] = "danger";
    }
} else {
    $_SESSION['status_pesan'] = "ID pesan tidak valid.";
    $_SESSION['status_type'] = "danger";
}

// Tutup koneksi
mysqli_close($conn);

// Redirect balik ke halaman daftar pesan
header("Location: pesan_kontak.php");
exit;
