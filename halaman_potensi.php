<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Potensi Desa Situihang</title>
    <?php include 'includes/header.php'; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f9fafb; }
        .card {
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border: none;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        .card-img-top {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }
    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0"><i class="bi bi-tree-fill text-success"></i> Potensi Unggulan Desa</h2>
        <a href="index.php" class="btn btn-success">Kembali</a>
    </div>

    <div class="row g-4">
        <?php
        $q = mysqli_query($conn, "SELECT * FROM potensi_desa ORDER BY id DESC") or die(mysqli_error($conn));
        if (mysqli_num_rows($q) > 0) {
            while ($p = mysqli_fetch_assoc($q)) {
        ?>
            <div class="col-sm-6 col-md-4">
                <a href="detail_potensi.php?id=<?= htmlspecialchars($p['id']) ?>" class="text-decoration-none text-dark d-block">
                    <div class="card h-100 shadow-sm">
                        <img src="asset/uploads/<?= htmlspecialchars($p['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($p['judul']) ?>">
                        <div class="card-body text-center d-flex flex-column">
                            <h6 class="card-title fw-bold mb-2"><?= htmlspecialchars($p['judul']) ?></h6>
                            <small class="text-muted mb-auto"><?= htmlspecialchars(substr(strip_tags($p['deskripsi']), 0, 100)) ?>...</small>
                        </div>
                    </div>
                </a>
            </div>
        <?php
            }
        } else {
            echo "<p class='text-muted'>Belum ada data potensi desa yang tersedia.</p>";
        }
        ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>
