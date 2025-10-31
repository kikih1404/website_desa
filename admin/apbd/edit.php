<?php
include '../../config.php';
include 'functions.php';

$tipe = $_GET['tipe'] ?? '';
$id   = $_GET['id'] ?? 0;

// Ambil data
if ($tipe == 'pendapatan') {
    $q = mysqli_query($conn,"SELECT * FROM apbd_pendapatan WHERE id=$id");
} elseif ($tipe == 'belanja') {
    $q = mysqli_query($conn,"SELECT * FROM apbd_belanja WHERE id=$id");
}
$data = mysqli_fetch_assoc($q);

if (isset($_POST['update'])) {
    if ($tipe == 'pendapatan') {
        $sumber = $_POST['sumber'];
        $jumlah = $_POST['jumlah'];
        $sql = "UPDATE apbd_pendapatan SET sumber='$sumber', jumlah='$jumlah' WHERE id=$id";
    } elseif ($tipe == 'belanja') {
        $bidang = $_POST['bidang'];
        $jumlah = $_POST['jumlah'];
        $persentase = $_POST['persentase'];
        $sql = "UPDATE apbd_belanja SET bidang='$bidang', jumlah='$jumlah', persentase='$persentase' WHERE id=$id";
    }

    if (mysqli_query($conn,$sql)) {
        updateSummary($conn,$data['tahun']);
        header("Location: index.php?tahun=".$data['tahun']);
        exit;
    } else {
        $error = "Gagal update: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit <?= ucfirst($tipe) ?> APBD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
      <i class="fa fa-edit"></i> Edit <?= ucfirst($tipe) ?> APBD <?= $data['tahun'] ?>
    </div>
    <div class="card-body">
      <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>

      <form method="post">
        <?php if ($tipe == 'pendapatan'): ?>
          <div class="mb-3">
            <label class="form-label fw-bold">Sumber</label>
            <input type="text" name="sumber" class="form-control" value="<?= $data['sumber'] ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Jumlah (Rp)</label>
            <input type="number" name="jumlah" class="form-control" value="<?= $data['jumlah'] ?>" required>
          </div>
        <?php elseif ($tipe == 'belanja'): ?>
          <div class="mb-3">
            <label class="form-label fw-bold">Bidang</label>
            <input type="text" name="bidang" class="form-control" value="<?= $data['bidang'] ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Jumlah (Rp)</label>
            <input type="number" name="jumlah" class="form-control" value="<?= $data['jumlah'] ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Persentase (%)</label>
            <input type="number" step="0.01" name="persentase" class="form-control" value="<?= $data['persentase'] ?>" required>
          </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between">
          <a href="index.php?tahun=<?= $data['tahun'] ?>" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Kembali
          </a>
          <button type="submit" name="update" class="btn btn-success">
            <i class="fa fa-save"></i> Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
