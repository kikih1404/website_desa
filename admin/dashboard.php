<?php 
require_once "includes/session_check.php";
require_once "../config.php";
require_once "includes/header.php";
require_once "includes/navbar.php";

// Fungsi untuk mendapatkan total data dari sebuah tabel menggunakan prepared statement
function getTotalData($conn, $tableName) {
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) as total FROM `" . $tableName . "`");
    if (!$stmt) {
        return 0; // Mengatasi error jika tabel tidak ada
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}

// Ambil jumlah data untuk setiap tabel menggunakan fungsi di atas
$jumlah_berita = getTotalData($conn, "berita");
$jumlah_galeri = getTotalData($conn, "galeri");
$jumlah_penduduk = getTotalData($conn, "penduduk");
$jumlah_wisata = getTotalData($conn, "wisata");
$jumlah_umkm = getTotalData($conn, "umkm");
$jumlah_potensi = getTotalData($conn, "potensi_desa");
?>

<div class="content-area">
    <div class="welcome-section text-center text-md-start">
        <h2>👋 Selamat Datang, Admin</h2>
        <p>Ini adalah dashboard admin website Desa Situihang.</p>
    </div>

    <div class="dashboard-content">
        <!-- Info Cards -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card berita">
                    <h5>Total Berita</h5>
                    <h2><?= htmlspecialchars($jumlah_berita); ?></h2>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card galeri">
                    <h5>Total Galeri</h5>
                    <h2><?= htmlspecialchars($jumlah_galeri); ?></h2>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card penduduk">
                    <h5>Total Penduduk</h5>
                    <h2><?= htmlspecialchars($jumlah_penduduk); ?></h2>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card wisata">
                    <h5>Total Wisata</h5>
                    <h2><?= htmlspecialchars($jumlah_wisata); ?></h2>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card umkm">
                    <h5>Total UMKM</h5>
                    <h2><?= htmlspecialchars($jumlah_umkm); ?></h2>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card potensi">
                    <h5>Total Potensi</h5>
                    <h2><?= htmlspecialchars($jumlah_potensi); ?></h2>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row g-3">
            <div class="col-md-6">
                <div class="card p-3 h-100">
                    <h5 class="text-center">Grafik Data (Bar)</h5>
                    <div class="chart-container">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card p-3 h-100">
                    <h5 class="text-center">Perbandingan Data (Donut)</h5>
                    <div class="chart-container">
                        <canvas id="donutChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const jumlahBerita   = <?= json_encode($jumlah_berita); ?>;
    const jumlahGaleri   = <?= json_encode($jumlah_galeri); ?>;
    const jumlahPenduduk = <?= json_encode($jumlah_penduduk); ?>;
    const jumlahWisata   = <?= json_encode($jumlah_wisata); ?>;
    const jumlahUmkm     = <?= json_encode($jumlah_umkm); ?>;
    const jumlahPotensi  = <?= json_encode($jumlah_potensi); ?>;

    const chartData = {
        labels: ['Berita', 'Galeri', 'Penduduk', 'Wisata', 'UMKM', 'Potensi'],
        datasets: [{
            label: 'Jumlah Data',
            data: [jumlahBerita, jumlahGaleri, jumlahPenduduk, jumlahWisata, jumlahUmkm, jumlahPotensi],
            backgroundColor: ['#2e7d32', '#00796b', '#f57c00', '#1976d2', '#6a1b9a', '#c62828']
        }]
    };

    const chartOptions = { 
        responsive: true, 
        maintainAspectRatio: false,
        plugins: { 
            legend: { 
                position: 'bottom' 
            }
        }
    };

    // Bar Chart
    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: chartData,
        options: chartOptions
    });

    // Donut Chart
    new Chart(document.getElementById('donutChart'), {
        type: 'doughnut',
        data: chartData,
        options: chartOptions
    });
</script>
</body>
</html>
