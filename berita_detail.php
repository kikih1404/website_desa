<?php
include "config.php";

// Cek apakah ada ID yang dikirim lewat URL
if (!isset($_GET['id'])) {
    echo "Berita tidak ditemukan.";
    exit;
}

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM berita WHERE id = $id");
$berita = mysqli_fetch_assoc($query);

// Jika tidak ada berita
if (!$berita) {
    echo "Berita tidak tersedia.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= $berita['judul']; ?> - Detail Berita</title>
  <?php include 'includes/header.php'; ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f9f9f9; }
    .container { max-width: 900px; margin-top: 30px; }
    .berita-title { margin-bottom:20px; }
    .berita-meta { color:#777; font-size:14px; margin-bottom:20px; }
    .berita-content img { max-width:100%; margin-bottom:20px; border-radius:8px; }
    .berita-content { font-size:16px; line-height:1.6; }
  </style>
</head>
<body>
<?php include 'includes/navbar.php'; ?>  
<div class="container">
  <h1 class="berita-title"><?= $berita['judul']; ?></h1>
  <div class="berita-meta">
    <span class="badge bg-primary"><?= $berita['kategori']; ?></span> |
    <?= date("l, d F Y H:i", strtotime($berita['tanggal'])); ?> |
    Ditulis oleh: <strong><?= $berita['penulis']; ?></strong>
  </div>

  <div class="berita-content">
    <?php if (!empty($berita['gambar'])): ?>
      <img src="asset/uploads/<?= $berita['gambar']; ?>" alt="<?= $berita['judul']; ?>">
    <?php endif; ?>
    <p><?= nl2br($berita['isi']); ?></p>
  </div>

  <a href="berita.php" class="btn btn-secondary mt-3">← Kembali ke Berita</a>
</div>
<?php require_once 'includes/footer.php'; ?>
</body>
</html>
