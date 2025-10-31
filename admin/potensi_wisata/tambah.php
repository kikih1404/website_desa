<?php 
include '../../config.php'; 
$jenis = $_GET['jenis'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah <?= ucfirst($jenis) ?> Desa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="container py-5">
  <h2 class="mb-4">
    <i class="fas fa-plus-circle text-success"></i> Tambah <?= ucfirst($jenis) ?> Desa
  </h2>

  <form method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label class="form-label">Judul / Nama</label>
      <input type="text" name="judul" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Deskripsi</label>
      <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Upload Gambar</label>
      <input type="file" name="gambar" class="form-control" required>
    </div>
    <?php if($jenis == "wisata"){ ?>
    <div class="mb-3">
      <label class="form-label">Tanggal</label>
      <input type="date" name="tanggal" class="form-control" required>
    </div>
    <?php } ?>
    <button type="submit" name="simpan" class="btn btn-success">
      <i class="fas fa-save"></i> Simpan
    </button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
  </form>

  <?php
  if(isset($_POST['simpan'])){
    $judul = mysqli_real_escape_string($conn,$_POST['judul']);
    $desk  = mysqli_real_escape_string($conn,$_POST['deskripsi']);
    $file  = $_FILES['gambar']['name'];
    $tmp   = $_FILES['gambar']['tmp_name'];
    $tgl   = $_POST['tanggal'] ?? date('Y-m-d');

    $path = "../../asset/uploads/".$file;
    move_uploaded_file($tmp,$path);

    if($jenis == "potensi"){
      mysqli_query($conn,"INSERT INTO potensi_desa (judul,deskripsi,gambar) VALUES ('$judul','$desk','$file')");
    } else {
      mysqli_query($conn,"INSERT INTO wisata (nama,deskripsi,gambar,tanggal) VALUES ('$judul','$desk','$file','$tgl')");
    }
    echo "<script>alert('Data berhasil ditambah!');window.location='index.php';</script>";
  }
  ?>
</body>
</html>
