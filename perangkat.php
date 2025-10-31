<?php
// perangkat_desa.php
// Halaman untuk menampilkan daftar perangkat desa dengan fitur filter.

include 'config.php';
include 'includes/header.php';
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(135deg, #f9fafb, #eef2f7);
    }
    .card {
        border-radius: 12px;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }
    .card-img-top {
        object-fit: cover;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid #fff;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    .card-body {
        background-color: #fff;
        border-radius: 0 0 12px 12px;
    }
    .section-header {
        border-bottom: 2px solid #e9ecef;
        padding-bottom: 1rem;
    }
</style>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="container py-5">
    <div class="section-header d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-people-fill me-2"></i> Perangkat Desa</h2>
        <a href="index.php" class="btn btn-outline-secondary">← Kembali</a>
    </div>

    <?php
    // === LOGIKA FILTER DENGAN PREPARED STATEMENTS ===
    $jabatan_filter = isset($_GET['jabatan']) ? $_GET['jabatan'] : '';

    // Query untuk mengambil daftar jabatan unik
    $jabatan_sql = "SELECT DISTINCT jabatan FROM perangkat_desa ORDER BY jabatan ASC";
    $jabatan_stmt = mysqli_prepare($conn, $jabatan_sql);
    mysqli_stmt_execute($jabatan_stmt);
    $jabatan_result = mysqli_stmt_get_result($jabatan_stmt);

    // Query utama untuk mengambil data perangkat desa
    $sql = "SELECT * FROM perangkat_desa";
    $params = [];
    $types = '';

    if (!empty($jabatan_filter)) {
        $sql .= " WHERE jabatan = ?";
        $params[] = $jabatan_filter;
        $types = 's';
    }

    $sql .= " ORDER BY id ASC";
    
    $stmt = mysqli_prepare($conn, $sql);
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    ?>

    <!-- Filter Jabatan -->
    <form method="GET" class="mb-4 d-flex justify-content-end">
        <select name="jabatan" class="form-select w-auto me-2">
            <option value="">-- Semua Jabatan --</option>
            <?php
            while ($j = mysqli_fetch_assoc($jabatan_result)) {
                $selected = ($jabatan_filter == $j['jabatan']) ? 'selected' : '';
                echo '<option value="' . htmlspecialchars($j['jabatan']) . '" ' . $selected . '>' . htmlspecialchars($j['jabatan']) . '</option>';
            }
            ?>
        </select>
        <button type="submit" class="btn btn-success">Filter</button>
    </form>

    <!-- Grid Perangkat Desa -->
    <div class="row g-4">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $foto = !empty($row['foto']) ? "asset/uploads/" . htmlspecialchars($row['foto']) : "asset/images/default.png";
                echo '
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card text-center shadow-sm h-100">
                        <img src="' . $foto . '" class="card-img-top mx-auto mt-3"
                             style="width:120px;height:120px;object-fit:cover;border-radius:50%;">
                        <div class="card-body">
                            <h6 class="fw-bold">' . htmlspecialchars($row['jabatan']) . '</h6>
                            <p class="text-muted mb-1">' . htmlspecialchars($row['nama']) . '</p>
                        </div>
                    </div>
                </div>';
            }
        } else {
            echo "<p class='text-muted'>Belum ada data perangkat desa.</p>";
        }
        ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
