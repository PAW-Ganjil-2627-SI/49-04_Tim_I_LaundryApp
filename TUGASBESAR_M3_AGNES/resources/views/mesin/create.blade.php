<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Data Mesin - Sistem Operasional Laundry</title>

    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <!-- Header -->
    <header>
        <h1>Sistem Operasional Laundry</h1>
        <p>Mesin &amp; Peralatan</p>
    </header>

    <!-- Konten Utama -->
    <main>
        <div class="card">

            <h2>Tambah Data Mesin</h2>
            <p>Masukkan informasi mesin dan peralatan laundry.</p>

            <!-- Pesan Validasi -->
            @if ($errors->any())
                <div class="error-list">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Tambah Mesin -->
            <form action="{{ route('mesin.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nama">Nama Mesin</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Contoh: Mesin Cuci 1"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="jenis">Jenis Mesin</label>
                    <select id="jenis" name="jenis" required>
                        <option value="">-- Pilih Jenis Mesin --</option>
                        <option value="Mesin Cuci" {{ old('jenis') == 'Mesin Cuci' ? 'selected' : '' }}>
                            Mesin Cuci
                        </option>
                        <option value="Mesin Pengering" {{ old('jenis') == 'Mesin Pengering' ? 'selected' : '' }}>
                            Mesin Pengering
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="merek">Merek</label>
                    <input
                        type="text"
                        id="merek"
                        name="merek"
                        value="{{ old('merek') }}"
                        placeholder="Contoh: LG"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="kapasitas">Kapasitas (kg)</label>
                    <input
                        type="number"
                        id="kapasitas"
                        name="kapasitas"
                        value="{{ old('kapasitas') }}"
                        min="1"
                        placeholder="Contoh: 10"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Operasional" {{ old('status') == 'Operasional' ? 'selected' : '' }}>
                            Operasional
                        </option>
                        <option value="Perawatan" {{ old('status') == 'Perawatan' ? 'selected' : '' }}>
                            Perawatan
                        </option>
                        <option value="Rusak" {{ old('status') == 'Rusak' ? 'selected' : '' }}>
                            Rusak
                        </option>
                    </select>
                </div>

                <!-- Tombol -->
                <button type="submit" class="btn btn-primary">
                    Simpan Data
                </button>

                <a href="{{ route('mesin.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </form>

        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>Sistem Operasional Laundry</p>
    </footer>

</body>
</html>
