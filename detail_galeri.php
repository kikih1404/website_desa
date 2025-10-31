<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Galeri Desa</title>
  <?php include 'includes/header.php'; ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { 
      background: linear-gradient(135deg, #f9fafb, #eef2f7);
    }
    .card {
      border-radius: 16px;
      overflow: hidden;
      border: none;
      box-shadow: 0 6px 25px rgba(0,0,0,0.12);
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 35px rgba(0,0,0,0.15);
    }
    .card img, .card video, .card iframe {
      width: 100%;
      max-height: 500px;
      object-fit: cover;
    }
    .card-body { 
      padding: 25px; 
      background: #fff;
    }
    h2 { 
      color: #1f2937; 
      font-weight: 700; 
      margin-bottom: 15px;
    }
    .badge { 
      font-size: 12px; 
      padding: 6px 12px; 
      border-radius: 50px; 
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
    .text-muted {
      font-size: 14px;
    }
    .btn-back {
      margin-top: 20px;
      border-radius: 30px;
      padding: 10px 20px;
      font-weight: 500;
      transition: all 0.25s ease;
    }
    .btn-back:hover {
      transform: scale(1.05);
    }
  </style>
</head>
<body>
<?php include 'includes/navbar.php'; ?>
<div class="container my-5">
  <?php
  if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $q = mysqli_query($conn, "SELECT * FROM galeri WHERE id=$id");
    if($g = mysqli_fetch_assoc($q)){
      echo "<div class='card'>
              <div class='position-relative'>";
      
      // badge tipe + icon
      $badgeClass = ($g['tipe'] == 'foto') ? "bg-success" : "bg-primary";
      $icon = ($g['tipe'] == 'foto') ? "bi-camera-fill" : "bi-play-circle-fill";
      echo "<span class='badge {$badgeClass} position-absolute top-0 end-0 m-3 text-uppercase'>
              <i class='bi {$icon}'></i> {$g['tipe']}
            </span>";

      // konten media
      if($g['tipe'] == 'foto'){
        echo "<img src='asset/uploads/{$g['file']}' alt='{$g['judul']}'>";
      } else {
        if(!empty($g['link'])){
          echo "<div class='ratio ratio-16x9'>
                  <iframe src='{$g['link']}' title='{$g['judul']}' allowfullscreen></iframe>
                </div>";
        } else {
          echo "<video controls>
                  <source src='asset/uploads/{$g['file']}' type='video/mp4'>
                </video>";
        }
      }

      echo "</div>
            <div class='card-body'>
              <h2>{$g['judul']}</h2>
              <p class='text-muted fst-italic'>
                <i class='bi bi-calendar-event'></i> ".date('l, d F Y', strtotime($g['tanggal']))."
              </p>
              <p>{$g['keterangan']}</p>
              <a href='galeri.php' class='btn btn-outline-success btn-back'>
                <i class='bi bi-arrow-left'></i> Kembali ke Galeri
              </a>
            </div>
          </div>";
    } else {
      echo "<p class='text-danger'>Data tidak ditemukan.</p>";
    }
  } else {
    echo "<p class='text-danger'>ID tidak valid.</p>";
  }
  ?>
</div>
<?php require_once 'includes/footer.php'; ?>
</body>
</html>
