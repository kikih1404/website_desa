<?php
// berita.php
// Halaman daftar berita dengan pencarian, kategori, arsip, dan paginasi.
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php require_once 'includes/header.php'; ?>
</head>
<body>
    <?php require_once 'includes/navbar.php'; ?>

    <?php
    // === LOGIKA PENGOLAHAN DATA ===

    // Ambil parameter dari URL
    $q = isset($_GET['q']) ? trim($_GET['q']) : '';
    $category = isset($_GET['category']) ? trim($_GET['category']) : '';
    $archive = isset($_GET['archive']) ? trim($_GET['archive']) : '';
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $per_page = 6;
    $offset = ($page - 1) * $per_page;

    // Query total
    $count_sql = "SELECT COUNT(*) AS total FROM berita";
    $where_clauses = [];
    $params = [];
    $types = '';

    if ($category !== '') {
        $where_clauses[] = "kategori = ?";
        $params[] = $category;
        $types .= 's';
    }
    if ($q !== '') {
        $where_clauses[] = "(judul LIKE ? OR isi LIKE ?)";
        $params[] = "%$q%";
        $params[] = "%$q%";
        $types .= 'ss';
    }
    if ($archive !== '') {
        $where_clauses[] = "DATE_FORMAT(tanggal, '%Y-%m') = ?";
        $params[] = $archive;
        $types .= 's';
    }

    $where_query = count($where_clauses) ? ' WHERE ' . implode(' AND ', $where_clauses) : '';
    $count_sql .= $where_query;

    $stmt_count = mysqli_prepare($conn, $count_sql);
    if (!empty($params)) mysqli_stmt_bind_param($stmt_count, $types, ...$params);
    mysqli_stmt_execute($stmt_count);
    $count_res = mysqli_stmt_get_result($stmt_count);
    $total = ($count_row = mysqli_fetch_assoc($count_res)) ? (int)$count_row['total'] : 0;
    mysqli_stmt_close($stmt_count);

    $total_pages = $total ? ceil($total / $per_page) : 1;

    // Query berita
    $sql = "SELECT * FROM berita $where_query ORDER BY tanggal DESC LIMIT ?, ?";
    $params[] = $offset;
    $params[] = $per_page;
    $types .= 'ii';

    $stmt_news = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt_news, $types, ...$params);
    mysqli_stmt_execute($stmt_news);
    $res = mysqli_stmt_get_result($stmt_news);
    ?>

    <!-- === TAMPILAN HTML === -->
    <div class="container py-5">
        <div class="row">
            <!-- Kolom Utama -->
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="mb-0"><i class="bi bi-newspaper"></i> Semua Berita</h2>

                    <!-- Form Pencarian -->
                    <form class="d-flex" method="get" action="berita.php" role="search">
                        <?php if ($category !== ''): ?>
                            <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
                        <?php endif; ?>
                        <?php if ($archive !== ''): ?>
                            <input type="hidden" name="archive" value="<?= htmlspecialchars($archive) ?>">
                        <?php endif; ?>
                        <input name="q" class="form-control form-control-sm me-2" type="search" placeholder="Cari judul atau isi..." value="<?= htmlspecialchars($q) ?>">
                        <button class="btn btn-sm btn-success" type="submit">Cari</button>
                    </form>
                </div>

                <!-- Jumlah hasil -->
                <p class="text-muted">
                    Menampilkan <strong><?= $total === 0 ? 0 : ($offset + 1) ?></strong> - 
                    <strong><?= min($offset + $per_page, $total) ?></strong> 
                    dari <strong><?= $total ?></strong> berita.
                </p>

                <?php if ($res && mysqli_num_rows($res) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($res)): 
                        $id = $row['id'];
                        $judul = htmlspecialchars($row['judul']);
                        $tanggal = date("d M Y H:i", strtotime($row['tanggal']));
                        $kategori = htmlspecialchars($row['kategori']);
                        $gambar = !empty($row['gambar']) ? 'asset/uploads/'.$row['gambar'] : 'asset/images/default-news.jpg';
                        $isi = strip_tags($row['isi']);
                        $excerpt = htmlspecialchars(mb_substr($isi, 0, 220, 'UTF-8'));
                    ?>
                    <article class="card mb-4 shadow-sm">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="<?= $gambar ?>" class="img-fluid rounded-start" alt="<?= $judul ?>" style="height:100%; object-fit:cover;">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h5 class="card-title mb-1">
                                            <a href="berita_detail.php?id=<?= $id ?>" class="text-dark text-decoration-none"><?= $judul ?></a>
                                        </h5>
                                        <small class="text-muted"><?= $tanggal ?></small>
                                    </div>
                                    <p class="mb-2"><span class="badge bg-success"><?= $kategori ?></span></p>
                                    <p class="card-text text-muted"><?= $excerpt ?>...</p>
                                    <a href="berita_detail.php?id=<?= $id ?>" class="btn btn-sm btn-outline-success">Baca Selengkapnya →</a>
                                </div>
                            </div>
                        </div>
                    </article>
                    <?php endwhile; ?>

                    <!-- Paginasi -->
                    <nav aria-label="Halaman berita">
                        <ul class="pagination">
                            <?php
                            function page_link($p, $label, $disabled=false) {
                                global $q, $category, $archive;
                                $params = [];
                                if ($q !== '') $params['q'] = $q;
                                if ($category !== '') $params['category'] = $category;
                                if ($archive !== '') $params['archive'] = $archive;
                                $params['page'] = $p;
                                $href = 'berita.php?' . http_build_query($params);
                                $class = $disabled ? 'page-item disabled' : 'page-item';
                                return '<li class="'.trim($class).'"><a class="page-link" href="'.htmlspecialchars($href).'">'.$label.'</a></li>';
                            }

                            if ($page > 1) {
                                echo page_link($page-1, '‹ Sebelumnya');
                            } else {
                                echo '<li class="page-item disabled"><span class="page-link">‹ Sebelumnya</span></li>';
                            }

                            $start = max(1, $page - 2);
                            $end = min($total_pages, $page + 2);
                            if ($start > 1) {
                                echo page_link(1, '1');
                                if ($start > 2) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
                            }
                            for ($p = $start; $p <= $end; $p++) {
                                if ($p == $page) {
                                    echo '<li class="page-item active"><span class="page-link">'.$p.'</span></li>';
                                } else {
                                    echo page_link($p, $p);
                                }
                            }
                            if ($end < $total_pages) {
                                if ($end < $total_pages - 1) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
                                echo page_link($total_pages, $total_pages);
                            }

                            if ($page < $total_pages) {
                                echo page_link($page+1, 'Berikutnya ›');
                            } else {
                                echo '<li class="page-item disabled"><span class="page-link">Berikutnya ›</span></li>';
                            }
                            ?>
                        </ul>
                    </nav>
                <?php else: ?>
                    <div class="alert alert-warning">Belum ada berita yang sesuai.</div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <aside class="col-lg-4">
                <!-- Pencarian -->
                <div class="mb-4">
                    <form class="d-flex" method="get" action="berita.php">
                        <input name="q" value="<?= htmlspecialchars($q) ?>" class="form-control form-control-sm me-2" placeholder="Cari berita..." />
                        <button class="btn btn-sm btn-success">Cari</button>
                    </form>
                </div>

                <!-- Kategori -->
                <div class="mb-4 card p-3">
                    <h6 class="mb-3">Kategori</h6>
                    <ul class="list-unstyled mb-0">
                        <li><a href="berita.php" class="text-decoration-none">Semua</a></li>
                        <?php
                        $cat_res = mysqli_query($conn, "SELECT kategori, COUNT(*) AS c FROM berita GROUP BY kategori ORDER BY c DESC");
                        while ($c = mysqli_fetch_assoc($cat_res)) {
                            $cat_name = htmlspecialchars($c['kategori']);
                            $count = (int)$c['c'];
                            $link = 'berita.php?category='.urlencode($c['kategori']);
                            if ($q !== '') $link .= '&q='.urlencode($q);
                            $active = ($category === $c['kategori']) ? 'fw-bold text-success' : '';
                            echo "<li class='mb-2'><a href='".htmlspecialchars($link)."' class='$active text-decoration-none'>$cat_name <small class='text-muted'>($count)</small></a></li>";
                        }
                        ?>
                    </ul>
                </div>

                <!-- Berita Terbaru -->
                <div class="mb-4 card p-3">
                    <h6 class="mb-3">Berita Terbaru</h6>
                    <?php
                    $latest = mysqli_query($conn, "SELECT id, judul, tanggal FROM berita ORDER BY tanggal DESC LIMIT 5");
                    while ($lt = mysqli_fetch_assoc($latest)) {
                        $lid = $lt['id'];
                        $lj = htmlspecialchars($lt['judul']);
                        $ld = date("d M Y", strtotime($lt['tanggal']));
                        echo "<div class='mb-3'><a href='berita_detail.php?id=$lid' class='text-decoration-none'>$lj</a><div class='text-muted small'>$ld</div></div>";
                    }
                    ?>
                </div>

                <!-- Arsip -->
                <div class="mb-4 card p-3">
                    <h6 class="mb-3">Arsip (bulan)</h6>
                    <ul class="list-unstyled mb-0 small text-muted">
                        <?php
                        $arsip = mysqli_query($conn, "
                            SELECT DATE_FORMAT(tanggal, '%Y-%m') AS ym,
                                DATE_FORMAT(MIN(tanggal), '%M %Y') AS label,
                                COUNT(*) AS c
                            FROM berita
                            GROUP BY ym
                            ORDER BY ym DESC
                            LIMIT 12
                        ");
                        while($a = mysqli_fetch_assoc($arsip)){
                            $link = 'berita.php?archive='.$a['ym'];
                            echo "<li><a href='".htmlspecialchars($link)."' class='text-decoration-none'>{$a['label']} <span class='text-muted'>({$a['c']})</span></a></li>";
                        }
                        ?>
                    </ul>
                </div>
            </aside>
        </div>
    </div>

    <?php require_once 'includes/footer.php'; ?>
</body>
</html>
