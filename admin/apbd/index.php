<?php
include '../../config.php';

// Ambil semua tahun unik dari pendapatan & belanja
$q_tahun = mysqli_query($conn, "SELECT DISTINCT tahun FROM (
    SELECT tahun FROM apbd_pendapatan 
    UNION 
    SELECT tahun FROM apbd_belanja
) t ORDER BY tahun DESC");

$tahun_list = [];
while ($row = mysqli_fetch_assoc($q_tahun)) {
    $tahun_list[] = $row['tahun'];
}

// Tentukan tahun aktif
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : (count($tahun_list) > 0 ? $tahun_list[0] : date('Y'));

// Hitung total pendapatan
$q_pendapatan_sum = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM apbd_pendapatan WHERE tahun='$tahun'");
$total_pendapatan = (mysqli_fetch_assoc($q_pendapatan_sum)['total'] ?? 0);

// Hitung total belanja
$q_belanja_sum = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM apbd_belanja WHERE tahun='$tahun'");
$total_belanja = (mysqli_fetch_assoc($q_belanja_sum)['total'] ?? 0);

// Pembiayaan (selisih)
$pembiayaan = $total_pendapatan - $total_belanja;

// Ambil data detail
$q_pendapatan = mysqli_query($conn, "SELECT * FROM apbd_pendapatan WHERE tahun='$tahun'");
$q_belanja = mysqli_query($conn, "SELECT * FROM apbd_belanja WHERE tahun='$tahun'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola APBD Desa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <h2 class="mb-4 text-center">
    <i class="fa-solid fa-coins text-warning"></i> Kelola APBD Desa
  </h2>

  <!-- Dropdown pilih tahun -->
  <form method="get" class="mb-4">
    <label class="form-label fw-bold">Pilih Tahun:</label>
    <select name="tahun" class="form-select w-auto d-inline" onchange="this.form.submit()">
      <?php foreach ($tahun_list as $t): ?>
        <option value="<?= htmlspecialchars($t) ?>" <?= $t == $tahun ? 'selected' : '' ?>>
          <?= htmlspecialchars($t) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </form>

  <!-- Ringkasan -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="card shadow-sm border-success">
        <div class="card-body text-center">
          <i class="fa-solid fa-sack-dollar fa-2x text-success"></i>
          <h6 class="mt-2">Total Pendapatan</h6>
          <h5 class="fw-bold">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h5>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm border-danger">
        <div class="card-body text-center">
          <i class="fa-solid fa-cart-shopping fa-2x text-danger"></i>
          <h6 class="mt-2">Total Belanja</h6>
          <h5 class="fw-bold">Rp <?= number_format($total_belanja, 0, ',', '.') ?></h5>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm border-primary">
        <div class="card-body text-center">
          <i class="fa-solid fa-scale-balanced fa-2x text-primary"></i>
          <h6 class="mt-2">Pembiayaan (Sisa)</h6>
          <h5 class="fw-bold <?= $pembiayaan < 0 ? 'text-danger' : 'text-success' ?>">
            Rp <?= number_format($pembiayaan, 0, ',', '.') ?>
          </h5>
        </div>
      </div>
    </div>
  </div>

  <!-- Pendapatan -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-success text-white">
      <i class="fa-solid fa-sack-dollar"></i> Pendapatan Desa <?= htmlspecialchars($tahun) ?>
      <a href="tambah.php?tipe=pendapatan&tahun=<?= $tahun ?>" class="btn btn-light btn-sm float-end">
        <i class="fa fa-plus"></i> Tambah
      </a>
    </div>
    <div class="card-body">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>No</th>
            <th>Sumber</th>
            <th>Jumlah</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php $no=1; while ($row = mysqli_fetch_assoc($q_pendapatan)): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['sumber']) ?></td>
            <td>Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
            <td>
              <a href="edit.php?tipe=pendapatan&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                <i class="fa fa-edit"></i>
              </a>
              <a href="hapus.php?tipe=pendapatan&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" 
                 onclick="return confirm('Yakin hapus?')">
                <i class="fa fa-trash"></i>
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Belanja -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-danger text-white">
      <i class="fa-solid fa-cart-shopping"></i> Belanja Desa <?= htmlspecialchars($tahun) ?>
      <a href="tambah.php?tipe=belanja&tahun=<?= $tahun ?>" class="btn btn-light btn-sm float-end">
        <i class="fa fa-plus"></i> Tambah
      </a>
    </div>
    <div class="card-body">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>No</th>
            <th>Bidang</th>
            <th>Jumlah</th>
            <th>Persentase</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php 
        $no=1; 
        while ($row = mysqli_fetch_assoc($q_belanja)): 
          $persen = $total_belanja > 0 ? round(($row['jumlah'] / $total_belanja) * 100, 2) : 0;
        ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['bidang']) ?></td>
            <td>Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
            <td><?= $persen ?>%</td>
            <td>
              <a href="edit.php?tipe=belanja&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                <i class="fa fa-edit"></i>
              </a>
              <a href="hapus.php?tipe=belanja&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" 
                 onclick="return confirm('Yakin hapus?')">
                <i class="fa fa-trash"></i>
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
