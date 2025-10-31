<?php
// galeri.php
// Halaman untuk menampilkan galeri foto dan video dengan paginasi.
// Diperbarui untuk performa lebih baik dan keamanan (XSS prevention).

include 'config.php';
include 'includes/header.php';
?>

<style>
    /* CSS Anda */
    body {
        background: linear-gradient(135deg, #f9fafb, #eef2f7);
    }
    .card {
        border-radius: 16px;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        background: #fff;
    }
    .card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    }
    .card img, .card video, .card iframe {
        border-bottom: 1px solid #eee;
        object-fit: cover;
        max-height: 200px;
    }
    .badge {
        font-size: 11px;
        padding: 6px 12px;
        border-radius: 50px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
    .card-body {
        background: #fff;
        transition: background 0.3s ease;
    }
    .card:hover .card-body {
        background: #f0fdf4;
    }
    .card-title {
        font-size: 15px;
        color: #2d3748;
    }
    .text-muted {
        font-size: 13px;
    }
</style>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<?php
// === LOGIKA PAGINASI ===
$per_page = 12; // Jumlah item per halaman
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $per_page;

// Fungsi untuk membuat link paginasi (DIPINDAHKAN KELUAR DARI BLOK IF)
function gallery_page_link($p, $label, $active = false) {
    $params = ['page' => $p];
    $href = 'galeri.php?' . http_build_query($params);
    $class = $active ? 'page-item active' : 'page-item';
    return "<li class='{$class}'><a class='page-link' href='{$href}'>{$label}</a></li>";
}

// Ambil total item untuk menghitung jumlah halaman
$count_sql = "SELECT COUNT(*) AS total FROM galeri";
$count_res = mysqli_query($conn, $count_sql);
$total = 0;
if ($count_res) {
    $r = mysqli_fetch_assoc($count_res);
    $total = (int)$r['total'];
}
$total_pages = ceil($total / $per_page);

// Query untuk mengambil item galeri berdasarkan paginasi dengan prepared statement
$sql = "SELECT * FROM galeri ORDER BY tanggal DESC LIMIT ?, ?";
$stmt = mysqli_prepare($conn, $sql);
if ($stmt === false) {
    die("Error preparing statement: " . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, "ii", $offset, $per_page);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="bi bi-images text-success"></i> Galeri Desa
        </h2>
        <a href="index.php" class="btn btn-outline-success">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row">
        <?php
        if ($res && mysqli_num_rows($res) > 0) {
            while ($g = mysqli_fetch_assoc($res)) {
                // Perbaikan: Tambahkan operator ?? '' untuk mencegah nilai NULL
                $judul = htmlspecialchars($g['judul'] ?? '');
                $keterangan = htmlspecialchars($g['keterangan'] ?? '');
                $id = htmlspecialchars($g['id'] ?? '');
                $tipe = htmlspecialchars($g['tipe'] ?? '');
                $file = htmlspecialchars($g['file'] ?? '');
                $link = htmlspecialchars($g['link'] ?? '');

                echo "<div class='col-sm-6 col-md-4 col-lg-3 mb-4'>
                        <a href='detail_galeri.php?id={$id}' class='text-decoration-none text-dark'>
                            <div class='card h-100 shadow-sm position-relative'>";

                // badge tipe di pojok kanan atas
                $badgeClass = ($tipe == 'foto') ? "bg-success" : "bg-primary";
                $icon = ($tipe == 'foto') ? "bi-camera-fill" : "bi-play-circle-fill";
                echo "<span class='badge {$badgeClass} position-absolute top-0 end-0 m-2 text-uppercase'>
                        <i class='bi {$icon}'></i> {$tipe}
                      </span>";

                // tampilkan konten sesuai tipe
                if ($tipe == 'foto') {
                    echo "<img src='asset/uploads/{$file}' class='card-img-top' alt='{$judul}'>";
                } else {
                    if (!empty($link)) {
                        // video dari link (YouTube embed)
                        echo "<div class='ratio ratio-16x9'>
                                <iframe src='{$link}'
                                        title='{$judul}'
                                        allowfullscreen></iframe>
                              </div>";
                    } else {
                        // video dari file lokal
                        echo "<video class='card-img-top' controls>
                                <source src='asset/uploads/{$file}' type='video/mp4'>
                                Browser Anda tidak mendukung video.
                              </video>";
                    }
                }

                // isi card body
                echo "    <div class='card-body text-center'>
                               <h6 class='card-title fw-bold mb-1'>{$judul}</h6>
                               <small class='text-muted'>{$keterangan}</small>
                             </div>
                           </div>
                         </a>
                       </div>";
            }
        } else {
            echo "<p class='text-muted'>Belum ada galeri.</p>";
        }
        ?>
    </div>

    <!-- Pagination links -->
    <?php if ($total > $per_page): ?>
    <nav aria-label="Halaman galeri">
        <ul class="pagination justify-content-center mt-4">
            <?php
            // Link "Sebelumnya"
            if ($page > 1) {
                echo gallery_page_link($page - 1, '‹ Sebelumnya');
            } else {
                echo "<li class='page-item disabled'><span class='page-link'>‹ Sebelumnya</span></li>";
            }

            // Tautan halaman
            $start = max(1, $page - 2);
            $end = min($total_pages, $page + 2);
            for ($p = $start; $p <= $end; $p++) {
                echo gallery_page_link($p, $p, $p == $page);
            }

            // Link "Berikutnya"
            if ($page < $total_pages) {
                echo gallery_page_link($page + 1, 'Berikutnya ›');
            } else {
                echo "<li class='page-item disabled'><span class='page-link'>Berikutnya ›</span></li>";
            }
            ?>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
