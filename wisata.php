<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Wisata Desa Situihang</title>
    <?php include 'includes/header.php'; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f9fafb; }
        .card {
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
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
<?php include 'includes/navbar.php'; ?>
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0"><i class="bi bi-geo-alt-fill text-danger"></i> Wisata Desa</h2>
        <a href="index.php" class="btn btn-success">Kembali</a>
    </div>

    <div class="row">
        <?php
        $q = mysqli_query($conn, "SELECT * FROM wisata ORDER BY id DESC") or die(mysqli_error($conn));
        if (mysqli_num_rows($q) > 0) {
            while ($w = mysqli_fetch_assoc($q)) {
                $gambar = !empty($w['gambar']) ? "asset/uploads/" . htmlspecialchars($w['gambar']) : "asset/no-image.png";
        ?>
            <div class="col-sm-6 col-md-4 mb-4">
                <a href="detail_wisata.php?id=<?= htmlspecialchars($w['id']) ?>" class="text-decoration-none text-dark d-block">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= $gambar ?>" class="card-img-top" alt="<?= htmlspecialchars($w['nama']) ?>">
                        <div class="card-body text-center">
                            <h6 class="card-title fw-bold mb-2"><?= htmlspecialchars($w['nama']) ?></h6>
                            <small class="text-muted"><?= htmlspecialchars(substr(strip_tags($w['deskripsi']), 0, 100)) ?>...</small>
                        </div>
                    </div>
                </a>
            </div>
        <?php
            }
        } else {
            echo "<p class='text-muted'>Belum ada wisata desa.</p>";
        }
        ?>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
</body>
</html>
