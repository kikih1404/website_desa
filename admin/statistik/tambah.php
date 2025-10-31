<?php
session_start();
include "../../config.php";

// Cek sesi login admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit;
}

// Proses penyimpanan data
if (isset($_POST['simpan'])) {
    $tabel = $_POST['tabel'];

    $success = false;
    switch ($tabel) {
        case "dusun_stats":
            $stmt = mysqli_prepare($conn, "INSERT INTO dusun_stats (nama_dusun, jumlah) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "si", $_POST['nama_dusun'], $_POST['jumlah']);
            $success = mysqli_stmt_execute($stmt);
            break;
        case "pekerjaan_stats":
            $stmt = mysqli_prepare($conn, "INSERT INTO pekerjaan_stats (jenis_pekerjaan, jumlah) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "si", $_POST['jenis_pekerjaan'], $_POST['jumlah']);
            $success = mysqli_stmt_execute($stmt);
            break;
        case "pendidikan_stats":
            $stmt = mysqli_prepare($conn, "INSERT INTO pendidikan_stats (jenjang, jumlah) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "si", $_POST['jenjang'], $_POST['jumlah']);
            $success = mysqli_stmt_execute($stmt);
            break;
        case "perkawinan_stats":
            $stmt = mysqli_prepare($conn, "INSERT INTO perkawinan_stats (status, jumlah) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "si", $_POST['status'], $_POST['jumlah']);
            $success = mysqli_stmt_execute($stmt);
            break;
        case "penduduk":
            $stmt = mysqli_prepare($conn, "INSERT INTO penduduk (tahun, total, laki, perempuan, kk) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "iiiii", $_POST['tahun'], $_POST['total'], $_POST['laki'], $_POST['perempuan'], $_POST['kk']);
            $success = mysqli_stmt_execute($stmt);
            break;
        default:
            // Tangani kasus tabel tidak valid
            echo "Tabel tidak valid!";
            exit;
    }

    if ($success) {
        // Jika berhasil, redirect ke halaman utama
        header("Location: index.php");
        exit;
    } else {
        // Tampilkan pesan error jika query gagal
        echo "Error: " . mysqli_error($conn);
    }

    // Tutup statement
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}

$tabel = $_GET['tabel'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card { border-radius: 15px; }
        .bg-primary { background-color: #0d6efd !important; }
    </style>
</head>
<body class="bg-light p-4">

<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah Data (<?= htmlspecialchars($tabel) ?>)</h5>
        </div>
        <div class="card-body">
            <form method="post">
                <input type="hidden" name="tabel" value="<?= htmlspecialchars($tabel) ?>">

                <?php if ($tabel == "dusun_stats"): ?>
                    <div class="mb-3">
                        <label class="form-label">Nama Dusun</label>
                        <input type="text" name="nama_dusun" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" required>
                    </div>

                <?php elseif ($tabel == "pekerjaan_stats"): ?>
                    <div class="mb-3">
                        <label class="form-label">Jenis Pekerjaan</label>
                        <input type="text" name="jenis_pekerjaan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" required>
                    </div>

                <?php elseif ($tabel == "pendidikan_stats"): ?>
                    <div class="mb-3">
                        <label class="form-label">Jenjang Pendidikan</label>
                        <input type="text" name="jenjang" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" required>
                    </div>

                <?php elseif ($tabel == "perkawinan_stats"): ?>
                    <div class="mb-3">
                        <label class="form-label">Status Perkawinan</label>
                        <input type="text" name="status" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" required>
                    </div>

                <?php elseif ($tabel == "penduduk"): ?>
                    <div class="mb-3">
                        <label class="form-label">Tahun</label>
                        <input type="number" name="tahun" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total Penduduk</label>
                        <input type="number" name="total" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Laki-laki</label>
                        <input type="number" name="laki" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Perempuan</label>
                        <input type="number" name="perempuan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah KK</label>
                        <input type="number" name="kk" class="form-control" required>
                    </div>
                <?php endif; ?>

                <button type="submit" name="simpan" class="btn btn-primary">💾 Simpan</button>
                <a href="index.php" class="btn btn-secondary">↩ Kembali</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
