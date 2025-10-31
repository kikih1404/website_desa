<?php
include 'config.php';

$id = intval($_GET['id'] ?? 0);
$q = mysqli_query($conn, "SELECT * FROM wisata WHERE id=$id");
if(mysqli_num_rows($q) != 1){
  header("Location: wisata.php");
  exit;
}
$w = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($w['nama']); ?> - Wisata Desa</title>
  <?php include 'includes/header.php'; ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'includes/navbar.php'; ?> 
<div class="container my-5">
  <div class="row">
    <div class="col-md-6">
      <?php if($w['gambar'] && file_exists("asset/uploads/".$w['gambar'])): ?>
        <img src="asset/uploads/<?= $w['gambar']; ?>" class="img-fluid rounded shadow-sm" alt="<?= $w['nama']; ?>">
      <?php else: ?>
        <div class="alert alert-warning">Tidak ada gambar untuk wisata ini.</div>
      <?php endif; ?>
    </div>
    <div class="col-md-6">
      <h2 class="fw-bold mb-3"><?= htmlspecialchars($w['nama']); ?></h2>
      <p class="text-muted"><i class="bi bi-calendar-event"></i> <?= date("d M Y", strtotime($w['tanggal'] ?? date('Y-m-d'))); ?></p>
      <p><?= nl2br(htmlspecialchars($w['deskripsi'])); ?></p>
      <a href="wisata.php" class="btn btn-outline-success mt-3">
        <i class="bi bi-arrow-left"></i> Kembali ke Wisata
      </a>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
</body>
</html>
