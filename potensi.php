<?php
// Menggunakan require_once untuk file krusial agar aplikasi berhenti jika file tidak ada
require_once 'config.php';
require_once 'includes/header.php';
require_once 'includes/navbar.php';

/**
 * Fungsi untuk mencetak header section.
 * @param string $iconClass Kelas ikon Bootstrap.
 * @param string $title Judul section.
 * @param string|null $linkHref URL link "Lihat Selengkapnya".
 * @param string|null $linkText Teks link.
 */
function printSectionHeader($iconClass, $title, $linkHref = null, $linkText = null)
{
    echo '<div class="section-header d-flex justify-content-between align-items-center mb-4">';
    echo ' <h2><i class="' . htmlspecialchars($iconClass) . '"></i> ' . htmlspecialchars($title) . '</h2>';
    if ($linkHref && $linkText) {
        echo ' <a href="' . htmlspecialchars($linkHref) . '" class="btn btn-outline-success btn-sm">' . htmlspecialchars($linkText) . ' ↗</a>';
    }
    echo '</div>';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Potensi Desa Situihang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f9fafb;
            color: #333;
        }

        .page-hero {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('asset/images/header1.webp') center center no-repeat;
            background-size: cover;
            color: white;
            padding: 8rem 0;
            margin-bottom: 3rem;
            border-radius: 12px;
            text-align: center;
        }

        .page-hero h1 {
            font-weight: 700;
            font-size: 3rem;
        }

        .section-header h2 {
            font-weight: 600;
            color: #1a734e;
            font-size: 1.75rem;
        }

        .card {
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border: none;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .card img {
            height: 250px;
            object-fit: cover;
            width: 100%;
        }

        .card-body {
            padding: 1.5rem;
        }

        .divider {
            border-top: 3px solid #e0e0e0;
            width: 50px;
            margin: 2rem auto;
            border-radius: 5px;
        }

        @media (max-width: 768px) {
            .page-hero {
                padding: 4rem 0;
            }
            .page-hero h1 {
                font-size: 2.25rem;
            }
        }
    </style>
</head>
<body>

<section class="page-hero" data-aos="fade">
    <div class="container">
        <h1 class="display-4 fw-bold">Potensi Desa Situihang</h1>
        <p class="lead">Berbagai Potensi Unggulan dari Desa Situihang</p>
    </div>
</section>

<section id="main-content">
    <div class="container py-5">
        <div class="potensi-utama-section mb-5">
            <?php printSectionHeader('bi bi-tree-fill', 'Potensi Unggulan Desa', 'halaman_potensi.php', 'Lihat Selengkapnya'); ?>
            <div class="row g-4">
                <?php
                $potensiQuery = mysqli_query($conn, "SELECT * FROM potensi_desa ORDER BY id DESC") or die(mysqli_error($conn));
                if (mysqli_num_rows($potensiQuery) > 0) {
                    while ($row = mysqli_fetch_assoc($potensiQuery)) :
                ?>
                        <div class="col-sm-6 col-md-4" data-aos="fade-up">
                            <a href="detail_potensi.php?id=<?= htmlspecialchars($row['id']) ?>" class="text-decoration-none text-dark d-block">
                                <div class="card shadow-sm h-100">
                                    <img src="asset/uploads/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['judul']) ?>">
                                    <div class="card-body d-flex flex-column">
                                        <h6 class="fw-bold"><?= htmlspecialchars($row['judul']) ?></h6>
                                        <p class="card-text text-muted mb-auto"><?= htmlspecialchars(substr(strip_tags($row['deskripsi']), 0, 100)) ?>...</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                <?php
                    endwhile;
                } else {
                    echo "<div class='col-12'><p class='text-center text-muted'>Belum ada data potensi desa yang tersedia.</p></div>";
                }
                ?>
            </div>
        </div>

        <div class="divider"></div>

        <div class="wisata-section mb-5">
            <?php printSectionHeader('bi bi-geo-alt-fill', 'Wisata Desa', 'wisata.php', 'Lihat Selengkapnya'); ?>
            <div class="row g-4">
                <?php
                $wisataQuery = mysqli_query($conn, "SELECT * FROM wisata ORDER BY id DESC") or die(mysqli_error($conn));
                if (mysqli_num_rows($wisataQuery) > 0) {
                    while ($row = mysqli_fetch_assoc($wisataQuery)) :
                ?>
                        <div class="col-sm-6 col-md-4" data-aos="fade-up">
                            <a href="detail_wisata.php?id=<?= htmlspecialchars($row['id']) ?>" class="text-decoration-none text-dark d-block">
                                <div class="card shadow-sm h-100">
                                    <img src="asset/uploads/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['nama']) ?>">
                                    <div class="card-body d-flex flex-column">
                                        <h6 class="fw-bold"><?= htmlspecialchars($row['nama']) ?></h6>
                                        <p class="card-text text-muted mb-auto"><?= htmlspecialchars(substr(strip_tags($row['deskripsi']), 0, 100)) ?>...</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                <?php
                    endwhile;
                } else {
                    echo "<div class='col-12'><p class='text-center text-muted'>Belum ada data wisata yang tersedia.</p></div>";
                }
                ?>
            </div>
        </div>

        <div class="divider"></div>

        <div class="umkm-section mt-5">
            <?php printSectionHeader('bi bi-shop', 'Produk UMKM', 'umkm.php', 'Lihat Selengkapnya'); ?>
            <div class="row g-4">
                <?php
                $umkmQuery = mysqli_query($conn, "SELECT * FROM umkm ORDER BY id DESC") or die(mysqli_error($conn));
                if (mysqli_num_rows($umkmQuery) > 0) {
                    while ($row = mysqli_fetch_assoc($umkmQuery)) :
                ?>
                        <div class="col-sm-6 col-md-4" data-aos="fade-up" data-aos-delay="100">
                            <a href="detail_umkm.php?id=<?= htmlspecialchars($row['id']) ?>" class="text-decoration-none text-dark d-block">
                                <div class="card shadow-sm h-100">
                                    <img src="asset/uploads/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['nama_produk']) ?>">
                                    <div class="card-body d-flex flex-column">
                                        <h6 class="fw-bold"><?= htmlspecialchars($row['nama_produk']) ?></h6>
                                        <p class="card-text text-muted mb-auto"><?= htmlspecialchars(substr(strip_tags($row['deskripsi']), 0, 100)) ?>...</p>
                                        <p class="text-success fw-bold mt-2">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                <?php
                    endwhile;
                } else {
                    echo "<div class='col-12'><p class='text-center text-muted'>Belum ada data produk UMKM yang tersedia.</p></div>";
                }
                ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
</body>
</html>