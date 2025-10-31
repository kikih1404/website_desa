<?php
session_start();
include "../../config.php";

// Cek sesi login admin
if (!isset($_SESSION['admin_id'])) {
	header("Location: ../index.php");
	exit;
}

// Pastikan parameter 'id' ada dan valid
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
	header("Location: index.php.php");
	exit;
}

// Gunakan prepared statement untuk mengambil data
$sql_select = "SELECT file, tipe FROM galeri WHERE id = ?";
$stmt_select = mysqli_prepare($conn, $sql_select);

if ($stmt_select) {
	mysqli_stmt_bind_param($stmt_select, "i", $id);
	mysqli_stmt_execute($stmt_select);
	$result = mysqli_stmt_get_result($stmt_select);
	$data = mysqli_fetch_assoc($result);
	mysqli_stmt_close($stmt_select);
	
	if ($data) {
		// Hapus file fisik jika tipe adalah 'foto'
		if ($data['tipe'] == 'foto' && !empty($data['file'])) {
			$filepath = "../../asset/uploads/" . $data['file'];
			if (file_exists($filepath)) {
				unlink($filepath);
			}
		}

		// Gunakan prepared statement untuk menghapus data dari database
		$sql_delete = "DELETE FROM galeri WHERE id = ?";
		$stmt_delete = mysqli_prepare($conn, $sql_delete);
		
		if ($stmt_delete) {
			mysqli_stmt_bind_param($stmt_delete, "i", $id);
			mysqli_stmt_execute($stmt_delete);
			mysqli_stmt_close($stmt_delete);
		}
	}
}

// Arahkan kembali ke halaman daftar galeri setelah selesai
header("Location: index.php.php");
exit;
