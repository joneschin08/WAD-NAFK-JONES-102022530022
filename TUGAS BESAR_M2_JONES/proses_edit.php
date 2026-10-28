<?php

include "koneksi.php";

$nama_paket_lama = $_POST['nama_paket_lama'];
$nama_paket = $_POST['nama_paket'];
$durasi_sewa = $_POST['durasi_sewa'];
$ketentuan = $_POST['ketentuan'];

$sql = "UPDATE paket_rental
        SET nama_paket = ?,
            durasi_sewa = ?,
            ketentuan = ?
        WHERE nama_paket = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssss",
    $nama_paket,
    $durasi_sewa,
    $ketentuan,
    $nama_paket_lama
);

if (mysqli_stmt_execute($stmt)) {

    header("Location: rentalmobil.php");
    exit;

} else {

    echo "Data gagal diubah: " . mysqli_error($conn);

}

?>