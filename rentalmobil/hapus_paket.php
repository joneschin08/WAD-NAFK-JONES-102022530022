<?php

include "koneksi.php";

$id_paket = $_POST['id_paket'];

$data = mysqli_query(
    $conn,
    "SELECT * FROM paket_rental WHERE id_paket = '$id_paket'"
);

if (!$data) {
    die("Query gagal: " . mysqli_error($conn));
}

$d = mysqli_fetch_assoc($data);

if (!$d) {
    die("Data paket tidak ditemukan");
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Paket</title>
    <link rel="stylesheet" href="rentalmobil.css">
</head>

<body>

<main class="container">

    <div class="page-header">

        <div>
            <h1>Hapus Paket</h1>
            <p>Konfirmasi penghapusan paket rental</p>
        </div>

    </div>

    <div class="table-card">

        <p>Apakah kamu yakin ingin menghapus paket berikut?</p>

        <h3>
            <?= htmlspecialchars($d['nama_paket']); ?>
        </h3>

        <p>
            Durasi:
            <?= htmlspecialchars($d['durasi_sewa']); ?>
        </p>

        <p>
            Ketentuan:
            <?= htmlspecialchars($d['ketentuan']); ?>
        </p>

        <br>

        <form action="proses_delete.php" method="POST">

            <input type="hidden"
                   name="id_paket"
                   value="<?= $d['id_paket']; ?>">

            <button type="submit" class="btn-delete">
                Ya, Hapus
            </button>

        </form>

        <br>

        <form action="rentalmobil.php" method="POST">

            <button type="submit" class="btn-edit">
                Batal
            </button>

        </form>

    </div>

</main>

</body>
</html>