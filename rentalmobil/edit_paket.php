<?php

include "koneksi.php";

$nama_paket = $_POST['nama_paket'];

$data = mysqli_query(
    $conn,
    "SELECT * FROM paket_rental WHERE nama_paket = '$nama_paket'"
);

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

    <title>Edit Paket</title>

    <link rel="stylesheet" href="rentalmobil.css">
</head>

<body>

<main class="container">

    <div class="page-header">

        <div>
            <h1>Edit Paket</h1>
            <p>Ubah data paket penyewaan kendaraan</p>
        </div>

    </div>

    <div class="table-card">

        <form action="proses_edit.php" method="POST">

            <input
                type="hidden"
                name="nama_paket_lama"
                value="<?= htmlspecialchars($d['nama_paket']); ?>"
            >

            <label>Nama Paket</label>
            <br>

            <input
                type="text"
                name="nama_paket"
                value="<?= htmlspecialchars($d['nama_paket']); ?>"
                required
            >

            <br><br>

            <label>Durasi Sewa</label>
            <br>

            <input
                type="text"
                name="durasi_sewa"
                value="<?= htmlspecialchars($d['durasi_sewa']); ?>"
                required
            >

            <br><br>

            <label>Ketentuan</label>
            <br>

            <textarea
                name="ketentuan"
                required
            ><?= htmlspecialchars($d['ketentuan']); ?></textarea>

            <br><br>

            <button type="submit" class="btn-add">
                Simpan Perubahan
            </button>

        </form>

    </div>

</main>

</body>
</html>