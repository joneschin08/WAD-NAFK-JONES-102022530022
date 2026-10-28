<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Paket</title>
    <link rel="stylesheet" href="rentalmobil.css">
</head>

<body>

<main class="container">

    <div class="page-header">
        <div>
            <h1>Tambah Paket</h1>
            <p>Tambahkan jenis paket penyewaan kendaraan</p>
        </div>
    </div>

    <div class="table-card">

        <form action="proses_tambah.php" method="POST">

            <label>Nama Paket</label>
            <br>
            <input type="text" name="nama_paket" required>

            <br><br>

            <label>Durasi Sewa</label>
            <br>
            <input type="text" name="durasi_sewa" required>

            <br><br>

            <label>Ketentuan</label>
            <br>
            <textarea name="ketentuan" required></textarea>

            <br><br>

            <button type="submit" class="btn-add">
                Simpan
            </button>

        </form>

    </div>

</main>

</body>
</html>