<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mesin - Sistem Operasional Laundry</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <header>
        <h1>Sistem Operasional Laundry</h1>
        <p>Mesin & Peralatan</p>
    </header>

    <main>
        <div class="card">
            <h2>Edit Data Mesin</h2>
            <p>Perbarui informasi mesin dan peralatan laundry.</p>

            @if ($errors->any())
                <div class="error-list">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('mesin.update', $mesin->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama">Nama Mesin</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $mesin->nama) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="jenis">Jenis Mesin</label>
                    <select id="jenis" name="jenis" required>
                        <option value="Mesin Cuci"
                            {{ old('jenis', $mesin->jenis) == 'Mesin Cuci' ? 'selected' : '' }}>
                            Mesin Cuci
                        </option>
                        <option value="Mesin Pengering"
                            {{ old('jenis', $mesin->jenis) == 'Mesin Pengering' ? 'selected' : '' }}>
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
                        value="{{ old('merek', $mesin->merek) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="kapasitas">Kapasitas (kg)</label>
                    <input
                        type="number"
                        id="kapasitas"
                        name="kapasitas"
                        value="{{ old('kapasitas', $mesin->kapasitas) }}"
                        min="1"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="Operasional"
                            {{ old('status', $mesin->status) == 'Operasional' ? 'selected' : '' }}>
                            Operasional
                        </option>
                        <option value="Perawatan"
                            {{ old('status', $mesin->status) == 'Perawatan' ? 'selected' : '' }}>
                            Perawatan
                        </option>
                        <option value="Rusak"
                            {{ old('status', $mesin->status) == 'Rusak' ? 'selected' : '' }}>
                            Rusak
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('mesin.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </form>
        </div>
    </main>

    <footer>
        Sistem Operasional Laundry
    </footer>

</body>
</html>
