<?php
// kontak.php
include 'config.php';
include 'includes/header.php';

// Ambil pengaturan desa (id = 1 misalnya)
$q_pengaturan = mysqli_query($conn, "SELECT * FROM pengaturan_desa WHERE id=1 LIMIT 1");
$footer_data = mysqli_fetch_assoc($q_pengaturan);

$status = '';
$message = '';

// --- Proses form kirim pesan ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama   = trim($_POST['nama'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $subjek = trim($_POST['subjek'] ?? '');
    $pesan  = trim($_POST['pesan'] ?? '');

    if (empty($nama) || empty($email) || empty($subjek) || empty($pesan)) {
        $status = 'error';
        $message = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $status = 'error';
        $message = 'Format email tidak valid.';
    } else {
        $sql = "INSERT INTO kontak_pesan (nama, email, subjek, pesan, tanggal_kirim) 
                VALUES (?, ?, ?, ?, NOW())";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $subjek, $pesan);

        if (mysqli_stmt_execute($stmt)) {
            // Simpan status ke session agar tidak hilang setelah redirect
            session_start();
            $_SESSION['status'] = 'success';
            $_SESSION['message'] = 'Pesan Anda berhasil dikirim!';
            header("Location: kontak.php"); // redirect agar refresh tidak kirim ulang
            exit;
        } else {
            $status = 'error';
            $message = 'Gagal menyimpan pesan: ' . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    }
}

// Ambil pesan status dari session (jika ada)
session_start();
if (isset($_SESSION['status'])) {
    $status = $_SESSION['status'];
    $message = $_SESSION['message'];
    unset($_SESSION['status'], $_SESSION['message']); // hapus biar tidak muncul lagi
}
?>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(135deg, #f9fafb, #eef2f7);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    .form-container {
        max-width: 700px;
        margin-top: 50px;
        margin-bottom: 50px;
        padding: 30px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    }
    .map-container iframe {
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    }
    .main-content {
        flex: 1;
    }
</style>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="main-content">
    <div class="container py-5">
        <h2 class="text-center mb-4">
            <i class="bi bi-person-lines-fill text-success"></i> Hubungi Kami
        </h2>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row">
                    <!-- Form -->
                    <div class="col-md-6 mb-4">
                        <div class="form-container">
                            <h4 class="mb-3">Kirim Pesan</h4>
                            <?php if ($status): ?>
                                <div class="alert alert-<?= ($status == 'success') ? 'success' : 'danger' ?>">
                                    <?= htmlspecialchars($message) ?>
                                </div>
                            <?php endif; ?>

                            <form action="" method="POST">
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control rounded-pill" id="nama" name="nama" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control rounded-pill" id="email" name="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="subjek" class="form-label">Subjek</label>
                                    <input type="text" class="form-control rounded-pill" id="subjek" name="subjek" required>
                                </div>
                                <div class="mb-3">
                                    <label for="pesan" class="form-label">Pesan</label>
                                    <textarea class="form-control rounded-4" id="pesan" name="pesan" rows="5" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-success w-100 rounded-pill">
                                    <i class="bi bi-send-fill me-2"></i>Kirim Pesan
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Info kontak -->
                    <div class="col-md-6">
                        <div class="map-container">
                            <h4 class="mb-3">Lokasi Kantor</h4>
                            <div class="ratio ratio-16x9 mb-4">
                                <iframe src="<?= htmlspecialchars($footer_data['embed_peta'] ?? '') ?>" 
                                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy">
                                </iframe>
                            </div>
                            <h5>Informasi Kontak</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="bi bi-geo-alt-fill me-2 text-success"></i>
                                    <?= htmlspecialchars($footer_data['alamat_lengkap'] ?? '-') ?>
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-envelope-fill me-2 text-success"></i>
                                    <?= htmlspecialchars($footer_data['email'] ?? '-') ?>
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-telephone-fill me-2 text-success"></i>
                                    <?= htmlspecialchars($footer_data['telepon'] ?? '-') ?>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
