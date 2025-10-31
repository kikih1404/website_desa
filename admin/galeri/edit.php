<?php
session_start();
include "../../config.php";

if (!isset($_SESSION['admin_id'])) {
	header("Location: ../index.php");
	exit;
}

$id = intval($_GET['id'] ?? 0);
$error = '';

// Menggunakan prepared statement untuk mengambil data
$sql_select = "SELECT * FROM galeri WHERE id = ?";
$stmt_select = mysqli_prepare($conn, $sql_select);
if ($stmt_select) {
	mysqli_stmt_bind_param($stmt_select, "i", $id);
	mysqli_stmt_execute($stmt_select);
	$result_select = mysqli_stmt_get_result($stmt_select);
	$galeri = mysqli_fetch_assoc($result_select);
	mysqli_stmt_close($stmt_select);

	if (!$galeri) {
		header("Location: list.php");
		exit;
	}
} else {
	header("Location: list.php");
	exit;
}

if(isset($_POST['update'])) {
	$judul = trim($_POST['judul']);
	$tanggal = $_POST['tanggal'];
	$tipe = $_POST['tipe'];
	$file = $galeri['file']; // Default: gunakan file lama

	if ($tipe == 'foto') {
		// Tangani unggahan foto baru
		if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
			$allowed = ['jpg', 'jpeg', 'png', 'gif'];
			$filename = $_FILES['file']['name'];
			$filetmp = $_FILES['file']['tmp_name'];
			$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

			if (in_array($ext, $allowed)) {
				$newname = uniqid() . '.' . $ext;
				$upload_path = "../../asset/uploads/" . $newname;
				if (move_uploaded_file($filetmp, $upload_path)) {
					// Hapus foto lama jika ada dan bukan video
					if ($galeri['tipe'] == 'foto' && $galeri['file'] && file_exists("../../asset/uploads/" . $galeri['file'])) {
						unlink("../../asset/uploads/" . $galeri['file']);
					}
					$file = $newname;
				} else {
					$error = "Gagal mengunggah foto.";
				}
			} else {
				$error = "Format foto tidak didukung!";
			}
		}
	} elseif ($tipe == 'video') {
		// Tangani link video baru
		$newLink = trim($_POST['video_link']);
		if (empty($newLink)) {
			$error = "Link video tidak boleh kosong.";
		} else {
			$file = $newLink;
			// Hapus foto lama jika tipe berubah dari foto ke video
			if ($galeri['tipe'] == 'foto' && $galeri['file'] && file_exists("../../asset/uploads/" . $galeri['file'])) {
				unlink("../../asset/uploads/" . $galeri['file']);
			}
		}
	}

	if (empty($judul) || empty($tanggal)) {
		$error = "Judul dan tanggal tidak boleh kosong.";
	}

	if (!$error) {
		// Menggunakan prepared statement untuk query UPDATE
		$sql_update = "UPDATE galeri SET judul=?, tanggal=?, tipe=?, file=? WHERE id=?";
		$stmt_update = mysqli_prepare($conn, $sql_update);
		
		if ($stmt_update) {
			mysqli_stmt_bind_param($stmt_update, "ssssi", $judul, $tanggal, $tipe, $file, $id);
			if (mysqli_stmt_execute($stmt_update)) {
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
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h3><i class="bi bi-pencil-square text-warning"></i> Edit Galeri</h3>
		<a href="list.php" class="btn btn-secondary">
			<i class="bi bi-arrow-left"></i> Kembali
		</a>
	</div>

	<?php if ($error): ?>
		<div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div>
	<?php endif; ?>

	<div class="card shadow-sm border-0 rounded-3">
		<div class="card-body">
			<form method="post" enctype="multipart/form-data">
				<div class="mb-3">
					<label for="judul" class="form-label">Judul</label>
					<input type="text" name="judul" id="judul" class="form-control" value="<?= htmlspecialchars($galeri['judul']) ?>" required>
				</div>
				<div class="mb-3">
					<label for="tanggal" class="form-label">Tanggal</label>
					<input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= $galeri['tanggal'] ?>" required>
				</div>
				<div class="mb-3">
					<label class="form-label">Tipe Galeri</label>
					<div>
						<div class="form-check form-check-inline">
							<input class="form-check-input" type="radio" name="tipe" id="tipeFoto" value="foto" <?= $galeri['tipe'] == 'foto' ? 'checked' : '' ?>>
							<label class="form-check-label" for="tipeFoto">Foto</label>
						</div>
						<div class="form-check form-check-inline">
							<input class="form-check-input" type="radio" name="tipe" id="tipeVideo" value="video" <?= $galeri['tipe'] == 'video' ? 'checked' : '' ?>>
							<label class="form-check-label" for="tipeVideo">Video</label>
						</div>
					</div>
				</div>
				<div class="mb-3" id="form-foto">
					<label for="fileFoto" class="form-label">Ganti Foto</label>
					<input type="file" name="file" id="fileFoto" class="form-control" accept=".jpg,.jpeg,.png,.gif">
					<?php if ($galeri['tipe'] == 'foto' && $galeri['file'] && file_exists("../../asset/uploads/" . $galeri['file'])): ?>
						<small class="text-muted d-block mt-2">Gambar saat ini:</small>
						<img src="../../asset/uploads/<?= htmlspecialchars($galeri['file']) ?>" class="img-thumbnail" style="max-width: 150px;">
					<?php endif; ?>
				</div>
				<div class="mb-3" id="form-video">
					<label for="videoLink" class="form-label">Link Video</label>
					<input type="url" name="video_link" id="videoLink" class="form-control" value="<?= $galeri['tipe'] == 'video' ? htmlspecialchars($galeri['file']) : '' ?>">
					<small class="text-muted">Masukkan link video YouTube atau lainnya.</small>
				</div>
				<div class="d-grid mt-4">
					<button type="submit" name="update" class="btn btn-success btn-lg">
						<i class="bi bi-check-circle"></i> Update Galeri
					</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
	const tipeFoto = document.getElementById('tipeFoto');
	const tipeVideo = document.getElementById('tipeVideo');
	const formFoto = document.getElementById('form-foto');
	const formVideo = document.getElementById('form-video');
	const fileFotoInput = document.getElementById('fileFoto');
	const videoLinkInput = document.getElementById('videoLink');

	function toggleForm() {
		if (tipeFoto.checked) {
			formFoto.classList.remove('d-none');
			formVideo.classList.add('d-none');
			videoLinkInput.removeAttribute('required');
		} else {
			formFoto.classList.add('d-none');
			formVideo.classList.remove('d-none');
			videoLinkInput.setAttribute('required', 'required');
		}
	}

	tipeFoto.addEventListener('change', toggleForm);
	tipeVideo.addEventListener('change', toggleForm);
	toggleForm();
});
</script>

