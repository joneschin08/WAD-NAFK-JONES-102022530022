<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Rental</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<main class="container">

    <div class="page-header">

        <div>
            <h1>Paket Rental</h1>
            <p>Kelola jenis paket penyewaan kendaraan</p>
        </div>

        <a href="{{ route('paket-rental.create') }}" class="btn-add">
            + Tambah Paket
        </a>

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

                @forelse ($paket as $item)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            <strong>
                                {{ $item->nama_paket }}
                            </strong>
                        </td>

                        <td>
                            {{ $item->durasi_sewa }}
                        </td>

                        <td>
                            {{ $item->ketentuan }}
                        </td>

                        <td>

                            <div class="action">

                                <a
                                    href="{{ route('paket-rental.edit', $item->id_paket) }}"
                                    class="btn-edit"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('paket-rental.destroy', $item->id_paket) }}"
                                    method="POST"
                                    style="display: inline;"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-delete"
                                        onclick="return confirm('Yakin ingin menghapus paket ini?')"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5">
                            Belum ada data paket.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</main>

</body>
</html>