<?php
include "../../config.php";

$id = $_GET['id'] ?? 0;
$tabel = $_GET['tabel'] ?? '';

if (!$id || !$tabel) {
    header("Location: index.php");
    exit;
}

// ambil data lama
$data = [];
if ($tabel == "dusun_stats") {
    $q = mysqli_query($conn, "SELECT * FROM dusun_stats WHERE id=$id");
    $data = mysqli_fetch_assoc($q);
} elseif ($tabel == "pekerjaan_stats") {
    $q = mysqli_query($conn, "SELECT * FROM pekerjaan_stats WHERE id=$id");
    $data = mysqli_fetch_assoc($q);
} elseif ($tabel == "pendidikan_stats") {
    $q = mysqli_query($conn, "SELECT * FROM pendidikan_stats WHERE id=$id");
    $data = mysqli_fetch_assoc($q);
} elseif ($tabel == "perkawinan_stats") {
    $q = mysqli_query($conn, "SELECT * FROM perkawinan_stats WHERE id=$id");
    $data = mysqli_fetch_assoc($q);
} elseif ($tabel == "penduduk") {
    $q = mysqli_query($conn, "SELECT * FROM penduduk WHERE id=$id");
    $data = mysqli_fetch_assoc($q);
}

// update data
if (isset($_POST['update'])) {
    if ($tabel == "dusun_stats") {
        $nama = $_POST['nama_dusun'];
        $jumlah = $_POST['jumlah'];
        mysqli_query($conn, "UPDATE dusun_stats SET nama_dusun='$nama', jumlah='$jumlah' WHERE id=$id");
    } elseif ($tabel == "pekerjaan_stats") {
        $jenis = $_POST['jenis_pekerjaan'];
        $jumlah = $_POST['jumlah'];
        mysqli_query($conn, "UPDATE pekerjaan_stats SET nama_pekerjaan='$jenis', jumlah='$jumlah' WHERE id=$id");
    } elseif ($tabel == "pendidikan_stats") {
        $jenjang = $_POST['jenjang'];
        $jumlah = $_POST['jumlah'];
        mysqli_query($conn, "UPDATE pendidikan_stats SET tingkat='$jenjang', jumlah='$jumlah' WHERE id=$id");
    } elseif ($tabel == "perkawinan_stats") {
        $status = $_POST['status'];
        $jumlah = $_POST['jumlah'];
        mysqli_query($conn, "UPDATE perkawinan_stats SET status='$status', jumlah='$jumlah' WHERE id=$id");
    } elseif ($tabel == "penduduk") {
        $tahun = $_POST['tahun'];
        $total = $_POST['total'];
        $laki = $_POST['laki'];
        $perempuan = $_POST['perempuan'];
        $kk = $_POST['kk'];
        mysqli_query($conn, "UPDATE penduduk SET tahun='$tahun', total='$total', laki='$laki', perempuan='$perempuan', kk='$kk' WHERE id=$id");
    }

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
  <div class="card shadow-sm">
    <div class="card-header bg-warning">
      <h5 class="mb-0">✏ Edit Data (<?= htmlspecialchars($tabel) ?>)</h5>
    </div>
    <div class="card-body">
      <form method="post">

        <?php if ($tabel == "dusun_stats"): ?>
          <div class="mb-3">
            <label class="form-label">Nama Dusun</label>
            <input type="text" name="nama_dusun" class="form-control" value="<?= $data['nama_dusun'] ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" value="<?= $data['jumlah'] ?>" required>
          </div>

        <?php elseif ($tabel == "pekerjaan_stats"): ?>
          <div class="mb-3">
            <label class="form-label">Jenis Pekerjaan</label>
            <input type="text" name="jenis_pekerjaan" class="form-control" value="<?= $data['nama_pekerjaan'] ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" value="<?= $data['jumlah'] ?>" required>
          </div>

        <?php elseif ($tabel == "pendidikan_stats"): ?>
          <div class="mb-3">
            <label class="form-label">Jenjang Pendidikan</label>
            <input type="text" name="jenjang" class="form-control" value="<?= $data['tingkat'] ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" value="<?= $data['jumlah'] ?>" required>
          </div>

        <?php elseif ($tabel == "perkawinan_stats"): ?>
          <div class="mb-3">
            <label class="form-label">Status Perkawinan</label>
            <input type="text" name="status" class="form-control" value="<?= $data['status'] ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" value="<?= $data['jumlah'] ?>" required>
          </div>

        <?php elseif ($tabel == "penduduk"): ?>
          <div class="mb-3">
            <label class="form-label">Tahun</label>
            <input type="number" name="tahun" class="form-control" value="<?= $data['tahun'] ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Total Penduduk</label>
            <input type="number" name="total" class="form-control" value="<?= $data['total'] ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Laki-laki</label>
            <input type="number" name="laki" class="form-control" value="<?= $data['laki'] ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Perempuan</label>
            <input type="number" name="perempuan" class="form-control" value="<?= $data['perempuan'] ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Jumlah KK</label>
            <input type="number" name="kk" class="form-control" value="<?= $data['kk'] ?>" required>
          </div>
        <?php endif; ?>

        <button type="submit" name="update" class="btn btn-warning">💾 Update</button>
        <a href="index.php" class="btn btn-secondary">↩ Kembali</a>
      </form>
    </div>
  </div>
</div>

</body>
</html>
