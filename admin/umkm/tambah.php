<?php
include "../../config.php";
include "../../includes/header.php"; 

$tabel = $_GET['tabel'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fileName = null;
    if (!empty($_FILES['file']['name'])) {
        $fileName = time() . "_" . basename($_FILES['file']['name']);
        move_uploaded_file($_FILES['file']['tmp_name'], "../../asset/uploads/" . $fileName);
    }
    
    // Tentukan file-upload-specific variabel
    $file_upload_field_name = '';

    switch ($tabel) {
        case "profil_desa":
            $sql = "INSERT INTO profil_desa (nama_desa, nama_kepala, sambutan, foto) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssss", $_POST['nama_desa'], $_POST['nama_kepala'], $_POST['sambutan'], $fileName);
            mysqli_stmt_execute($stmt);
            break;

        case "perangkat_desa":
            $sql = "INSERT INTO perangkat_desa (nama, jabatan, foto) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sss", $_POST['nama'], $_POST['jabatan'], $fileName);
            mysqli_stmt_execute($stmt);
            break;

        case "visi_misi":
            $sql = "INSERT INTO visi_misi (visi, misi) VALUES (?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_bind_param($stmt, "ss", $_POST['visi'], $_POST['misi']);
            mysqli_stmt_execute($stmt);
            break;

        case "letak_geografis":
            $sql = "INSERT INTO letak_geografis (deskripsi) VALUES (?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "s", $_POST['deskripsi']);
            mysqli_stmt_execute($stmt);
            break;

        case "peta_administratif":
            $sql = "INSERT INTO peta_administratif (judul, file_peta) VALUES (?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ss", $_POST['judul'], $fileName);
            mysqli_stmt_execute($stmt);
            break;

        case "struktur_organisasi":
            $sql = "INSERT INTO struktur_organisasi (judul, file_struktur) VALUES (?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ss", $_POST['judul'], $fileName);
            mysqli_stmt_execute($stmt);
            break;

        case "umkm":
            $harga = isset($_POST['harga']) ? (int)str_replace('.', '', $_POST['harga']) : 0;
            // Gunakan prepared statement untuk keamanan
            $sql = "INSERT INTO umkm (nama_produk, harga, deskripsi, nama_penjual, kontak_penjual, gambar) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sissss", $_POST['nama_produk'], $harga, $_POST['deskripsi'], $_POST['nama_penjual'], $_POST['kontak_penjual'], $fileName);
            mysqli_stmt_execute($stmt);
            break;
    }
    
    // Check for errors after execution
    if (mysqli_stmt_error($stmt)) {
      echo "<p style='color:red'>❌ Gagal menyimpan data: " . htmlspecialchars(mysqli_stmt_error($stmt)) . "</p>";
    } else {
      header("Location: index.php");
      exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body class="bg-light">
<div class="container py-5">
  <h3 class="mb-4">
    <i class="bi bi-plus-circle-fill text-success"></i>
    Tambah Data: <?= ucfirst(str_replace("_"," ",$tabel)) ?>
  </h3>

  <form method="post" enctype="multipart/form-data" class="mt-3">

    <?php if($tabel=="profil_desa"): ?>
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
        <input class="form-control" name="nama_desa" placeholder="Nama Desa">
      </div>
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-person-circle"></i></span>
        <input class="form-control" name="nama_kepala" placeholder="Nama Kepala Desa">
      </div>
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-chat-left-text-fill"></i></span>
        <textarea class="form-control" name="sambutan" placeholder="Sambutan"></textarea>
      </div>
      <label class="form-label"><i class="bi bi-camera-fill"></i> Foto Kepala Desa</label>
      <input type="file" name="file" class="form-control mb-3" required>

    <?php elseif($tabel=="perangkat_desa"): ?>
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
        <input class="form-control" name="nama" placeholder="Nama">
      </div>
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-briefcase-fill"></i></span>
        <input class="form-control" name="jabatan" placeholder="Jabatan">
      </div>
      <label class="form-label"><i class="bi bi-camera-fill"></i> Foto Perangkat</label>
      <input type="file" name="file" class="form-control mb-3" required>

    <?php elseif($tabel=="visi_misi"): ?>
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-eye-fill"></i></span>
        <textarea class="form-control" name="visi" placeholder="Visi"></textarea>
      </div>
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-bullseye"></i></span>
        <textarea class="form-control" name="misi" placeholder="Misi"></textarea>
      </div>

    <?php elseif($tabel=="letak_geografis"): ?>
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-map-fill"></i></span>
        <textarea class="form-control" name="deskripsi" placeholder="Deskripsi"></textarea>
      </div>

    <?php elseif($tabel=="peta_administratif"): ?>
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-pin-map-fill"></i></span>
        <input class="form-control" name="judul" placeholder="Judul">
      </div>
      <label class="form-label"><i class="bi bi-upload"></i> File Peta</label>
      <input type="file" name="file" class="form-control mb-3" required>

    <?php elseif($tabel=="struktur_organisasi"): ?>
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-diagram-3-fill"></i></span>
        <input class="form-control" name="judul" placeholder="Judul">
      </div>
      <label class="form-label"><i class="bi bi-upload"></i> File Struktur</label>
      <input type="file" name="file" class="form-control mb-3" required>

    <?php elseif($tabel=="umkm"): ?>
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-box-seam-fill"></i></span>
        <input class="form-control" name="nama_produk" placeholder="Nama Produk">
      </div>
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
        <input type="text" class="form-control" id="harga_umkm" name="harga" placeholder="Harga (contoh: 50.000)">
      </div>
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-card-text"></i></span>
        <textarea class="form-control" name="deskripsi" placeholder="Deskripsi Produk"></textarea>
      </div>
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-person-badge-fill"></i></span>
        <input class="form-control" name="nama_penjual" placeholder="Nama Penjual">
      </div>
      <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
        <input class="form-control" name="kontak_penjual" placeholder="Kontak Penjual (hanya angka, cth: 628123456789)">
      </div>
      <label class="form-label"><i class="bi bi-image-fill"></i> Gambar Produk</label>
      <input type="file" name="file" class="form-control mb-3">
    <?php endif; ?>

    <button class="btn btn-success">
      <i class="bi bi-save"></i> Simpan
    </button>
    <a href="index.php" class="btn btn-secondary">
      <i class="bi bi-arrow-left-circle"></i> Kembali
    </a>
  </form>
</div>
<script>
    // Script untuk format harga
    var harga = document.getElementById('harga_umkm');
    if (harga) {
        harga.addEventListener('keyup', function(e) {
            harga.value = formatRupiah(this.value);
        });
    }

    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
    }
</script>
</body>
</html>
