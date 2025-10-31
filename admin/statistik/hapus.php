<?php
include "../../config.php";

$tabel = $_GET['tabel'] ?? '';
$id = $_GET['id'] ?? 0;

if ($tabel && $id) {
    mysqli_query($conn, "DELETE FROM $tabel WHERE id=$id");
}

header("Location: index.php");
exit;
