<?php include '../../config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Potensi & Wisata</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body { background: #f8f9fa; }
    h2 { font-weight: 700; color: #2c3e50; }
    h4 { margin-top: 30px; color: #495057; }
    table img { border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,.1); }
    .btn i { margin-right: 5px; }
    .table thead { background: #e9ecef; }
  </style>
</head>
<body class="container py-4">
  <h2 class="mb-4 text-center"><i class="fas fa-database"></i> Kelola Potensi & Wisata Desa</h2>

  <!-- Tombol Tambah -->
  <div class="d-flex gap-2 mb-4">
    <a href="tambah.php?jenis=potensi" class="btn btn-success">
      <i class="fas fa-seedling"></i> Tambah Potensi
    </a>
    <a href="tambah.php?jenis=wisata" class="btn btn-primary">
      <i class="fas fa-umbrella-beach"></i> Tambah Wisata
    </a>
  </div>

  <!-- Potensi -->
  <h4><i class="fas fa-seedling text-success"></i> Potensi Desa</h4>
  <div class="table-responsive">
    <table class="table table-hover align-middle table-bordered">
      <thead class="table-success text-center">
        <tr>
          <th>#</th><th>Judul</th><th>Deskripsi</th><th>Gambar</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $q=mysqli_query($conn,"SELECT * FROM potensi_desa ORDER BY id DESC");
        $no=1;
        while($row=mysqli_fetch_assoc($q)){
          echo "<tr>
                  <td class='text-center'>$no</td>
                  <td>{$row['judul']}</td>
                  <td>".substr($row['deskripsi'],0,50)."...</td>
                  <td class='text-center'><img src='../asset/uploads/{$row['gambar']}' width='80'></td>
                  <td class='text-center'>
                    <a href='edit.php?jenis=potensi&id={$row['id']}' class='btn btn-warning btn-sm'>
                      <i class='fas fa-edit'></i> Edit
                    </a>
                    <a href='hapus.php?jenis=potensi&id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin hapus?\")'>
                      <i class='fas fa-trash'></i> Hapus
                    </a>
                  </td>
                </tr>";
          $no++;
        }
        ?>
      </tbody>
    </table>
  </div>

  <!-- Wisata -->
  <h4><i class="fas fa-umbrella-beach text-primary"></i> Wisata Desa</h4>
  <div class="table-responsive">
    <table class="table table-hover align-middle table-bordered">
      <thead class="table-primary text-center">
        <tr>
          <th>#</th><th>Nama</th><th>Deskripsi</th><th>Gambar</th><th>Tanggal</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $q=mysqli_query($conn,"SELECT * FROM wisata ORDER BY id DESC");
        $no=1;
        while($row=mysqli_fetch_assoc($q)){
          echo "<tr>
                  <td class='text-center'>$no</td>
                  <td>{$row['nama']}</td>
                  <td>".substr($row['deskripsi'],0,50)."...</td>
                  <td class='text-center'><img src='../asset/uploads/{$row['gambar']}' width='80'></td>
                  <td class='text-center'>{$row['tanggal']}</td>
                  <td class='text-center'>
                    <a href='edit.php?jenis=wisata&id={$row['id']}' class='btn btn-warning btn-sm'>
                      <i class='fas fa-edit'></i> Edit
                    </a>
                    <a href='hapus.php?jenis=wisata&id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin hapus?\")'>
                      <i class='fas fa-trash'></i> Hapus
                    </a>
                  </td>
                </tr>";
          $no++;
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>
