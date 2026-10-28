

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Rental</title>
    <link rel="stylesheet" href="rentalmobil.css">
</head>

<body>

    <main class="container">

        <div class="page-header">

            <div>
                <h1>Paket Rental</h1>
                <p>Kelola jenis paket penyewaan kendaraan</p>
            </div>

            <form action="tambah_paket.php" method="POST">
                <button type="submit" class="btn-add">
                    + Tambah Paket
                </button>
            </form>

        </div>

        <div class="table-card">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Paket</th>
                        <th>Durasi Sewa</th>
                        <th>Ketentuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    

<?php
include "koneksi.php";
$no = 1;
$data = mysqli_query($conn, "SELECT * FROM paket_rental ORDER BY id_paket ASC");
while($d = mysqli_fetch_array($data)){
?>

<tr>

    <td><?= $no++; ?></td>

    <td>
        <strong>
            <?= htmlspecialchars($d['nama_paket']); ?>
        </strong>
    </td>

    <td>
        <?= htmlspecialchars($d['durasi_sewa']); ?>
    </td>

    <td>
        <?= htmlspecialchars($d['ketentuan']); ?>
    </td>

    <td>
        <div class="action">

            <form action="edit_paket.php" method="POST">
            <input type="hidden" name="nama_paket" value="<?= htmlspecialchars($d['nama_paket']); ?>">

            <button type="submit" class="btn-edit">
                Edit
            </button>
        </form>

        <form action="hapus_paket.php" method="POST">
            <input type="hidden" name="id_paket" value="<?= htmlspecialchars($d['id_paket']); ?>">

            <button type="submit" class="btn-delete">
                Hapus
            </button>
        </form>

        </div>
    </td>

</tr>

<?php
}
?>

</tbody>

            </table>

        </div>

    </main>

</body>
</html>