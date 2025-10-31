<?php
// Menggunakan require_once untuk file krusial agar aplikasi berhenti jika file tidak ada
require_once 'config.php';
require_once 'includes/header.php'; 
?>

<body>
<?php require_once 'includes/navbar.php'; ?>

<?php
/**
 * Fungsi untuk mencetak header section.
 * @param string $iconClass Kelas ikon Bootstrap.
 * @param string $title Judul section.
 * @param string|null $linkHref URL link "Lihat Selengkapnya".
 * @param string|null $linkText Teks link.
 */
function printSectionHeader($iconClass, $title, $linkHref = null, $linkText = null) {
    echo '<div class="section-header d-flex justify-content-between align-items-center mb-4">';
    echo '  <h2 class="fw-bold fs-4"><i class="' . htmlspecialchars($iconClass) . ' me-2 text-success"></i> ' . htmlspecialchars($title) . '</h2>';
    if ($linkHref && $linkText) {
        echo '  <a href="' . htmlspecialchars($linkHref) . '" class="btn btn-outline-success btn-sm rounded-pill px-3">' . htmlspecialchars($linkText) . ' ↗</a>';
    }
    echo '</div>';
}
?>
<?php require_once 'includes/hero.php'; ?>

<section class="py-4 bg-white">
  <div class="container">
    <?php printSectionHeader('bi bi-compass-fill', 'Jelajahi Desa'); ?>
    <div class="row g-3 text-center">

      <div class="col-3 col-sm-3 col-md-2 col-lg-2 d-flex">
        <a href="profil.php" class="menu-card w-100">
          <div class="menu-icon">
            <i class="fa-solid fa-house"></i>
          </div>
          <p>Profil Desa</p>
        </a>
      </div>

      <div class="col-3 col-sm-3 col-md-2 col-lg-2 d-flex">
        <a href="berita.php" class="menu-card w-100">
          <div class="menu-icon">
            <i class="fa-solid fa-newspaper"></i>
          </div>
          <p>Berita</p>
        </a>
      </div>

      <div class="col-3 col-sm-3 col-md-2 col-lg-2 d-flex">
        <a href="galeri.php" class="menu-card w-100">
          <div class="menu-icon">
            <i class="fa-solid fa-image"></i>
          </div>
          <p>Galeri</p>
        </a>
      </div>

      <div class="col-3 col-sm-3 col-md-2 col-lg-2 d-flex">
        <a href="apbd.php" class="menu-card w-100">
          <div class="menu-icon">
            <i class="fa-solid fa-coins"></i>
          </div>
          <p>APBDes</p>
        </a>
      </div>

      <div class="col-3 col-sm-3 col-md-2 col-lg-2 d-flex">
        <a href="profil.php#struktur-organisasi" class="menu-card w-100">
          <div class="menu-icon">
            <i class="fa-solid fa-users"></i>
          </div>
          <p>Struktur</p>
        </a>
      </div>

      <div class="col-3 col-sm-3 col-md-2 col-lg-2 d-flex">
        <a href="umkm.php" class="menu-card w-100">
          <div class="menu-icon">
            <i class="fa-solid fa-store"></i>
          </div>
          <p>Produk UMKM</p>
        </a>
      </div>

      <div class="col-3 col-sm-3 col-md-2 col-lg-2 d-flex">
        <a href="potensi.php" class="menu-card w-100">
          <div class="menu-icon">
            <i class="fa-solid fa-mountain"></i>
          </div>
          <p>Potensi Desa</p>
        </a>
      </div>

      <div class="col-3 col-sm-3 col-md-2 col-lg-2 d-flex">
        <a href="kontak.php" class="menu-card w-100">
          <div class="menu-icon">
            <i class="fa-solid fa-phone"></i>
          </div>
          <p>Kontak</p>
        </a>
      </div>

    </div>
  </div>
</section>


<section id="profil" class="py-5 bg-light">
    <div class="container">
        <?php printSectionHeader('bi bi-person-badge', 'Sambutan Kepala Desa'); ?>
        <?php
        $stmt = mysqli_prepare($conn, "SELECT * FROM profil_desa ORDER BY id DESC LIMIT 1");
        if ($stmt) {
            mysqli_stmt_execute($stmt);
            $q = mysqli_stmt_get_result($stmt);
            if(mysqli_num_rows($q) > 0){
                $row = mysqli_fetch_assoc($q);
                $foto_path = 'asset/uploads/' . htmlspecialchars($row['foto']);
                echo '<div class="card p-4 shadow-sm rounded-4 border-0" data-aos="fade-right">
                        <div class="row align-items-center">
                            <div class="col-md-4 text-center mb-3 mb-md-0">
                                <img src="' . $foto_path . '" class="img-fluid rounded-circle border border-5 border-success p-1" alt="Foto '.htmlspecialchars($row['nama_kepala']).'" style="width: 200px; height: 200px; object-fit: cover;">
                            </div>
                            <div class="col-md-8">
                                <h5 class="fw-bold mt-3 mt-md-0 text-success">'.htmlspecialchars($row['nama_kepala']).'</h5>
                                <p class="text-muted small mb-2">Kepala Desa</p>
                                <blockquote class="blockquote fst-italic">
                                  <p class="mb-0">"'.htmlspecialchars($row['sambutan']).'"</p>
                                </blockquote>
                            </div>
                        </div>
                    </div>';
            } else {
                echo "<p class='text-center text-muted'>Belum ada data sambutan.</p>";
            }
            mysqli_stmt_close($stmt);
        } else {
            // Error handling untuk prepared statement
            error_log("Error preparing statement for profil_desa: " . mysqli_error($conn));
            echo "<p class='text-center text-danger'>Terjadi kesalahan pada server.</p>";
        }
        ?>
    </div>
</section>

<section class="sotk-section py-5 bg-white">
    <div class="container">
        <?php printSectionHeader('bi bi-people-fill', 'Perangkat Desa', 'perangkat.php', 'Lihat Selengkapnya'); ?>
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                <?php
                // Diperbarui: Mengambil 7 data
                $stmt = mysqli_prepare($conn, "SELECT * FROM perangkat_desa ORDER BY id ASC LIMIT 7");
                if ($stmt) {
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    while ($row = mysqli_fetch_assoc($result)) {
                        $foto = !empty($row['foto']) ? "asset/uploads/" . htmlspecialchars($row['foto']) : "assets/images/default.png";
                        echo '
                        <div class="swiper-slide">
                            <div class="card text-center h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                                <div class="card-img-top-wrapper bg-light p-4">
                                    <img src="'.$foto.'" class="mx-auto" style="width:140px;height:140px;object-fit:cover;border-radius:50%;border: 3px solid #198754;" alt="Foto '.htmlspecialchars($row['nama']).'">
                                </div>
                                <div class="card-body">
                                    <h6 class="fw-bold">'.htmlspecialchars($row['jabatan']).'</h6>
                                    <p class="text-muted small">'.htmlspecialchars($row['nama']).'</p>
                                </div>
                            </div>
                        </div>';
                    }
                    mysqli_stmt_close($stmt);
                } else {
                    error_log("Error preparing statement for perangkat_desa: " . mysqli_error($conn));
                }
                ?>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </div>
</section>

<?php
$stmt = mysqli_prepare($conn, "SELECT * FROM penduduk ORDER BY tahun DESC LIMIT 1");
$data = [];
if ($stmt) {
    mysqli_stmt_execute($stmt);
    $statistik_result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($statistik_result);
    mysqli_stmt_close($stmt);
} else {
    error_log("Error preparing statement for penduduk: " . mysqli_error($conn));
}
?>
<section id="statistik" class="py-5 bg-light">
  <div class="container">
    <?php printSectionHeader('bi bi-graph-up', 'Statistik Penduduk', 'statistik.php', 'Lihat Selengkapnya'); ?>

    <div class="row g-3 text-center">
      <div class="col-6 col-md-3">
        <div class="stat-box p-3 rounded bg-white h-100">
          <i class="bi bi-people fs-3 d-block mb-2 text-success"></i>
          <h3 class="fw-bold text-success mb-1 counter" data-target="<?= htmlspecialchars($data['total'] ?? 0); ?>">0</h3>
          <p class="mb-0">Jumlah Penduduk</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-box p-3 rounded bg-white h-100">
          <i class="bi bi-gender-male fs-3 d-block mb-2 text-success"></i>
          <h3 class="fw-bold text-success mb-1 counter" data-target="<?= htmlspecialchars($data['laki'] ?? 0); ?>">0</h3>
          <p class="mb-0">Laki-laki</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-box p-3 rounded bg-white h-100">
          <i class="bi bi-gender-female fs-3 d-block mb-2 text-success"></i>
          <h3 class="fw-bold text-success mb-1 counter" data-target="<?= htmlspecialchars($data['perempuan'] ?? 0); ?>">0</h3>
          <p class="mb-0">Perempuan</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-box p-3 rounded bg-white h-100">
          <i class="bi bi-house-door fs-3 d-block mb-2 text-success"></i>
          <h3 class="fw-bold text-success mb-1 counter" data-target="<?= htmlspecialchars($data['kk'] ?? 0); ?>">0</h3>
          <p class="mb-0">Kartu Keluarga</p>
        </div>
      </div>
    </div>
  </div>
</section>



<section id="apbdes" class="py-5 bg-white">
  <div class="container">
    <?php printSectionHeader('bi bi-cash-coin', 'APBDes', 'apbd.php', 'Lihat Selengkapnya'); ?>

    <?php
    // Ambil tahun terakhir
    $q_tahun_stmt = mysqli_prepare($conn, "
        SELECT tahun FROM (
            SELECT tahun FROM apbd_pendapatan
            UNION
            SELECT tahun FROM apbd_belanja
        ) t ORDER BY tahun DESC LIMIT 1
    ");
    
    $tahun = null;
    if ($q_tahun_stmt) {
        mysqli_stmt_execute($q_tahun_stmt);
        $q_tahun_result = mysqli_stmt_get_result($q_tahun_stmt);
        if(mysqli_num_rows($q_tahun_result) > 0){
            $tahun = mysqli_fetch_assoc($q_tahun_result)['tahun'];
        }
        mysqli_stmt_close($q_tahun_stmt);
    } else {
        error_log("Error preparing statement for tahun: " . mysqli_error($conn));
    }

    if ($tahun !== null):
        // Ambil total pendapatan
        $q_pendapatan_stmt = mysqli_prepare($conn, "SELECT SUM(jumlah) as total FROM apbd_pendapatan WHERE tahun = ?");
        mysqli_stmt_bind_param($q_pendapatan_stmt, 'i', $tahun);
        mysqli_stmt_execute($q_pendapatan_stmt);
        $q_pendapatan_result = mysqli_stmt_get_result($q_pendapatan_stmt);
        $pendapatan = mysqli_fetch_assoc($q_pendapatan_result)['total'] ?? 0;
        mysqli_stmt_close($q_pendapatan_stmt);

        // Ambil total belanja
        $q_belanja_stmt = mysqli_prepare($conn, "SELECT SUM(jumlah) as total FROM apbd_belanja WHERE tahun = ?");
        mysqli_stmt_bind_param($q_belanja_stmt, 'i', $tahun);
        mysqli_stmt_execute($q_belanja_stmt);
        $q_belanja_result = mysqli_stmt_get_result($q_belanja_stmt);
        $belanja = mysqli_fetch_assoc($q_belanja_result)['total'] ?? 0;
        mysqli_stmt_close($q_belanja_stmt);

        // Hitung surplus
        $surplus = $pendapatan - $belanja;
    ?>
    <div class="card border-0 shadow-sm rounded-4 p-4">
      <div class="card-body text-center">
        <h4 class="fw-bold text-success mb-2">APB Desa Situhiang Tahun <?= htmlspecialchars($tahun); ?></h4>
        <p class="mb-4 text-muted">Desa Situhiang, Kecamatan Pagelaran, Kabupaten Cianjur, Provinsi Jawa Barat</p>

        <div class="row g-3">
          <!-- Pendapatan -->
          <div class="col-12 col-md-4">
            <div class="apb-box p-4 rounded bg-light h-100">
              <i class="bi bi-house-door-fill text-success fs-2 mb-2"></i>
              <h6 class="mb-1 text-muted">Pendapatan</h6>
              <h5 class="fw-bold text-success mb-0">Rp <?= number_format($pendapatan, 0, ',', '.'); ?></h5>
            </div>
          </div>

          <!-- Belanja -->
          <div class="col-12 col-md-4">
            <div class="apb-box p-4 rounded bg-light h-100">
              <i class="bi bi-cash-stack text-danger fs-2 mb-2"></i>
              <h6 class="mb-1 text-muted">Belanja</h6>
              <h5 class="fw-bold text-danger mb-0">Rp <?= number_format($belanja, 0, ',', '.'); ?></h5>
            </div>
          </div>

          <!-- Surplus / Defisit -->
          <div class="col-12 col-md-4">
            <div class="apb-box p-4 rounded bg-light h-100">
              <i class="bi bi-graph-up-arrow <?= $surplus >= 0 ? 'text-success' : 'text-danger'; ?> fs-2 mb-2"></i>
              <h6 class="mb-1 text-muted">Surplus / Defisit</h6>
              <h5 class="fw-bold <?= $surplus >= 0 ? 'text-success' : 'text-danger'; ?> mb-0">
                Rp <?= number_format($surplus, 0, ',', '.'); ?>
              </h5>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php else: ?>
      <div class="alert alert-warning">Data APBDes belum tersedia.</div>
    <?php endif; ?>
  </div>
</section>

<?php
$beritaQuery = mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal DESC LIMIT 6") or die(mysqli_error($conn));
?>
<section id="berita" class="py-5 bg-light">
  <div class="container">
    <?php printSectionHeader('bi bi-newspaper', 'Berita Desa', 'berita.php', 'Lihat Semua'); ?>

    <!-- Wrapper Swiper -->
    <div class="swiper berita-swiper">
      <div class="swiper-wrapper">
        <?php
        $stmt = mysqli_prepare($conn, "SELECT * FROM berita ORDER BY tanggal DESC LIMIT 6");
        if ($stmt) {
            mysqli_stmt_execute($stmt);
            $beritaQuery = mysqli_stmt_get_result($stmt);
            while($row = mysqli_fetch_assoc($beritaQuery)) :
                $gambar = !empty($row['gambar']) ? "asset/uploads/" . htmlspecialchars($row['gambar']) : "asset/no-image.png";
        ?>
        <div class="swiper-slide">
          <a href="berita_detail.php?id=<?= htmlspecialchars($row['id']); ?>" 
             class="card h-100 shadow-sm text-decoration-none text-dark border-0 rounded-4 overflow-hidden">
            <div class="card-img-wrapper" style="overflow: hidden; height: 180px;">
              <img src="<?= $gambar; ?>" class="card-img-top w-100 h-100 object-fit-cover" alt="<?= htmlspecialchars($row['judul']); ?>">
            </div>
            <div class="card-body">
              <h6 class="fw-bold mb-1"><?= htmlspecialchars($row['judul']); ?></h6>
              <small class="text-muted d-block mb-2">
                <i class="bi bi-calendar-event me-1"></i> <?= date("d M Y", strtotime($row['tanggal'])); ?>
              </small>
              <p class="card-text text-truncate">
                <?= substr(strip_tags($row['isi']), 0, 100); ?>...
              </p>
            </div>
          </a>
        </div>
        <?php endwhile;
            mysqli_stmt_close($stmt);
        } else {
            error_log("Error preparing statement for berita: " . mysqli_error($conn));
        }
        ?>
      </div>

      <!-- Tombol navigasi -->
      <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="swiper-button-prev berita-prev"></div>
        <div class="swiper-button-next berita-next"></div>
      </div>
    </div>
</section>

<section id="wisata" class="py-5 bg-white">
  <div class="container">
    <?php printSectionHeader('bi bi-geo-alt-fill', 'Wisata Desa', 'wisata.php', 'Lihat Selengkapnya'); ?>

    <!-- Swiper Wrapper -->
    <div class="swiper wisata-swiper">
      <div class="swiper-wrapper">
        <?php
        $stmt = mysqli_prepare($conn, "SELECT * FROM wisata ORDER BY id DESC LIMIT 6");
        if ($stmt) {
            mysqli_stmt_execute($stmt);
            $wisata = mysqli_stmt_get_result($stmt);
            while($row = mysqli_fetch_assoc($wisata)) :
        ?>
        <div class="swiper-slide">
          <a href="detail_wisata.php?id=<?= htmlspecialchars($row['id']); ?>" 
             class="card shadow-sm h-100 text-decoration-none text-dark border-0 rounded-4 overflow-hidden">
            <div class="card-img-wrapper" style="overflow: hidden; height: 200px;">
              <img src="asset/uploads/<?= htmlspecialchars($row['gambar']); ?>" 
                   class="card-img-top w-100 h-100 object-fit-cover" 
                   alt="<?= htmlspecialchars($row['nama']); ?>">
            </div>
            <div class="card-body">
              <h6 class="fw-bold"><?= htmlspecialchars($row['nama']); ?></h6>
              <p class="card-text text-muted mb-0">
                <?= substr(strip_tags($row['deskripsi']), 0, 100); ?>...
              </p>
            </div>
          </a>
        </div>
        <?php endwhile;
            mysqli_stmt_close($stmt);
        } else {
            error_log("Error preparing statement for wisata: " . mysqli_error($conn));
        }
        ?>
      </div>

      <!-- Scrollbar (buat geser manual aja, tanpa tombol) -->
      <div class="swiper-scrollbar"></div>
    </div>
</section>

<section id="umkm" class="py-5 bg-light">
  <div class="container">
    <?php printSectionHeader('bi bi-shop', 'Produk UMKM', 'umkm.php', 'Lihat Selengkapnya'); ?>

    <!-- Swiper Wrapper -->
    <div class="swiper umkm-swiper">
      <div class="swiper-wrapper">
        <?php
        $stmt = mysqli_prepare($conn, "SELECT * FROM umkm ORDER BY id DESC LIMIT 6");
        if ($stmt) {
            mysqli_stmt_execute($stmt);
            $umkm = mysqli_stmt_get_result($stmt);
            while($row = mysqli_fetch_assoc($umkm)) :
        ?>
        <div class="swiper-slide">
          <a href="detail_umkm.php?id=<?= htmlspecialchars($row['id']); ?>" 
             class="card shadow-sm h-100 text-decoration-none text-dark border-0 rounded-4 overflow-hidden">
            <div class="card-img-wrapper" style="overflow: hidden; height: 200px;">
              <img src="asset/uploads/<?= htmlspecialchars($row['gambar']); ?>" 
                   class="card-img-top w-100 h-100 object-fit-cover" 
                   alt="<?= htmlspecialchars($row['nama_produk']); ?>">
            </div>
            <div class="card-body d-flex flex-column">
              <h6 class="fw-bold"><?= htmlspecialchars($row['nama_produk']); ?></h6>
              <p class="card-text mb-auto text-muted">
                <?= substr(strip_tags($row['deskripsi']), 0, 100); ?>...
              </p>
              <p class="text-success fw-bold mt-2">
                Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
              </p>
            </div>
          </a>
        </div>
        <?php endwhile;
            mysqli_stmt_close($stmt);
        } else {
            error_log("Error preparing statement for umkm: " . mysqli_error($conn));
        }
        ?>
      </div>

      <!-- Scrollbar (geser manual, tanpa tombol panah) -->
      <div class="swiper-scrollbar"></div>
    </div>
  </div>
</section>

<section id="galeri" class="py-5 bg-white">
  <div class="container">
    <?php printSectionHeader('bi bi-image', 'Galeri Desa', 'galeri.php', 'Lihat Selengkapnya'); ?>

    <div class="row g-3">
      <?php
      $stmt = mysqli_prepare($conn, "SELECT * FROM galeri ORDER BY id DESC LIMIT 6");
      if ($stmt) {
          mysqli_stmt_execute($stmt);
          $galeri = mysqli_stmt_get_result($stmt);
          while($row = mysqli_fetch_assoc($galeri)) :
      ?>
      <div class="col-4" data-aos="zoom-in">
        <a href="detail_galeri.php?id=<?= htmlspecialchars($row['id']); ?>" 
           class="card shadow-sm h-100 text-decoration-none text-dark border-0 rounded-4 overflow-hidden card-hover">

          <?php 
            if($row['tipe'] == 'foto'){
                $src = !empty($row['file']) ? "asset/uploads/".htmlspecialchars($row['file']) : "asset/no-image.png";
                echo "<div class='card-img-wrapper' style='height: 180px; overflow: hidden;'>";
                echo "<img src='{$src}' class='card-img-top w-100 h-100' style='object-fit: cover;' alt='".htmlspecialchars($row['judul'])."'>";
                echo "</div>";
            } else {
                if(!empty($row['link'])){
                    echo "<div class='ratio ratio-16x9'>
                              <iframe src='".htmlspecialchars($row['link'])."' 
                                      title='".htmlspecialchars($row['judul'])."' 
                                      allowfullscreen></iframe>
                          </div>";
                } else {
                    echo "<video class='card-img-top w-100' style='height:180px; object-fit:cover;' controls>
                              <source src='asset/uploads/".htmlspecialchars($row['file'])."' type='video/mp4'>
                              Your browser does not support the video tag.
                          </video>";
                }
            }
          ?>

          <div class="card-body text-center">
            <h6 class="fw-bold mb-0 text-truncate"><?= htmlspecialchars($row['judul']); ?></h6>
          </div>
        </a>
      </div>
      <?php endwhile;
          mysqli_stmt_close($stmt);
      } else {
          error_log("Error preparing statement for galeri: " . mysqli_error($conn));
      }
      ?>
    </div>
  </div>
</section>


<?php require_once 'includes/footer.php'; ?>
<!-- Tambahkan kode JavaScript berikut untuk mengaktifkan auto-slide -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var swiper = new Swiper('.mySwiper', {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            // Konfigurasi Autoplay
            autoplay: {
                delay: 2500, // Geser setiap 2.5 detik
                disableOnInteraction: false, // Lanjutkan auto-slide setelah interaksi pengguna
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                640: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
                1024: {
                    slidesPerView: 4,
                    spaceBetween: 40,
                },
            },
        });
    });
      const beritaSwiper = new Swiper('.berita-swiper', {
    slidesPerView: 1.2,
    spaceBetween: 15,
    loop: false,
    navigation: {
      nextEl: '.berita-next',
      prevEl: '.berita-prev',
    },
    breakpoints: {
      768: { slidesPerView: 2.2 },
      992: { slidesPerView: 3 },
    }
  });
   const wisataSwiper = new Swiper('.wisata-swiper', {
    slidesPerView: 1.2,
    spaceBetween: 15,
    scrollbar: {
      el: '.swiper-scrollbar',
      draggable: true,
    },
    breakpoints: {
      768: { slidesPerView: 2.2 },
      992: { slidesPerView: 3 },
    }
  });
   const umkmSwiper = new Swiper('.umkm-swiper', {
    slidesPerView: 1.2,
    spaceBetween: 15,
    scrollbar: {
      el: '.umkm-swiper .swiper-scrollbar',
      draggable: true,
    },
    breakpoints: {
      768: { slidesPerView: 2.2 },
      992: { slidesPerView: 3 },
    }
  });
</script>
</body>
</html>
