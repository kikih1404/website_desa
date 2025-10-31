<?php
// admin/aksi_pengaturan.php
session_start();

// Jalur ke config.php
require_once '../../config.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Ambil dan bersihkan data input
    $nama_desa         = trim($_POST['nama_desa'] ?? '');
    $deskripsi_singkat = trim($_POST['deskripsi_singkat'] ?? '');
    $alamat_lengkap    = trim($_POST['alamat_lengkap'] ?? '');
    $telepon           = trim($_POST['telepon'] ?? '');
    $email             = trim($_POST['email'] ?? '');
    $embed_peta        = trim($_POST['embed_peta'] ?? '');
    $link_whatsapp     = trim($_POST['link_whatsapp'] ?? '');
    $link_facebook     = trim($_POST['link_facebook'] ?? '');
    $link_instagram    = trim($_POST['link_instagram'] ?? '');
    
    // Asumsi hanya ada 1 baris data (id = 1)
    $id = 1;

    // 2. Cek apakah data sudah ada
    $cek = mysqli_query($conn, "SELECT id FROM pengaturan_desa WHERE id = $id LIMIT 1");

    if ($cek && mysqli_num_rows($cek) > 0) {
        // --- UPDATE jika sudah ada ---
        $sql = "UPDATE pengaturan_desa SET 
                    nama_desa = ?, 
                    deskripsi_singkat = ?, 
                    alamat_lengkap = ?, 
                    telepon = ?, 
                    email = ?, 
                    embed_peta = ?,
                    link_whatsapp = ?,
                    link_facebook = ?,
                    link_instagram = ?
                WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssssssssi", 
                $nama_desa, 
                $deskripsi_singkat, 
                $alamat_lengkap, 
                $telepon, 
                $email, 
                $embed_peta,
                $link_whatsapp,
                $link_facebook,
                $link_instagram,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['status_pengaturan'] = 'Pengaturan desa berhasil diperbarui!';
                $_SESSION['status_type'] = 'success';
            } else {
                $_SESSION['status_pengaturan'] = 'Gagal menyimpan perubahan: ' . mysqli_stmt_error($stmt);
                $_SESSION['status_type'] = 'danger';
            }
            mysqli_stmt_close($stmt);
        } else {
            $_SESSION['status_pengaturan'] = 'Gagal menyiapkan statement UPDATE: ' . mysqli_error($conn);
            $_SESSION['status_type'] = 'danger';
        }

    } else {
        // --- INSERT jika belum ada ---
        $sql = "INSERT INTO pengaturan_desa 
                    (id, nama_desa, deskripsi_singkat, alamat_lengkap, telepon, email, embed_peta, link_whatsapp, link_facebook, link_instagram) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "isssssssss", 
                $id,
                $nama_desa, 
                $deskripsi_singkat, 
                $alamat_lengkap, 
                $telepon, 
                $email, 
                $embed_peta,
                $link_whatsapp,
                $link_facebook,
                $link_instagram
            );

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['status_pengaturan'] = 'Pengaturan desa berhasil ditambahkan!';
                $_SESSION['status_type'] = 'success';
            } else {
                $_SESSION['status_pengaturan'] = 'Gagal menambahkan pengaturan: ' . mysqli_stmt_error($stmt);
                $_SESSION['status_type'] = 'danger';
            }
            mysqli_stmt_close($stmt);
        } else {
            $_SESSION['status_pengaturan'] = 'Gagal menyiapkan statement INSERT: ' . mysqli_error($conn);
            $_SESSION['status_type'] = 'danger';
        }
    }

} else {
    $_SESSION['status_pengaturan'] = 'Akses tidak sah.';
    $_SESSION['status_type'] = 'danger';
}

mysqli_close($conn);

// Redirect kembali ke halaman pengaturan
header("Location: pengaturan.php");
exit;
?>
