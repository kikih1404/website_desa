<?php
include 'config.php';

$id = intval($_GET['id'] ?? 0);
$q = mysqli_query($conn, "SELECT * FROM potensi_desa WHERE id=$id");
if(mysqli_num_rows($q) != 1){
  header("Location: potensi.php");
  exit;
}
$p = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($p['judul']); ?> - Potensi Desa</title>
  <?php include 'includes/header.php'; ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'includes/navbar.php'; ?>
<div class="container my-5">
  <div class="row">
    <div class="col-md-6">
      <?php if($p['gambar'] && file_exists("asset/uploads/".$p['gambar'])): ?>
        <img src="asset/uploads/<?= $p['gambar']; ?>" class="img-fluid rounded shadow-sm" alt="<?= $p['judul']; ?>">
      <?php else: ?>
        <div class="alert alert-warning">Tidak ada gambar untuk potensi ini.</div>
      <?php endif; ?>
    </div>
    <div class="col-md-6">
      <h2 class="fw-bold mb-3"><?= htmlspecialchars($p['judul']); ?></h2>
      <p class="text-muted"><i class="bi bi-calendar-event"></i> <?= date("d M Y", strtotime($p['tanggal'] ?? date('Y-m-d'))); ?></p>
      <p><?= nl2br(htmlspecialchars($p['deskripsi'])); ?></p>
      <a href="potensi.php" class="btn btn-outline-success mt-3">
        <i class="bi bi-arrow-left"></i> Kembali ke Potensi
      </a>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
</body>
</html>
