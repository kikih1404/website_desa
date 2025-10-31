<?php
session_start();
include "../config.php"; // Pastikan path ke config.php benar

$error = '';
$message = '';
$token_valid = false;
$admin_id = null;
$token = $_GET['token'] ?? ''; // Ambil token dari URL

if (!empty($token)) {
    // 1. Validasi Token dan Waktu Kadaluarsa
    $current_time = date("Y-m-d H:i:s");
    $escaped_token = mysqli_real_escape_string($conn, $token);
    
    // Cari admin dengan token yang valid dan belum kadaluarsa
    $query = mysqli_query($conn, "SELECT id FROM admin WHERE reset_token='$escaped_token' AND token_expiry > '$current_time'");

    if (mysqli_num_rows($query) == 1) {
        $admin = mysqli_fetch_assoc($query);
        $admin_id = $admin['id'];
        $token_valid = true;
    } else {
        $error = "Token reset tidak valid atau sudah kadaluarsa.";
    }
} else {
    $error = "Token reset tidak ditemukan.";
}


if (isset($_POST['reset_password']) && $token_valid) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        $error = "Kata sandi baru dan konfirmasi kata sandi tidak cocok.";
    } elseif (strlen($new_password) < 8) { 
        $error = "Kata sandi minimal 8 karakter.";
    } else {
        // 2. Hash kata sandi baru (WAJIB!)
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // 3. Update kata sandi dan HAPUS/SET NULL token (PENTING untuk keamanan)
        $update_query = "UPDATE admin SET password='$hashed_password', reset_token=NULL, token_expiry=NULL WHERE id='$admin_id'";
        
        if (mysqli_query($conn, $update_query)) {
            $message = "Kata sandi Anda berhasil direset! Silakan login.";
            $token_valid = false; // Nonaktifkan form setelah berhasil
        } else {
            $error = "Gagal memperbarui kata sandi. Coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Kata Sandi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">

<div class="card shadow p-4" style="max-width: 400px; width: 100%;">
    <div class="card-body">
        <h3 class="mb-4 text-center">Reset Kata Sandi</h3>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?= $message ?></div>
            <div class="text-center"><a href="index.php">Lanjut ke Halaman Login</a></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
            <div class="text-center"><a href="forgot_password.php">Coba Reset Lagi</a></div>
        <?php endif; ?>

        <?php if ($token_valid): ?>
            <form method="post" action="reset_password.php?token=<?= htmlspecialchars($token) ?>">
                <div class="mb-3">
                    <label for="new_password" class="form-label">Kata Sandi Baru</label>
                    <input type="password" class="form-control" id="new_password" name="new_password" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Konfirmasi Kata Sandi</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" name="reset_password" class="btn btn-primary w-100">Reset Kata Sandi</button>
            </form>
        <?php endif; ?>

    </div>
</div>

</body>
</html>