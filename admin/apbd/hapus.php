<?php
include '../../config.php';
include 'functions.php';

$tipe = $_GET['tipe'] ?? '';
$id   = $_GET['id'] ?? 0;

if ($tipe == 'pendapatan') {
    $q = mysqli_query($conn,"SELECT * FROM apbd_pendapatan WHERE id=$id");
    $data = mysqli_fetch_assoc($q);
    mysqli_query($conn,"DELETE FROM apbd_pendapatan WHERE id=$id");
} elseif ($tipe == 'belanja') {
    $q = mysqli_query($conn,"SELECT * FROM apbd_belanja WHERE id=$id");
    $data = mysqli_fetch_assoc($q);
    mysqli_query($conn,"DELETE FROM apbd_belanja WHERE id=$id");
}

if (!empty($data)) {
    updateSummary($conn,$data['tahun']);
    header("Location: index.php?tahun=".$data['tahun']);
    exit;
} else {
    echo "Data tidak ditemukan.";
}
