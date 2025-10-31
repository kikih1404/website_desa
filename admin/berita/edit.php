<?php
session_start();
include "../../config.php";

if (!isset($_SESSION['admin_id'])) {
	header("Location: ../index.php");
	exit;
}

$id = intval($_GET['id'] ?? 0);
$error = '';

// Menggunakan prepared statement untuk query SELECT
$sql_select = "SELECT * FROM berita WHERE id = ?";
$stmt_select = mysqli_prepare($conn, $sql_select);

if ($stmt_select) {
	mysqli_stmt_bind_param($stmt_select, "i", $id);
	mysqli_stmt_execute($stmt_select);
	$result_select = mysqli_stmt_get_result($stmt_select);
	$berita = mysqli_fetch_assoc($result_select);
	mysqli_stmt_close($stmt_select);

	if (!$berita) {
		header("Location: list.php");
		exit;
	}
} else {
	// Jika gagal menyiapkan statement, arahkan kembali ke list
	header("Location: list.php");
	exit;
}

if(isset($_POST['update'])) {
	// Ambil dan bersihkan data dari form
	$judul = trim($_POST['judul']);
	$isi = trim($_POST['isi']);
	$kategori = trim($_POST['kategori']);
	$tanggal = $_POST['tanggal'];
	$penulis = trim($_POST['penulis']);

	$gambar = $berita['gambar'];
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
				// Hapus file lama jika ada
				if($gambar && file_exists("../../asset/uploads/".$gambar)) {
					unlink("../../asset/uploads/".$gambar);
				}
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
		// Menggunakan prepared statement untuk query UPDATE
		$sql_update = "UPDATE berita SET judul=?, isi=?, gambar=?, kategori=?, tanggal=?, penulis=? WHERE id=?";
		$stmt_update = mysqli_prepare($conn, $sql_update);
		
		if ($stmt_update) {
			mysqli_stmt_bind_param($stmt_update, "ssssssi", $judul, $isi, $gambar, $kategori, $tanggal, $penulis, $id);
			if(mysqli_stmt_execute($stmt_update)) {
				header("Location: list.php");
				exit;
			} else {
				$error = "Gagal update: " . mysqli_stmt_error($stmt_update);
			}
			mysqli_stmt_close($stmt_update);
		} else {
			$error = "Gagal menyiapkan statement: " . mysqli_error($conn);
		}
	}
}

include "../../includes/header.php";
?>

<div class="container mt-4">
	<div class="card shadow-lg border-0">
		<div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
			<h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Berita</h5>
			<a href="list.php" class="btn btn-sm btn-light">
				<i class="bi bi-arrow-left-circle me-1"></i> Kembali
			</a>
		</div>
		<div class="card-body">
			<?php if($error): ?>
				<div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?></div>
			<?php endif; ?>

			<form method="post" enctype="multipart/form-data">
				<div class="mb-3">
					<label for="judul" class="form-label">Judul</label>
					<input type="text" name="judul" id="judul" class="form-control" required 
						value="<?= htmlspecialchars($berita['judul']) ?>">
				</div>
				<div class="mb-3">
					<label for="isi" class="form-label">Isi</label>
					<textarea name="isi" id="isi" class="form-control" rows="6" required><?= htmlspecialchars($berita['isi']) ?></textarea>
				</div>
				<div class="mb-3">
					<label for="kategori" class="form-label">Kategori</label>
					<input type="text" name="kategori" id="kategori" class="form-control" 
						value="<?= htmlspecialchars($berita['kategori']) ?>">
				</div>
				<div class="mb-3">
					<label for="tanggal" class="form-label">Tanggal</label>
					<input type="date" name="tanggal" id="tanggal" class="form-control" 
						value="<?= $berita['tanggal'] ?>" required>
				</div>
				<div class="mb-3">
					<label for="penulis" class="form-label">Penulis</label>
					<input type="text" name="penulis" id="penulis" class="form-control" 
						value="<?= htmlspecialchars($berita['penulis']) ?>">
				</div>
				<div class="mb-3">
					<label class="form-label">Gambar Saat Ini</label><br>
					<?php if($berita['gambar'] && file_exists("../../asset/uploads/".$berita['gambar'])): ?>
						<img src="../../asset/uploads/<?= $berita['gambar'] ?>" alt="" 
							class="img-thumbnail mb-2" style="max-width: 150px;">
					<?php else: ?>
						<span class="text-muted"><i class="bi bi-image"></i> Tidak ada gambar</span>
					<?php endif; ?>
				</div>
				<div class="mb-3">
					<label for="gambar" class="form-label">Ganti Gambar</label>
					<input type="file" name="gambar" id="gambar" class="form-control" 
						accept=".jpg,.jpeg,.png,.gif">
					<small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
				</div>
				<button type="submit" name="update" class="btn btn-success">
					<i class="bi bi-check-circle me-1"></i> Update
				</button>
			</form>
		</div>
	</div>
</div>

