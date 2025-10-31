<?php
/**
 * KONFIGURASI SMTP UNTUK PHPMailer
 * File ini harus diletakkan di luar folder 'admin/' (misalnya, di folder utama website)
 */

// GANTI NILAI BERIKUT DENGAN DETAIL AKUN EMAIL ANDA

// Host SMTP (Untuk Gmail)
define('MAIL_HOST', 'smtp.gmail.com');

// Username/Alamat Email Pengirim (Harus sama dengan email yang akan mengirim)
define('MAIL_USERNAME', 'dsituhiang@gmail.com'); 

// Password atau Sandi Aplikasi (Wajib menggunakan Sandi Aplikasi Gmail!)
// Sandi yang sudah Anda buat.
define('MAIL_PASSWORD', 'jtpm jdll oazw nnvz'); 

// Protokol Keamanan (TLS direkomendasikan untuk port 587)
define('MAIL_SECURE', 'tls'); 

// Port SMTP (587 adalah standar untuk TLS)
define('MAIL_PORT', 587); 

// Nama Pengirim yang akan muncul di email
define('MAIL_FROM_NAME', 'Admin Website Anda'); 

// Karakter Set
define('MAIL_CHARSET', 'UTF-8');
?>