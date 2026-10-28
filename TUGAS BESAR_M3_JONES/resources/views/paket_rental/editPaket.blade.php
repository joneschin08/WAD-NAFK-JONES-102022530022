<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Paket Rental</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<div class="form-container">

    <div class="form-header">
        <h1>Edit Paket Rental</h1>
        <p>Ubah data paket rental</p>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('paket-rental.update', $paket->id_paket) }}"
        method="POST"
    >

        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nama_paket">Nama Paket</label>

            <input
                type="text"
                id="nama_paket"
                name="nama_paket"
                value="{{ old('nama_paket', $paket->nama_paket) }}"
                placeholder="Contoh: Paket Harian"
            >

            @error('nama_paket')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="durasi_sewa">Durasi Sewa</label>

            <input
                type="number"
                id="durasi_sewa"
                name="durasi_sewa"
                value="{{ old('durasi_sewa', $paket->durasi_sewa) }}"
                placeholder="Contoh: 3"
                min="1"
            >

            @error('durasi_sewa')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="ketentuan">Ketentuan</label>

            <textarea
                id="ketentuan"
                name="ketentuan"
                rows="5"
                placeholder="Masukkan ketentuan paket..."
            >{{ old('ketentuan', $paket->ketentuan) }}</textarea>

            @error('ketentuan')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">

            <a
                href="{{ route('paket-rental.index') }}"
                class="form-btn btn-cancel"
            >
                Batal
            </a>

            <button
                type="submit"
                class="form-btn btn-save"
            >
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

</body>
</html>

<div class="form-group">
    <label for="durasi_sewa">Durasi Sewa</label>

    <input
        type="number"
        id="durasi_sewa"
        name="durasi_sewa"
        value="{{ old('durasi_sewa', $paket->durasi_sewa) }}"
        min="1"
        required
    >
</div>