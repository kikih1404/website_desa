<?php 
include '../../config.php'; 
$jenis = $_GET['jenis'] ?? '';
$id    = intval($_GET['id']);
$data  = ($jenis=="potensi") 
          ? mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM potensi_desa WHERE id=$id")) 
          : mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM wisata WHERE id=$id"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit <?= ucfirst($jenis) ?> Desa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="container py-5">
  <h2 class="mb-4">
    <i class="fas fa-edit text-warning"></i> Edit <?= ucfirst($jenis) ?> Desa
  </h2>

  <form method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label class="form-label">Judul / Nama</label>
      <input type="text" name="judul" class="form-control" value="<?= $data['judul'] ?? $data['nama'] ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Deskripsi</label>
      <textarea name="deskripsi" class="form-control" rows="4" required><?= $data['deskripsi'] ?></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Gambar Saat Ini</label><br>
      <img src="../asset/uploads/<?= $data['gambar'] ?>" width="120" class="mb-2 rounded">
      <input type="file" name="gambar" class="form-control">
    </div>
    <?php if($jenis == "wisata"){ ?>
    <div class="mb-3">
      <label class="form-label">Tanggal</label>
      <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal'] ?>" required>
    </div>
    <?php } ?>
    <button type="submit" name="update" class="btn btn-warning">
      <i class="fas fa-save"></i> Update
    </button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
  </form>

  <?php
  if(isset($_POST['update'])){
    $judul = mysqli_real_escape_string($conn,$_POST['judul']);
    $desk  = mysqli_real_escape_string($conn,$_POST['deskripsi']);
    $tgl   = $_POST['tanggal'] ?? null;

    $file = $_FILES['gambar']['name'];
    if($file != ""){
      $tmp = $_FILES['gambar']['tmp_name'];
      $path = "../../asset/uploads/".$file;
      move_uploaded_file($tmp,$path);
    } else {
      $file = $data['gambar'];
    }

    if($jenis == "potensi"){
      mysqli_query($conn,"UPDATE potensi_desa SET judul='$judul', deskripsi='$desk', gambar='$file' WHERE id=$id");
    } else {
      mysqli_query($conn,"UPDATE wisata SET nama='$judul', deskripsi='$desk', gambar='$file', tanggal='$tgl' WHERE id=$id");
    }
    echo "<script>alert('Data berhasil diupdate!');window.location='index.php';</script>";
  }
  ?>
</body>
</html>
