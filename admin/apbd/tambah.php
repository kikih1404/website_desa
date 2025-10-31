<?php
include '../../config.php';

// Ambil parameter
$tipe  = isset($_GET['tipe']) ? $_GET['tipe'] : '';
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Kalau form disubmit
if (isset($_POST['simpan'])) {
    $values = [];

    if ($tipe == 'pendapatan' && isset($_POST['sumber'])) {
        foreach ($_POST['sumber'] as $i => $sumber) {
            $jumlah = str_replace(".", "", $_POST['jumlah'][$i] ?? 0); // hapus titik
            if ($sumber != '' && $jumlah > 0) {
                $sumber = mysqli_real_escape_string($conn, $sumber);
                $jumlah = (int)$jumlah;
                $values[] = "('$tahun', '$sumber', '$jumlah')";
            }
        }
        if ($values) {
            $sql = "INSERT INTO apbd_pendapatan (tahun, sumber, jumlah) VALUES " . implode(",", $values);
            mysqli_query($conn, $sql);
        }
    } elseif ($tipe == 'belanja' && isset($_POST['bidang'])) {
        foreach ($_POST['bidang'] as $i => $bidang) {
            $jumlah = str_replace(".", "", $_POST['jumlah'][$i] ?? 0); // hapus titik
            $persentase = $_POST['persentase'][$i] ?? 0;
            if ($bidang != '' && $jumlah > 0) {
                $bidang = mysqli_real_escape_string($conn, $bidang);
                $jumlah = (int)$jumlah;
                $persentase = (float)$persentase;
                $values[] = "('$tahun', '$bidang', '$jumlah', '$persentase')";
            }
        }
        if ($values) {
            $sql = "INSERT INTO apbd_belanja (tahun, bidang, jumlah, persentase) VALUES " . implode(",", $values);
            mysqli_query($conn, $sql);
        }
    }

    header("Location: index.php?tahun=$tahun");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Data <?= ucfirst($tipe) ?> APBD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <script>
  // Format angka ke rupiah (pakai titik)
  function formatRupiah(angka) {
    return angka.replace(/\D/g, "")
                .replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  }

  // Setup input rupiah
  function setupRupiahInputs() {
    document.querySelectorAll('input[name="jumlah[]"]').forEach(input => {
      input.addEventListener('input', function() {
        this.value = formatRupiah(this.value);
      });
    });
  }

  // Tambah baris dinamis
  function addRow(tipe) {
    let table = document.getElementById('inputTable').getElementsByTagName('tbody')[0];
    let row = table.insertRow();
    if (tipe === 'pendapatan') {
      row.innerHTML = `
        <td><input type="text" name="sumber[]" class="form-control" required></td>
        <td><input type="text" name="jumlah[]" class="form-control rupiah" required></td>
      `;
    } else {
      row.innerHTML = `
        <td><input type="text" name="bidang[]" class="form-control" required></td>
        <td><input type="text" name="jumlah[]" class="form-control rupiah" required></td>
        <td><input type="number" name="persentase[]" step="0.01" class="form-control" required></td>
      `;
    }
    setupRupiahInputs(); // aktifkan rupiah di row baru
  }

  // Aktifkan saat halaman siap
  document.addEventListener('DOMContentLoaded', setupRupiahInputs);
  </script>
</head>
<body class="bg-light">

<div class="container py-4">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <i class="fa fa-plus"></i> Tambah <?= ucfirst($tipe) ?> APBD <?= $tahun ?>
    </div>
    <div class="card-body">
      <form method="post">
        <table class="table table-bordered align-middle" id="inputTable">
          <thead>
            <tr>
              <?php if ($tipe == 'pendapatan'): ?>
                <th>Sumber Pendapatan</th>
                <th>Jumlah (Rp)</th>
              <?php elseif ($tipe == 'belanja'): ?>
                <th>Bidang Belanja</th>
                <th>Jumlah (Rp)</th>
                <th>Persentase (%)</th>
              <?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php if ($tipe == 'pendapatan'): ?>
              <tr>
                <td><input type="text" name="sumber[]" class="form-control" required></td>
                <td><input type="text" name="jumlah[]" class="form-control rupiah" required></td>
              </tr>
            <?php elseif ($tipe == 'belanja'): ?>
              <tr>
                <td><input type="text" name="bidang[]" class="form-control" required></td>
                <td><input type="text" name="jumlah[]" class="form-control rupiah" required></td>
                <td><input type="number" name="persentase[]" step="0.01" class="form-control" required></td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>

        <div class="mb-3">
          <button type="button" class="btn btn-outline-primary" onclick="addRow('<?= $tipe ?>')">
            <i class="fa fa-plus"></i> Tambah Baris
          </button>
        </div>

        <div class="d-flex justify-content-between">
          <a href="index.php?tahun=<?= $tahun ?>" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Kembali
          </a>
          <button type="submit" name="simpan" class="btn btn-success">
            <i class="fa fa-save"></i> Simpan Semua
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
