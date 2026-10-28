<?php

include "koneksi.php";

$id_paket = $_POST['id_paket'];

$sql = "DELETE FROM paket_rental WHERE id_paket = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id_paket);

if (mysqli_stmt_execute($stmt)) {
    header("Location: rentalmobil.php");
    exit;
} else {
    echo "Data gagal dihapus: " . mysqli_error($conn);
}

?>