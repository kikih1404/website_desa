<?php 
include "config.php"; 

// Menggunakan prepared statement untuk menghindari SQL injection
// Ambil tahun dari parameter GET, default ke tahun saat ini jika tidak ada
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : date("Y");

// --- Ambil daftar tahun unik ---
// Gabungkan data tahun dari tabel pendapatan dan belanja, lalu urutkan secara menaik
$q_tahun = mysqli_query($conn, "
	SELECT tahun FROM apbd_pendapatan
	UNION
	SELECT tahun FROM apbd_belanja
	ORDER BY tahun ASC
");
$daftar_tahun = [];
while ($row = mysqli_fetch_assoc($q_tahun)) {
	$daftar_tahun[] = $row['tahun'];
}

// --- Hitung ringkasan untuk tahun terpilih menggunakan prepared statements ---
$q_sum_pendapatan_stmt = mysqli_prepare($conn, "SELECT IFNULL(SUM(jumlah),0) AS total FROM apbd_pendapatan WHERE tahun=?");
mysqli_stmt_bind_param($q_sum_pendapatan_stmt, "i", $tahun);
mysqli_stmt_execute($q_sum_pendapatan_stmt);
$q_sum_pendapatan_result = mysqli_stmt_get_result($q_sum_pendapatan_stmt);
$pendapatan = mysqli_fetch_assoc($q_sum_pendapatan_result)['total'];

$q_sum_belanja_stmt = mysqli_prepare($conn, "SELECT IFNULL(SUM(jumlah),0) AS total FROM apbd_belanja WHERE tahun=?");
mysqli_stmt_bind_param($q_sum_belanja_stmt, "i", $tahun);
mysqli_stmt_execute($q_sum_belanja_stmt);
$q_sum_belanja_result = mysqli_stmt_get_result($q_sum_belanja_stmt);
$belanja = mysqli_fetch_assoc($q_sum_belanja_result)['total'];

$surplus = $pendapatan - $belanja;

// --- Data untuk grafik antar tahun ---
$q_chart = mysqli_query($conn, "
	SELECT tahun,
		   IFNULL((SELECT SUM(jumlah) FROM apbd_pendapatan p WHERE p.tahun = t.tahun),0) AS pendapatan,
		   IFNULL((SELECT SUM(jumlah) FROM apbd_belanja b WHERE b.tahun = t.tahun),0) AS belanja
	FROM (
		 SELECT tahun FROM apbd_pendapatan
		 UNION
		 SELECT tahun FROM apbd_belanja
	) t
	ORDER BY tahun ASC
");

$chart_years = $chart_pendapatan = $chart_belanja = $chart_surplus = [];
while ($row = mysqli_fetch_assoc($q_chart)) {
	$chart_years[] = $row['tahun'];
	$chart_pendapatan[] = (int)$row['pendapatan'];
	$chart_belanja[] = (int)$row['belanja'];
	$chart_surplus[] = (int)$row['pendapatan'] - (int)$row['belanja'];
}

// --- Ambil rincian menggunakan prepared statements ---
$q_pendapatan_stmt = mysqli_prepare($conn, "SELECT * FROM apbd_pendapatan WHERE tahun=?");
mysqli_stmt_bind_param($q_pendapatan_stmt, "i", $tahun);
mysqli_stmt_execute($q_pendapatan_stmt);
$q_pendapatan_result = mysqli_stmt_get_result($q_pendapatan_stmt);

$q_belanja_stmt = mysqli_prepare($conn, "SELECT * FROM apbd_belanja WHERE tahun=?");
mysqli_stmt_bind_param($q_belanja_stmt, "i", $tahun);
mysqli_stmt_execute($q_belanja_stmt);
$q_belanja_result = mysqli_stmt_get_result($q_belanja_stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>APBDes <?= $tahun ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
	<?php require_once 'includes/header.php'; ?>
	<style>
		.container {
			max-width: 960px;
		}
		.card {
			transition: transform 0.2s;
			border-radius: 1rem;
		}
		.card:hover {
			transform: translateY(-5px);
		}
		.alert {
			border-radius: 1rem;
		}
		table thead th {
			vertical-align: middle;
		}
	</style>
</head>
<body class="bg-light">
	<?php require_once 'includes/navbar.php'; ?>

<div class="container py-5">

	<!-- Dropdown Tahun -->
	<form method="get" class="mb-3">
		<div class="d-flex align-items-center gap-2">
			<label for="select-tahun" class="fw-bold text-success">Pilih Tahun:</label>
			<select name="tahun" id="select-tahun" class="form-select w-auto" onchange="this.form.submit()">
				<?php foreach ($daftar_tahun as $t): ?>
					<option value="<?= htmlspecialchars($t) ?>" <?= $t == $tahun ? "selected" : "" ?>><?= htmlspecialchars($t) ?></option>
				<?php endforeach; ?>
			</select>
		</div>
	</form>

	<!-- Judul -->
	<h2 class="fw-bold text-success mb-2">APB Desa Situhiang Tahun <?= htmlspecialchars($tahun) ?></h2>
	<p class="text-muted mb-4">Desa Situhiang, Kecamatan Pagelaran, Kabupaten Cianjur, Provinsi Jawa Barat</p>

	<!-- Ringkasan -->
	<div class="row g-3 mb-4">
		<div class="col-md-6 col-lg-6">
			<div class="card border-0 shadow-sm h-100">
				<div class="card-body text-center">
					<i class="bi bi-house-door text-success fs-3"></i>
					<h6 class="text-muted mt-2">Pendapatan</h6>
					<h5 class="fw-bold text-success">Rp<?= number_format($pendapatan,0,",",".") ?></h5>
				</div>
			</div>
		</div>
		<div class="col-md-6 col-lg-6">
			<div class="card border-0 shadow-sm h-100">
				<div class="card-body text-center">
					<i class="bi bi-receipt text-danger fs-3"></i>
					<h6 class="text-muted mt-2">Belanja</h6>
					<h5 class="fw-bold text-danger">Rp<?= number_format($belanja,0,",",".") ?></h5>
				</div>
			</div>
		</div>
	</div>

	<!-- Chart Pie & Bar jadi 2 kolom -->
	<div class="row g-3 mb-4">
		<div class="col-md-6">
			<div class="card border-0 shadow-sm h-100">
				<div class="card-body">
					<h6 class="fw-bold text-center mb-3">Visualisasi APBDes <?= htmlspecialchars($tahun) ?></h6>
					<canvas id="apbdChart" style="max-height:300px"></canvas>
				</div>
			</div>
		</div>
		<div class="col-md-6">
			<div class="card border-0 shadow-sm h-100">
				<div class="card-body">
					<h6 class="fw-bold text-center mb-3">Pendapatan & Belanja Antar Tahun</h6>
					<canvas id="barChart" style="max-height:300px"></canvas>
				</div>
			</div>
		</div>
	</div>

	<!-- Chart Line -->
	<div class="card border-0 shadow-sm mb-4">
		<div class="card-body">
			<h6 class="fw-bold text-center mb-3">Tren Surplus/Defisit Antar Tahun</h6>
			<canvas id="lineChart" style="max-height:300px"></canvas>
		</div>
	</div>

	<!-- Rincian Pendapatan -->
	<div class="card border-0 shadow-sm mb-4">
		<div class="card-body">
			<h5 class="fw-bold mb-3">Rincian Pendapatan Tahun <?= htmlspecialchars($tahun) ?></h5>
			<div class="table-responsive">
				<table class="table table-striped table-bordered">
					<thead class="table-success">
						<tr>
							<th>Sumber Pendapatan</th>
							<th class="text-end">Jumlah (Rp)</th>
						</tr>
					</thead>
					<tbody>
						<?php if (mysqli_num_rows($q_pendapatan_result) > 0): ?>
							<?php while ($row = mysqli_fetch_assoc($q_pendapatan_result)): ?>
							<tr>
								<td><?= htmlspecialchars($row['sumber']) ?></td>
								<td class="text-end"><?= number_format($row['jumlah'],0,",",".") ?></td>
							</tr>
							<?php endwhile; ?>
						<?php else: ?>
							<tr>
								<td colspan="2" class="text-center text-muted">Data pendapatan belum tersedia.</td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<!-- Rincian Belanja -->
	<div class="card border-0 shadow-sm mb-4">
		<div class="card-body">
			<h5 class="fw-bold mb-3">Rincian Belanja Tahun <?= htmlspecialchars($tahun) ?></h5>
			<div class="table-responsive">
				<table class="table table-striped table-bordered">
					<thead class="table-danger">
						<tr>
							<th>Bidang Belanja</th>
							<th class="text-end">Jumlah (Rp)</th>
						</tr>
					</thead>
					<tbody>
						<?php if (mysqli_num_rows($q_belanja_result) > 0): ?>
							<?php while ($row = mysqli_fetch_assoc($q_belanja_result)): ?>
							<tr>
								<td><?= htmlspecialchars($row['bidang']) ?></td>
								<td class="text-end"><?= number_format($row['jumlah'],0,",",".") ?></td>
							</tr>
							<?php endwhile; ?>
						<?php else: ?>
							<tr>
								<td colspan="2" class="text-center text-muted">Data belanja belum tersedia.</td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<!-- Surplus / Defisit -->
	<div class="text-center my-4">
		<div class="alert <?= $surplus >= 0 ? 'alert-success' : 'alert-danger' ?> d-inline-block shadow-sm">
			<strong>Surplus/Defisit</strong> 
			<h4 class="mb-0">
				<?= $surplus >= 0 ? "Rp".number_format($surplus,0,",",".") : "(Rp".number_format(abs($surplus),0,",",".").")" ?>
			</h4>
		</div>
	</div>

	<!-- Catatan -->
	<p class="text-muted small text-center">
		<em>Data ini bersumber dari Sistem Keuangan Desa Tahun <?= htmlspecialchars($tahun) ?>.<br>
		Informasi ini dipublikasikan sebagai bentuk transparansi keuangan Desa Situhiang.</em>
	</p>

</div>
<?php require_once 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
	// Pastikan elemen canvas memiliki tinggi yang memadai agar chart terlihat
	const chartOptions = {
		responsive: true, 
		maintainAspectRatio: false,
		plugins: {
			legend: {
				position: 'bottom'
			}
		}
	};

	// Pie Chart
	new Chart(document.getElementById('apbdChart'), {
		type: 'pie',
		data: {
			labels: ['Pendapatan', 'Belanja'],
			datasets: [{
				data: [<?= $pendapatan ?>, <?= $belanja ?>],
				backgroundColor: ['#198754','#dc3545']
			}]
		},
		options: chartOptions
	});

	// Bar Chart
	new Chart(document.getElementById('barChart'), {
		type: 'bar',
		data: {
			labels: <?= json_encode($chart_years) ?>,
			datasets: [
				{
					label: 'Pendapatan',
					data: <?= json_encode($chart_pendapatan) ?>,
					backgroundColor: '#198754'
				},
				{
					label: 'Belanja',
					data: <?= json_encode($chart_belanja) ?>,
					backgroundColor: '#dc3545'
				}
			]
		},
		options: chartOptions
	});

	// Line Chart
	new Chart(document.getElementById('lineChart'), {
		type: 'line',
		data: {
			labels: <?= json_encode($chart_years) ?>,
			datasets: [{
				label: 'Surplus/Defisit',
				data: <?= json_encode($chart_surplus) ?>,
				borderColor: '#0dcaf0',
				backgroundColor: 'rgba(13,202,240,0.2)',
				tension: 0.3,
				fill: true
			}]
		},
		options: chartOptions
	});
</script>

</body>
</html>
