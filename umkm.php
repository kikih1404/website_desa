<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Produk UMKM Desa Situihang</title>
    <?php include 'includes/header.php'; 
    require_once 'includes/navbar.php';?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        .card-img-top {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .card-body h5 {
            font-weight: 600;
        }
        .card-body p {
            font-size: 0.9rem;
            color: #555;
        }
        .card-body p.card-text b {
            font-size: 1.1rem;
            color: #28a745;
        }
        .text-decoration-none:hover {
            text-decoration: none !important;
        }
    </style>
</head>
<body>
<div class="container my-5">
    <h2 class="section-title mb-4">
  <i class="bi bi-shop me-2"></i> Produk UMKM Desa
</h2>
    <div class="row">
        <?php
        $q = mysqli_query($conn, "SELECT * FROM umkm ORDER BY id DESC") or die(mysqli_error($conn));
        if (mysqli_num_rows($q) > 0) {
            while ($u = mysqli_fetch_assoc($q)) {
        ?>
            <div class="col-md-4 mb-4">
                <a href="detail_umkm.php?id=<?= htmlspecialchars($u['id']) ?>" class="card h-100 text-decoration-none text-dark shadow-sm">
                    <img src="asset/uploads/<?= htmlspecialchars($u['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($u['nama_produk']) ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($u['nama_produk']) ?></h5>
                        <p class="card-text"><?= htmlspecialchars(substr($u['deskripsi'], 0, 100)) ?>...</p>
                        <p class="card-text"><b>Rp <?= number_format($u['harga']) ?></b></p>
                    </div>
                </a>
            </div>
        <?php
            }
        } else {
            echo "<p class='text-muted'>Belum ada data produk UMKM.</p>";
        }
        ?>
    </div>
    <a href='index.php' class='btn btn-success mt-3'>Kembali</a>
</div>
<?php require_once 'includes/footer.php';?>
</body>
</html>