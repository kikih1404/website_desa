<?php
// Fungsi untuk update ringkasan APBD otomatis
function updateSummary($conn, $tahun){
  // Total pendapatan
  $q1 = mysqli_query($conn,"SELECT SUM(jumlah) as total FROM apbd_pendapatan WHERE tahun='$tahun'");
  $pendapatan = mysqli_fetch_assoc($q1)['total'] ?? 0;

  // Total belanja
  $q2 = mysqli_query($conn,"SELECT SUM(jumlah) as total FROM apbd_belanja WHERE tahun='$tahun'");
  $belanja = mysqli_fetch_assoc($q2)['total'] ?? 0;

  // Cek apakah tahun sudah ada
  $cek = mysqli_query($conn,"SELECT id FROM apbd_summary WHERE tahun='$tahun'");
  if(mysqli_num_rows($cek)>0){
    mysqli_query($conn,"UPDATE apbd_summary SET pendapatan='$pendapatan', belanja='$belanja' WHERE tahun='$tahun'");
  } else {
    mysqli_query($conn,"INSERT INTO apbd_summary (tahun, pendapatan, belanja) VALUES ('$tahun','$pendapatan','$belanja')");
  }
}
