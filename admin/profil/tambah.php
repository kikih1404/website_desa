<?php
include "../../config.php";

$tabel = $_GET['tabel'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fileName = null;
    if (!empty($_FILES['file']['name'])) {
        $fileName = time() . "_" . basename($_FILES['file']['name']);
        move_uploaded_file($_FILES['file']['tmp_name'], "../../asset/uploads/" . $fileName);
    }

    switch ($tabel) {
        case "profil_desa":
            $sql = "INSERT INTO profil_desa (nama_desa, nama_kepala, sambutan, foto)
                    VALUES ('{$_POST['nama_desa']}', '{$_POST['nama_kepala']}', '{$_POST['sambutan']}', '$fileName')";
            break;

        case "perangkat_desa":
            $sql = "INSERT INTO perangkat_desa (nama, jabatan, foto)
                    VALUES ('{$_POST['nama']}', '{$_POST['jabatan']}', '$fileName')";
            break;

        case "visi_misi":
            $sql = "INSERT INTO visi_misi (visi, misi)
                    VALUES ('{$_POST['visi']}', '{$_POST['misi']}')";
            break;

        case "letak_geografis":
            $sql = "INSERT INTO letak_geografis (deskripsi)
                    VALUES ('{$_POST['deskripsi']}')";
            break;

        case "peta_administratif":
            $sql = "INSERT INTO peta_administratif (judul, file_peta)
                    VALUES ('{$_POST['judul']}', '$fileName')";
            break;

        case "struktur_organisasi":
            $sql = "INSERT INTO struktur_organisasi (judul, file_struktur)
                    VALUES ('{$_POST['judul']}', '$fileName')";
            break;
    }

    mysqli_query($conn, $sql);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h3 class="mb-4">
    <i class="bi bi-plus-circle-fill text-success"></i>
    Tambah Data: <?= ucfirst(str_replace("_"," ",$tabel)) ?>
  </h3>

  <form method="post" enctype="multipart/form-data" class="mt-3">

    <?php if($tabel=="profil_desa"): ?>
      <input class="form-control mb-3" name="nama_desa" placeholder="🏡 Nama Desa">
      <input class="form-control mb-3" name="nama_kepala" placeholder="👨‍💼 Nama Kepala Desa">
      <textarea class="form-control mb-3" name="sambutan" placeholder="📜 Sambutan"></textarea>
      <input type="file" name="file" class="form-control mb-3">

    <?php elseif($tabel=="perangkat_desa"): ?>
      <input class="form-control mb-3" name="nama" placeholder="👤 Nama">
      <input class="form-control mb-3" name="jabatan" placeholder="💼 Jabatan">
      <input type="file" name="file" class="form-control mb-3">

    <?php elseif($tabel=="visi_misi"): ?>
      <textarea class="form-control mb-3" name="visi" placeholder="🌟 Visi"></textarea>
      <textarea class="form-control mb-3" name="misi" placeholder="🎯 Misi"></textarea>

    <?php elseif($tabel=="struktur_organisasi"): ?>
      <input class="form-control mb-3" name="judul" placeholder="🏢 Judul">
      <input type="file" name="file" class="form-control mb-3">
      
    <?php elseif($tabel=="letak_geografis"): ?>
      <textarea class="form-control mb-3" name="deskripsi" placeholder="🗺️ Deskripsi Letak Geografis"></textarea>

    <?php elseif($tabel=="peta_administratif"): ?>
      <input class="form-control mb-3" name="judul" placeholder="📌 Judul Peta">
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
</body>
</html>
