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
$sql    = "SELECT * FROM `$tabel` WHERE id=$id";
$result = mysqli_query($conn, $sql);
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
} else {
    die("<h3 style='color:red'> Tabel <b>$tabel</b> tidak dikenali.</h3>");
}

//  Proses update saat form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $updates = [];

    foreach ($fields as $col) {
        if (isset($_FILES[$col]) && $_FILES[$col]['error'] == 0) {
            // --- Upload file ---
            $filename = time() . "_" . basename($_FILES[$col]['name']);
            $targetPath = "../../asset/uploads/" . $filename;

            if (move_uploaded_file($_FILES[$col]['tmp_name'], $targetPath)) {
                // hapus file lama
                if (!empty($data[$col]) && file_exists("../../asset/uploads/" . $data[$col])) {
                    unlink("../../asset/uploads/" . $data[$col]);
                }
                $updates[] = "`$col`='$filename'";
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
        <?php foreach ($fields as $col): ?>
          <div class="mb-3">
            <label class="form-label"><?= ucfirst(str_replace("_"," ",$col)) ?></label>
            <?php if (preg_match('/file|foto/', $col)): ?>
              <?php if (!empty($data[$col])): ?>
                <p>File lama: <a href="../../asset/uploads/<?= $data[$col] ?>" target="_blank" class="link-primary">
                  <i class="bi bi-file-earmark-text"></i> <?= $data[$col] ?>
                </a></p>
              <?php endif; ?>
              <input type="file" name="<?= $col ?>" class="form-control">
            <?php elseif ($col == "sambutan" || $col == "visi" || $col == "misi" || $col == "deskripsi"): ?>
              <textarea name="<?= $col ?>" rows="5" class="form-control"><?= htmlspecialchars($data[$col] ?? '') ?></textarea>
            <?php else: ?>
              <input type="text" name="<?= $col ?>" value="<?= htmlspecialchars($data[$col] ?? '') ?>" class="form-control">
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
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
