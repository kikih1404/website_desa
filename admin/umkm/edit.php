<?php
include "../../config.php";

// Ambil parameter dari URL
$tabel = $_GET['tabel'] ?? '';
$id    = $_GET['id'] ?? 0;

// Validasi parameter
if (!$tabel || !$id) {
    die("<h3 style='color:red'> Parameter tidak lengkap.<br>Gunakan URL: edit.php?tabel=nama_tabel&id=angka</h3>");
}

// Ambil data lama
$sql_select = "SELECT * FROM `$tabel` WHERE id=$id";
$result = mysqli_query($conn, $sql_select);
if (!$result) {
    die("<h3 style='color:red'> Query gagal: " . mysqli_error($conn) . "</h3>");
}
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("<h3 style='color:red'> Data tidak ditemukan di tabel <b>$tabel</b> dengan id=$id</h3>");
}

// Tentukan kolom yang akan diedit sesuai tabel
$fields = [];
if ($tabel == "profil_desa") {
    $fields = ["nama_desa", "nama_kepala", "sambutan", "foto"];
} elseif ($tabel == "perangkat_desa") {
    $fields = ["nama", "jabatan", "foto"];
} elseif ($tabel == "visi_misi") {
    $fields = ["visi", "misi"];
} elseif ($tabel == "letak_geografis") {
    $fields = ["deskripsi"];
} elseif ($tabel == "peta_administratif") {
    $fields = ["judul", "file_peta"];
} elseif ($tabel == "struktur_organisasi") {
    $fields = ["judul", "file_struktur"];
} elseif ($tabel == "umkm") {
    // Tambahkan kontak_penjual di sini
    $fields = ["nama_produk", "harga", "deskripsi", "nama_penjual", "kontak_penjual", "gambar"];
} else {
    die("<h3 style='color:red'> Tabel <b>$tabel</b> tidak dikenali.</h3>");
}

//  Proses update saat form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $updates = [];

    foreach ($fields as $col) {
        if (preg_match('/file|foto|gambar/', $col) && isset($_FILES[$col]) && $_FILES[$col]['error'] == 0) {
            // --- Upload file ---
            $filename = time() . "_" . basename($_FILES[$col]['name']);
            $targetPath = "../../asset/uploads/" . $filename;

            if (move_uploaded_file($_FILES[$col]['tmp_name'], $targetPath)) {
                // hapus file lama
                if (!empty($data[$col]) && file_exists("../../asset/uploads/" . $data[$col])) {
                    unlink("../../asset/uploads/" . $data[$col]);
                }
                $updates[] = "`$col`='". mysqli_real_escape_string($conn, $filename) ."'";
            }
        } elseif (isset($_POST[$col])) {
            $val = mysqli_real_escape_string($conn, $_POST[$col]);
            $updates[] = "`$col`='$val'";
        }
    }

    if (!empty($updates)) {
        $sqlUpdate = "UPDATE `$tabel` SET " . implode(",", $updates) . " WHERE id=$id";
        if (mysqli_query($conn, $sqlUpdate)) {
            header("Location: index.php");
            exit;
        } else {
            echo "<p style='color:red'>❌ Gagal update: " . mysqli_error($conn) . "</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Data - <?= htmlspecialchars($tabel) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card shadow">
    <div class="card-header bg-warning text-dark">
      <h4 class="mb-0">
        <i class="bi bi-pencil-square"></i> Edit Data (<?= ucfirst(str_replace("_"," ",$tabel)) ?>)
      </h4>
    </div>
    <div class="card-body">
      <form method="post" enctype="multipart/form-data">
        <?php if ($tabel == "profil_desa"): ?>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
                <input class="form-control" name="nama_desa" value="<?= htmlspecialchars($data['nama_desa'] ?? '') ?>" placeholder="Nama Desa">
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-person-circle"></i></span>
                <input class="form-control" name="nama_kepala" value="<?= htmlspecialchars($data['nama_kepala'] ?? '') ?>" placeholder="Nama Kepala Desa">
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-chat-left-text-fill"></i></span>
                <textarea class="form-control" name="sambutan" placeholder="Sambutan"><?= htmlspecialchars($data['sambutan'] ?? '') ?></textarea>
            </div>
            <label class="form-label"><i class="bi bi-camera-fill"></i> Foto Kepala Desa</label>
            <?php if (!empty($data['foto'])): ?>
                <p>File lama: <a href="../../asset/uploads/<?= $data['foto'] ?>" target="_blank" class="link-primary"><i class="bi bi-file-earmark-text"></i> <?= htmlspecialchars($data['foto']) ?></a></p>
                <img src="../../asset/uploads/<?= htmlspecialchars($data['foto']) ?>" alt="Preview" class="img-thumbnail mb-2" style="max-width: 200px;">
            <?php endif; ?>
            <input type="file" name="foto" class="form-control">

        <?php elseif ($tabel == "perangkat_desa"): ?>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                <input class="form-control" name="nama" value="<?= htmlspecialchars($data['nama'] ?? '') ?>" placeholder="Nama">
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-briefcase-fill"></i></span>
                <input class="form-control" name="jabatan" value="<?= htmlspecialchars($data['jabatan'] ?? '') ?>" placeholder="Jabatan">
            </div>
            <label class="form-label"><i class="bi bi-camera-fill"></i> Foto Perangkat</label>
            <?php if (!empty($data['foto'])): ?>
                <p>File lama: <a href="../../asset/uploads/<?= $data['foto'] ?>" target="_blank" class="link-primary"><i class="bi bi-file-earmark-text"></i> <?= htmlspecialchars($data['foto']) ?></a></p>
                <img src="../../asset/uploads/<?= htmlspecialchars($data['foto']) ?>" alt="Preview" class="img-thumbnail mb-2" style="max-width: 200px;">
            <?php endif; ?>
            <input type="file" name="foto" class="form-control">
            
        <?php elseif ($tabel == "visi_misi"): ?>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-eye-fill"></i></span>
                <textarea class="form-control" name="visi" placeholder="Visi"><?= htmlspecialchars($data['visi'] ?? '') ?></textarea>
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-bullseye"></i></span>
                <textarea class="form-control" name="misi" placeholder="Misi"><?= htmlspecialchars($data['misi'] ?? '') ?></textarea>
            </div>

        <?php elseif ($tabel == "letak_geografis"): ?>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-map-fill"></i></span>
                <textarea class="form-control" name="deskripsi" placeholder="Deskripsi"><?= htmlspecialchars($data['deskripsi'] ?? '') ?></textarea>
            </div>
        
        <?php elseif ($tabel == "peta_administratif"): ?>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-pin-map-fill"></i></span>
                <input class="form-control" name="judul" value="<?= htmlspecialchars($data['judul'] ?? '') ?>" placeholder="Judul">
            </div>
            <label class="form-label"><i class="bi bi-upload"></i> File Peta</label>
            <?php if (!empty($data['file_peta'])): ?>
                <p>File lama: <a href="../../asset/uploads/<?= $data['file_peta'] ?>" target="_blank" class="link-primary"><i class="bi bi-file-earmark-text"></i> <?= htmlspecialchars($data['file_peta']) ?></a></p>
            <?php endif; ?>
            <input type="file" name="file_peta" class="form-control">

        <?php elseif ($tabel == "struktur_organisasi"): ?>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-diagram-3-fill"></i></span>
                <input class="form-control" name="judul" value="<?= htmlspecialchars($data['judul'] ?? '') ?>" placeholder="Judul">
            </div>
            <label class="form-label"><i class="bi bi-upload"></i> File Struktur</label>
            <?php if (!empty($data['file_struktur'])): ?>
                <p>File lama: <a href="../../asset/uploads/<?= $data['file_struktur'] ?>" target="_blank" class="link-primary"><i class="bi bi-file-earmark-text"></i> <?= htmlspecialchars($data['file_struktur']) ?></a></p>
            <?php endif; ?>
            <input type="file" name="file_struktur" class="form-control">

        <?php elseif ($tabel == "umkm"): ?>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-box-seam-fill"></i></span>
                <input class="form-control" name="nama_produk" value="<?= htmlspecialchars($data['nama_produk'] ?? '') ?>" placeholder="Nama Produk">
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
                <input type="text" class="form-control" name="harga" value="<?= htmlspecialchars($data['harga'] ?? '') ?>" placeholder="Harga (contoh: 50.000)">
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                <textarea class="form-control" name="deskripsi" placeholder="Deskripsi Produk"><?= htmlspecialchars($data['deskripsi'] ?? '') ?></textarea>
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-person-badge-fill"></i></span>
                <input class="form-control" name="nama_penjual" value="<?= htmlspecialchars($data['nama_penjual'] ?? '') ?>" placeholder="Nama Penjual">
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                <input class="form-control" name="kontak_penjual" value="<?= htmlspecialchars($data['kontak_penjual'] ?? '') ?>" placeholder="Kontak Penjual (hanya angka, cth: 628123456789)">
            </div>
            <label class="form-label"><i class="bi bi-image-fill"></i> Gambar Produk</label>
            <?php if (!empty($data['gambar'])): ?>
                <p>File lama: <a href="../../asset/uploads/<?= $data['gambar'] ?>" target="_blank" class="link-primary"><i class="bi bi-file-earmark-text"></i> <?= htmlspecialchars($data['gambar']) ?></a></p>
                <img src="../../asset/uploads/<?= htmlspecialchars($data['gambar']) ?>" alt="Preview" class="img-thumbnail mb-2" style="max-width: 200px;">
            <?php endif; ?>
            <input type="file" name="gambar" class="form-control">

        <?php else: ?>
            <div class="alert alert-danger">
                Tabel tidak dikenali.
            </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-success">
          <i class="bi bi-save"></i> Simpan
        </button>
        <a href="index.php" class="btn btn-secondary">
          <i class="bi bi-arrow-left-circle"></i> Batal
        </a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
