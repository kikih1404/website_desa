<?php 
include '../../config.php'; 
$jenis = $_GET['jenis'] ?? '';
$id    = intval($_GET['id']);

if($jenis == "potensi"){
  mysqli_query($conn,"DELETE FROM potensi_desa WHERE id=$id");
} else {
  mysqli_query($conn,"DELETE FROM wisata WHERE id=$id");
}
echo "<script>alert('Data berhasil dihapus!');window.location='index.php';</script>";
