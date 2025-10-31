<?php
session_start();
include "../../config.php";

// Cek login
if(!isset($_SESSION['admin_id'])) {
	header("Location: ../index.php");
	exit;
}

$error = '';
if(isset($_POST['simpan'])) {
	// Ambil dan bersihkan data dari form
	$judul = trim($_POST['judul']);
	$isi = trim($_POST['isi']);
	$kategori = trim($_POST['kategori']);
	$tanggal = $_POST['tanggal'];
	$penulis = trim($_POST['penulis']);

	$gambar = null;
	// Tangani unggahan gambar
	if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
		$allowed = ['jpg','jpeg','png','gif'];
		$filename = $_FILES['gambar']['name'];
		$filetmp = $_FILES['gambar']['tmp_name'];
		$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

		if(in_array($ext, $allowed)) {
			$newname = uniqid() . '.' . $ext;
			$upload_path = "../../asset/uploads/" . $newname;
			if(move_uploaded_file($filetmp, $upload_path)) {
				$gambar = $newname;
			} else {
				$error = "Gagal mengunggah gambar.";
			}
		} else {
			$error = "Format gambar tidak didukung! Hanya .jpg, .jpeg, .png, .gif yang diizinkan.";
		}
	}

	if(empty($judul) || empty($isi) || empty($tanggal)) {
		$error = "Judul, isi, dan tanggal tidak boleh kosong.";
	}

	if(!$error) {
		// Gunakan prepared statement untuk keamanan
		$sql = "INSERT INTO berita (judul, isi, gambar, kategori, tanggal, penulis) VALUES (?, ?, ?, ?, ?, ?)";
		$stmt = mysqli_prepare($conn, $sql);
		
		if ($stmt) {
			mysqli_stmt_bind_param($stmt, "ssssss", $judul, $isi, $gambar, $kategori, $tanggal, $penulis);
			if(mysqli_stmt_execute($stmt)) {
				header("Location: list.php");
				exit;
			} else {
				$error = "Gagal menyimpan ke database: " . mysqli_stmt_error($stmt);
			}
			mysqli_stmt_close($stmt);
		} else {
			$error = "Gagal menyiapkan statement: " . mysqli_error($conn);
		}
	}
}

include "../../includes/header.php";
?>

<div class="container mt-4">
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h3><i class="bi bi-plus-circle text-success"></i> Tambah Berita</h3>
		<a href="list.php" class="btn btn-secondary">
			<i class="bi bi-arrow-left"></i> Kembali
		</a>
	</div>

	<?php if($error): ?>
		<div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div>
	<?php endif; ?>

	<div class="card shadow-sm border-0 rounded-3">
		<div class="card-body">
			<form method="post" enctype="multipart/form-data">
				<div class="mb-3">
					<label for="judul" class="form-label">
						<i class="bi bi-type-bold"></i> Judul
					</label>
					<input type="text" name="judul" id="judul" class="form-control" required>
				</div>

				<div class="mb-3">
					<label for="isi" class="form-label">
						<i class="bi bi-card-text"></i> Isi
					</label>
					<textarea name="isi" id="isi" class="form-control" rows="6" required></textarea>
				</div>

				<div class="mb-3">
					<label for="kategori" class="form-label">
						<i class="bi bi-tags"></i> Kategori
					</label>
					<input type="text" name="kategori" id="kategori" class="form-control">
				</div>

				<div class="mb-3">
					<label for="tanggal" class="form-label">
						<i class="bi bi-calendar-date"></i> Tanggal
					</label>
					<input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
				</div>

				<div class="mb-3">
					<label for="penulis" class="form-label">
						<i class="bi bi-person-circle"></i> Penulis
					</label>
					<input type="text" name="penulis" id="penulis" class="form-control">
				</div>

				<div class="mb-3">
					<label for="gambar" class="form-label">
						<i class="bi bi-image"></i> Gambar (jpg, png, gif)
					</label>
					<input type="file" name="gambar" id="gambar" class="form-control" accept=".jpg,.jpeg,.png,.gif">
				</div>

				<div class="d-grid">
					<button type="submit" name="simpan" class="btn btn-success btn-lg">
						<i class="bi bi-save"></i> Simpan Berita
					</button>
				</div>
			</form>
		</div>
	</div>
</div>

