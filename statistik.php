<?php
include "config.php";

// 1. Umur (piramida)
$q_um = mysqli_query($conn, "SELECT * FROM umur_stats ORDER BY id ASC") or die(mysqli_error($conn));
$umur_labels = $laki = $perempuan = [];
$maxUmur = ['label' => '', 'total' => 0];
while ($row = mysqli_fetch_assoc($q_um)) {
    $umur_labels[] = $row['kelompok_umur'];
    $laki[] = -$row['laki'];
    $perempuan[] = $row['perempuan'];
    $total = $row['laki'] + $row['perempuan'];
    if ($total > $maxUmur['total']) {
        $maxUmur = ['label' => $row['kelompok_umur'], 'total' => $total];
    }
}

// 2. Perkawinan
$q_pk = mysqli_query($conn, "SELECT * FROM perkawinan_stats ORDER BY id ASC") or die(mysqli_error($conn));
$perkawinan_labels = $perkawinan_data = [];
$maxPerkawinan = ['label' => '', 'jumlah' => 0];
while ($row = mysqli_fetch_assoc($q_pk)) {
    $perkawinan_labels[] = $row['status'];
    $perkawinan_data[] = $row['jumlah'];
    if ($row['jumlah'] > $maxPerkawinan['jumlah']) {
        $maxPerkawinan = ['label' => $row['status'], 'jumlah' => $row['jumlah']];
    }
}

// 3. Pekerjaan
$q_pekerjaan = mysqli_query($conn, "SELECT * FROM pekerjaan_stats ORDER BY id ASC") or die(mysqli_error($conn));
$pekerjaan_labels = $pekerjaan_data = [];
$maxPekerjaan = ['label' => '', 'jumlah' => 0];
while ($row = mysqli_fetch_assoc($q_pekerjaan)) {
    $pekerjaan_labels[] = $row['jenis_pekerjaan'];
    $pekerjaan_data[] = $row['jumlah'];
    if ($row['jumlah'] > $maxPekerjaan['jumlah']) {
        $maxPekerjaan = ['label' => $row['jenis_pekerjaan'], 'jumlah' => $row['jumlah']];
    }
}

// 4. Pendidikan
$q_pendidikan = mysqli_query($conn, "SELECT * FROM pendidikan_stats ORDER BY id ASC") or die(mysqli_error($conn));
$pendidikan_labels = $pendidikan_data = [];
$maxPendidikan = ['label' => '', 'jumlah' => 0];
while ($row = mysqli_fetch_assoc($q_pendidikan)) {
    $pendidikan_labels[] = $row['jenjang'];
    $pendidikan_data[] = $row['jumlah'];
    if ($row['jumlah'] > $maxPendidikan['jumlah']) {
        $maxPendidikan = ['label' => $row['jenjang'], 'jumlah' => $row['jumlah']];
    }
}

// 5. Dusun
$q_dusun = mysqli_query($conn, "SELECT * FROM dusun_stats ORDER BY id ASC") or die(mysqli_error($conn));
$dusun_labels = $dusun_data = [];
$maxDusun = ['label' => '', 'jumlah' => 0];
while ($row = mysqli_fetch_assoc($q_dusun)) {
    $dusun_labels[] = $row['nama_dusun'];
    $dusun_data[] = $row['jumlah'];
    if ($row['jumlah'] > $maxDusun['jumlah']) {
        $maxDusun = ['label' => $row['nama_dusun'], 'jumlah' => $row['jumlah']];
    }
}

// 6. Penduduk per tahun
$q_penduduk = mysqli_query($conn, "SELECT * FROM penduduk ORDER BY tahun ASC") or die(mysqli_error($conn));
$penduduk_tahun = $penduduk_laki = $penduduk_perempuan = $penduduk_total = $penduduk_kk = [];
$maxPenduduk = ['tahun' => '', 'total' => 0];
while ($row = mysqli_fetch_assoc($q_penduduk)) {
    $penduduk_tahun[] = $row['tahun'];
    $penduduk_laki[] = $row['laki'];
    $penduduk_perempuan[] = $row['perempuan'];
    $penduduk_total[] = $row['total'];
    $penduduk_kk[] = $row['kk'];
    if ($row['total'] > $maxPenduduk['total']) {
        $maxPenduduk = ['tahun' => $row['tahun'], 'total' => $row['total']];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Infografis Penduduk</title>
    <?php include 'includes/header.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <?php require_once 'includes/header.php'; ?>
    <style>
        body { background:#f8f9fa; }
        .container { width: 95%; max-width:1200px; margin:auto; padding:20px; }
        .chart-box { background:#fff; border-radius:12px; padding:20px; margin-bottom:40px; box-shadow:0 3px 10px rgba(0,0,0,0.08); }
        .chart-box h3 { display:flex; align-items:center; gap:10px; margin:0; font-size:1.2rem; font-weight:600; }
        .chart-box h3 i { font-size:1.4rem; }
        .chart-desc { margin-top:12px; font-size:0.9rem; color:#555; font-style:italic; }
    </style>
</head>
<body>
    <?php require_once 'includes/navbar.php'; ?>
<div class="container">
    <h1 class="mb-4">📊 Infografis Penduduk Desa</h1>

    <!-- GRAFIK PENDUDUK TAHUNAN -->
    <div class="chart-box">
        <h3><i class="bi bi-graph-up-arrow text-primary"></i> Jumlah Penduduk per Tahun</h3>
        <canvas id="pendudukChart"></canvas>
        <div class="chart-desc">
            Jumlah penduduk terbanyak terjadi pada tahun <b><?= $maxPenduduk['tahun']; ?></b> dengan total <b><?= number_format($maxPenduduk['total']); ?></b> jiwa.
        </div>
    </div>

    <!-- PIRAMIDA PENDUDUK -->
    <div class="chart-box">
        <h3><i class="bi bi-person-lines-fill text-success"></i> Berdasarkan Kelompok Umur</h3>
        <canvas id="umurChart"></canvas>
        <div class="chart-desc">
            Sebagian besar penduduk berada di kelompok umur <b><?= $maxUmur['label']; ?></b> dengan total <b><?= number_format($maxUmur['total']); ?></b> jiwa.
        </div>
    </div>

    <!-- STATUS PERKAWINAN -->
    <div class="chart-box">
        <h3><i class="bi bi-heart-pulse-fill text-danger"></i> Berdasarkan Status Perkawinan</h3>
        <canvas id="perkawinanChart"></canvas>
        <div class="chart-desc">
            Mayoritas warga berstatus <b><?= $maxPerkawinan['label']; ?></b> (<?= number_format($maxPerkawinan['jumlah']); ?> orang).
        </div>
    </div>

    <!-- PEKERJAAN -->
    <div class="chart-box">
        <h3><i class="bi bi-briefcase-fill text-info"></i> Berdasarkan Pekerjaan</h3>
        <canvas id="pekerjaanChart"></canvas>
        <div class="chart-desc">
            Mayoritas pekerjaan warga adalah <b><?= $maxPekerjaan['label']; ?></b> (<?= number_format($maxPekerjaan['jumlah']); ?> orang).
        </div>
    </div>

    <!-- PENDIDIKAN -->
    <div class="chart-box">
        <h3><i class="bi bi-mortarboard-fill text-warning"></i> Berdasarkan Pendidikan</h3>
        <canvas id="pendidikanChart"></canvas>
        <div class="chart-desc">
            Sebagian besar penduduk menempuh pendidikan <b><?= $maxPendidikan['label']; ?></b> (<?= number_format($maxPendidikan['jumlah']); ?> orang).
        </div>
    </div>

    <!-- DUSUN -->
    <div class="chart-box">
        <h3><i class="bi bi-buildings-fill text-purple"></i> Berdasarkan Dusun</h3>
        <canvas id="dusunChart"></canvas>
        <div class="chart-desc">
            Dusun dengan jumlah penduduk terbanyak adalah <b><?= $maxDusun['label']; ?></b> (<?= number_format($maxDusun['jumlah']); ?> orang).
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
<script>
// PENDUDUK TAHUNAN
new Chart(document.getElementById("pendudukChart"), {
    type: 'line',
    data: {
        labels: <?= json_encode($penduduk_tahun); ?>,
        datasets: [
            { label: 'Laki-laki', data: <?= json_encode($penduduk_laki); ?>, borderColor:'#0d6efd', backgroundColor:'rgba(13,110,253,0.2)', tension:0.3 },
            { label: 'Perempuan', data: <?= json_encode($penduduk_perempuan); ?>, borderColor:'#e83e8c', backgroundColor:'rgba(232,62,140,0.2)', tension:0.3 },
            { label: 'Total', data: <?= json_encode($penduduk_total); ?>, borderColor:'#20c997', backgroundColor:'rgba(32,201,151,0.2)', tension:0.3 },
            { label: 'Kepala Keluarga', data: <?= json_encode($penduduk_kk); ?>, borderColor:'#ffc107', backgroundColor:'rgba(255,193,7,0.2)', tension:0.3 }
        ]
    },
    options: { responsive:true, plugins:{ legend:{ position:'bottom' } } }
});

// PIRAMIDA PENDUDUK
new Chart(document.getElementById("umurChart"), {
    type: 'bar',
    data: {
        labels: <?= json_encode($umur_labels); ?>,
        datasets: [
            { label: 'Laki-laki', data: <?= json_encode($laki); ?>, backgroundColor:'#0d6efd' },
            { label: 'Perempuan', data: <?= json_encode($perempuan); ?>, backgroundColor:'#e83e8c' }
        ]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        scales: {
            x: { ticks: { callback: value => Math.abs(value) } }
        }
    }
});

// STATUS PERKAWINAN
new Chart(document.getElementById("perkawinanChart"), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($perkawinan_labels); ?>,
        datasets: [{ 
            data: <?= json_encode($perkawinan_data); ?>,
            backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545','#6f42c1']
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

// PEKERJAAN
new Chart(document.getElementById("pekerjaanChart"), {
    type: 'bar',
    data: {
        labels: <?= json_encode($pekerjaan_labels); ?>,
        datasets: [{ 
            label: 'Jumlah', 
            data: <?= json_encode($pekerjaan_data); ?>,
            backgroundColor: '#20c997'
        }]
    },
    options: { responsive: true, plugins: { legend: { display:false } } }
});

// PENDIDIKAN
new Chart(document.getElementById("pendidikanChart"), {
    type: 'bar',
    data: {
        labels: <?= json_encode($pendidikan_labels); ?>,
        datasets: [{ 
            label: 'Jumlah', 
            data: <?= json_encode($pendidikan_data); ?>,
            backgroundColor: '#fd7e14'
        }]
    },
    options: { responsive: true, plugins: { legend: { display:false } } }
});

// DUSUN
new Chart(document.getElementById("dusunChart"), {
    type: 'bar',
    data: {
        labels: <?= json_encode($dusun_labels); ?>,
        datasets: [{ 
            label: 'Jumlah', 
            data: <?= json_encode($dusun_data); ?>,
            backgroundColor: '#6f42c1'
        }]
    },
    options: { responsive: true, plugins: { legend: { display:false } } }
});
</script>
</body>
</html>
