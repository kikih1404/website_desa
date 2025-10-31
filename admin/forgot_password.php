<?php
session_start();
// Pastikan path ke config.php benar
include "../config.php"; 
// Masukkan konfigurasi email SMTP (Harus ada di folder utama)
include "../config_email.php";

// Masukkan file Autoloader Composer
require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


$message = '';
$error = '';

if (isset($_POST['submit_email'])) {
    // BARIS DIPERBAIKI: Menggunakan FILTER_DEFAULT untuk membersihkan input,
    // lalu menggunakan mysqli_real_escape_string untuk keamanan SQL.
    $username_or_email = filter_input(INPUT_POST, 'username_or_email', FILTER_DEFAULT);
    $username_or_email_escaped = mysqli_real_escape_string($conn, $username_or_email);
    // ---------------------------------------------------------------------------------

    // Cari admin
    $query = mysqli_query($conn, "SELECT id, email FROM admin WHERE username='$username_or_email_escaped' OR email='$username_or_email_escaped'");

    if (mysqli_num_rows($query) == 1) {
        $admin = mysqli_fetch_assoc($query);
        $admin_email = $admin['email'];

        if (empty($admin_email) || !filter_var($admin_email, FILTER_VALIDATE_EMAIL)) {
             $error = "Akun ini tidak memiliki email yang valid terdaftar untuk proses reset.";
        } else {
            // 1. Buat token reset unik
            $token = bin2hex(random_bytes(32)); 
            $expiry_time = date("Y-m-d H:i:s", time() + 3600); // Kadaluarsa dalam 1 jam

            // 2. Simpan token dan masa berlaku ke database
            $update_query = "UPDATE admin SET reset_token='$token', token_expiry='$expiry_time' WHERE id='{$admin['id']}'";
            
            if (mysqli_query($conn, $update_query)) {
                
                // 3. LOGIKA PENGIRIMAN EMAIL DENGAN PHPMailer
                // BARIS PENTING YANG DIUBAH: Tambahkan nama folder root (contoh_web)
                $reset_link = "http://" . $_SERVER['HTTP_HOST'] . "/website_situhiang/admin/reset_password.php?token=$token";
                
                $mail = new PHPMailer(true);

                try {
                    // Pengaturan Server SMTP
                    $mail->isSMTP();
                    $mail->Host       = MAIL_HOST;
                    $mail->SMTPAuth   = true;
                    $mail->Username   = MAIL_USERNAME;
                    $mail->Password   = MAIL_PASSWORD;
                    $mail->SMTPSecure = MAIL_SECURE;
                    $mail->Port       = MAIL_PORT;
                    $mail->CharSet    = 'UTF-8';

                    // Penerima dan Pengirim
                    $mail->setFrom(MAIL_USERNAME, MAIL_FROM_NAME);
                    $mail->addAddress($admin_email); 

                    // Konten Email
                    $mail->isHTML(true);
                    $mail->Subject = 'Permintaan Reset Kata Sandi Admin Website';
                    $mail->Body    = "Halo Admin,<br><br>"
                                   . "Anda telah meminta untuk mereset kata sandi akun Anda. "
                                   . "Silakan klik tautan di bawah ini untuk melanjutkan. Tautan ini akan kedaluwarsa dalam 1 jam:<br><br>"
                                   . "<a href='{$reset_link}'><b>RESET KATA SANDI SAYA</b></a><br><br>"
                                   . "Jika Anda tidak meminta reset ini, abaikan email ini.<br><br>"
                                   . "Terima kasih.";
                    $mail->AltBody = "Tautan Reset: {$reset_link}";

                    $mail->send();
                    $message = "Link reset kata sandi telah dikirim ke email Anda: {$admin_email}";

                } catch (Exception $e) {
                    $error = "Gagal mengirim email. Mailer Error: Hubungi administrator."; 
                }

            } else {
                $error = "Gagal membuat token di database. Coba lagi.";
            }
        }

    } else {
        $error = "Username atau Email tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Kata Sandi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">

<div class="card shadow p-4" style="max-width: 400px; width: 100%;">
    <div class="card-body">
        <h3 class="mb-4 text-center">Lupa Kata Sandi</h3>
        <?php if ($message): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <p class="text-center">Masukkan Username atau Email:</p>
        <form method="post" action="">
            <div class="mb-3">
                <label for="username_or_email" class="form-label">Username atau Email</label>
                <input type="text" class="form-control" id="username_or_email" name="username_or_email" required autofocus>
            </div>
            <button type="submit" name="submit_email" class="btn btn-primary w-100">Kirim Link Reset</button>
            <div class="mt-3 text-center">
                <a href="index.php">Kembali ke Login</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>