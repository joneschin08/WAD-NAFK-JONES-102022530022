<?php

require_once "koneksi.php";

$nama_paket = trim($_POST["nama_paket"]);
$durasi_sewa = trim($_POST["durasi_sewa"]);
$ketentuan = trim($_POST["ketentuan"]);

$sql = "INSERT INTO paket_rental 
        (nama_paket, durasi_sewa, ketentuan)
        VALUES (?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $nama_paket,
    $durasi_sewa,
    $ketentuan
);

mysqli_stmt_execute($stmt);

header("Location: rentalmobil.php");
exit;
?>