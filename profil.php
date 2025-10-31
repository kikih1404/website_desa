<?php
// mengenal_desa.php
session_start();
include "config.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mengenal Desa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <?php include 'includes/header.php'; ?>
  <style>
    body {
      background: linear-gradient(135deg, #f9fafb, #eef2f7);
      font-family: "Segoe UI", sans-serif;
    }
    h2.section-title {
      font-weight: 700;
      color: #198754;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: .5rem;
    }
    .content-card, .profile-card {
      padding: 2.5rem;
      border-radius: 12px;
      background: #fff;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
      margin-bottom: 2.5rem;
    }
    .profile-card {
      text-align: center;
    }
    .profile-img {
      width: 220px;
      height: 220px;
      object-fit: cover;
      border-radius: 50%;
      border: 5px solid #fff;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
      transition: transform .3s ease;
    }
    .profile-img:hover {
      transform: scale(1.05);
    }
    .map-img, .org-chart-img {
      max-width: 100%;
      height: auto;
      border-radius: 10px;
      transition: transform .3s ease, box-shadow .3s ease;
    }
    .map-img:hover, .org-chart-img:hover {
      transform: scale(1.02);
      box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    }
    /* Spasi antar section */
    .section-spacing {
      margin-top: 4rem;
    }
    /* Section pertama lebih dekat ke navbar */
    .section-spacing:first-of-type {
      margin-top: 2rem;
    }
  </style>
</head>
<body>
<?php include 'includes/navbar.php'; ?>
<div class="container pb-5"><!-- ganti py-5 jadi pb-5 -->

  <!-- Bagian Profil Desa -->
  <div id="profil-desa" class="section-spacing">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="section-title">
        <i class="bi bi-person-circle"></i> Profil Desa
      </h2>
      <a href="index.php" class="btn btn-outline-success btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
    </div>
    <?php
    $stmt = mysqli_prepare($conn, "SELECT * FROM profil_desa ORDER BY id DESC LIMIT 1");
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
      $row = mysqli_fetch_assoc($result);
      $nama_desa = htmlspecialchars($row['nama_desa']);
      $nama_kepala = htmlspecialchars($row['nama_kepala']);
      $foto = !empty($row['foto']) ? "asset/uploads/" . htmlspecialchars($row['foto']) : "asset/images/default_kepala.png";
      $sambutan = nl2br(htmlspecialchars($row['sambutan']));
      ?>
      <div class="row justify-content-center">
        <div class="col-lg-9">
          <div class="profile-card">
            <img src="<?= $foto ?>" alt="Foto Kepala Desa <?= $nama_kepala ?>" class="profile-img mb-4">
            <h1 class="h2 fw-bold text-success"><?= $nama_kepala ?></h1>
            <h5 class="text-muted mb-3">Kepala Desa <?= $nama_desa ?></h5>
            <hr class="my-4">
            <p class="text-start"><?= $sambutan ?></p>
          </div>
        </div>
      </div>
      <?php
    } else {
      echo "<p class='text-muted text-center'>Belum ada data profil desa yang tersedia.</p>";
    }
    mysqli_stmt_close($stmt);
    ?>
  </div>

  <!-- Visi & Misi -->
  <div id="visi-misi" class="section-spacing">
    <h2 class="section-title"><i class="bi bi-bullseye"></i> Visi & Misi Desa</h2>
    <div class="content-card">
      <?php
      $stmt = mysqli_prepare($conn, "SELECT visi, misi FROM visi_misi ORDER BY id DESC LIMIT 1");
      mysqli_stmt_execute($stmt);
      $result = mysqli_stmt_get_result($stmt);
      if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $visi = htmlspecialchars($row['visi']);
        $misi = htmlspecialchars($row['misi']);
        ?>
        <h4 class="text-success mb-3">Visi Desa</h4>
        <p><?= nl2br($visi) ?></p>
        <hr class="my-4">
        <h4 class="text-success mb-3">Misi Desa</h4>
        <p><?= nl2br($misi) ?></p>
        <?php
      } else {
        echo "<p class='text-muted text-center'>Belum ada data Visi & Misi yang tersedia.</p>";
      }
      mysqli_stmt_close($stmt);
      ?>
    </div>
  </div>

  <!-- Letak Geografis -->
  <div id="letak-geografis" class="section-spacing">
    <h2 class="section-title"><i class="bi bi-geo-alt-fill"></i> Letak Geografis</h2>
    <div class="content-card">
      <?php
      $stmt = mysqli_prepare($conn, "SELECT deskripsi, link_maps FROM letak_geografis ORDER BY id DESC LIMIT 1");
      mysqli_stmt_execute($stmt);
      $result = mysqli_stmt_get_result($stmt);
      if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $deskripsi = nl2br(htmlspecialchars($row['deskripsi']));
        $link_maps = htmlspecialchars($row['link_maps']);
        ?>
        <p><?= $deskripsi ?></p>
        <hr class="my-4">
        <h5 class="text-success mb-3">Peta Lokasi</h5>
        <div class="ratio ratio-16x9">
          <iframe src="<?= $link_maps ?>" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" style="border-radius: 12px;"></iframe>
        </div>
        <?php
      } else {
        echo "<p class='text-muted text-center'>Belum ada data letak geografis yang tersedia.</p>";
      }
      mysqli_stmt_close($stmt);
      ?>
    </div>
  </div>

  <!-- Peta Administratif -->
  <div id="peta-administratif" class="section-spacing">
    <h2 class="section-title"><i class="bi bi-map-fill"></i> Peta Administratif</h2>
    <div class="content-card text-center">
      <?php
      $stmt = mysqli_prepare($conn, "SELECT file_peta FROM peta_administratif ORDER BY id DESC LIMIT 1");
      mysqli_stmt_execute($stmt);
      $result = mysqli_stmt_get_result($stmt);
      if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $file_peta = htmlspecialchars($row['file_peta']);
        ?>
        <p>Berikut adalah peta administratif Desa kami. Klik gambar untuk melihat versi lebih besar.</p>
        <a href="asset/uploads/<?= $file_peta ?>" target="_blank">
          <img src="asset/uploads/<?= $file_peta ?>" alt="Peta Administratif Desa" class="map-img border mt-3">
        </a>
        <?php
      } else {
        echo "<p class='text-muted text-center'>Belum ada data peta administratif yang tersedia.</p>";
      }
      mysqli_stmt_close($stmt);
      ?>
    </div>
  </div>

  <!-- Struktur Organisasi -->
  <div id="struktur-organisasi" class="section-spacing">
    <h2 class="section-title"><i class="bi bi-people-fill"></i> Struktur Organisasi</h2>
    <div class="content-card text-center">
      <?php
      $stmt = mysqli_prepare($conn, "SELECT file_struktur FROM struktur_organisasi ORDER BY id DESC LIMIT 1");
      mysqli_stmt_execute($stmt);
      $result = mysqli_stmt_get_result($stmt);
      if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $file_struktur = htmlspecialchars($row['file_struktur']);
        ?>
        <p>Berikut adalah struktur organisasi pemerintah desa kami.</p>
        <a href="asset/uploads/<?= $file_struktur ?>" target="_blank">
          <img src="asset/uploads/<?= $file_struktur ?>" alt="Struktur Organisasi Desa" class="org-chart-img border mt-3">
        </a>
        <?php
      } else {
        echo "<p class='text-muted text-center'>Belum ada data struktur organisasi yang tersedia.</p>";
      }
      mysqli_stmt_close($stmt);
      ?>
    </div>
  </div>

</div>
<?php require_once 'includes/footer.php'; ?>
</body>
</html>
