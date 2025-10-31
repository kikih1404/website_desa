<?php
include "../../config.php";
$q = mysqli_query($conn, "SELECT * FROM galeri ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Galeri</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="bi bi-image-fill text-success"></i> Kelola Galeri</h3>
    <a href="tambah.php" class="btn btn-success">
      <i class="bi bi-plus-circle"></i> Tambah Galeri
    </a>
  </div>

  <table class="table table-bordered table-hover align-middle bg-white shadow-sm">
    <thead class="table-success text-center">
      <tr>
        <th width="50">#</th>
        <th>Preview</th>
        <th>Judul</th>
        <th>Tipe</th>
        <th>Tanggal</th>
        <th width="150">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if(mysqli_num_rows($q)>0): 
        $no=1;
        while($row=mysqli_fetch_assoc($q)): ?>
        <tr>
          <td class="text-center"><?= $no++; ?></td>
          <td class="text-center">
            <?php if($row['tipe']=="foto"): ?>
              <img src="../../asset/uploads/<?= $row['file'] ?>" width="80" class="rounded">
            <?php else: ?>
              <i class="bi bi-play-btn-fill text-danger fs-3"></i>
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($row['judul']); ?></td>
          <td class="text-center">
            <span class="badge <?= $row['tipe']=="foto"?'bg-success':'bg-primary' ?>">
              <i class="bi <?= $row['tipe']=="foto"?'bi-image':'bi-play-btn' ?>"></i>
              <?= ucfirst($row['tipe']); ?>
            </span>
          </td>
          <td class="text-center"><?= $row['tanggal']; ?></td>
          <td class="text-center">
            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
              <i class="bi bi-pencil-square"></i>
            </a>
            <a href="hapus.php?id=<?= $row['id']; ?>" 
               onclick="return confirm('Yakin mau hapus data ini?')"
               class="btn btn-danger btn-sm">
              <i class="bi bi-trash"></i>
            </a>
          </td>
        </tr>
      <?php endwhile; else: ?>
        <tr><td colspan="6" class="text-center text-muted">Belum ada galeri.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
  <a href="../index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>
</body>
</html>
