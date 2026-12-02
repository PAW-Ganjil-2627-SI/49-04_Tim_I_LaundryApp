<x-app-layout>

    <div class="welcome-banner">
        <h1>Tambah Stok 🧴</h1>
        <p>Isi data bahan pembersih yang masuk atau keluar.</p>
    </div>

    @if ($errors->any())
        <div class="info-panel" style="margin-bottom: 20px;">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="info-panel">
        <form action="{{ route('stok.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Bahan</label>
                <input type="text" name="nama" class="form-input" value="{{ old('nama') }}" required>
            </div>

            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-input" value="{{ old('tanggal') }}" required>
            </div>

            <div class="form-group">
                <label>Jenis</label>
                <select name="jenis" class="form-input" required>
                    <option value="" disabled selected>-- Pilih Jenis --</option>
                    @foreach (['deterjen' => 'Deterjen', 'pewangi' => 'Pewangi', 'pelembut' => 'Pelembut', 'merk bahan' => 'Merk Bahan', 'supplier' => 'Supplier'] as $val => $label)
                        <option value="{{ $val }}" {{ old('jenis') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Rincian</label>
                <select name="rincian" class="form-input" required>
                    <option value="" disabled selected>-- Pilih Rincian --</option>
                    <option value="penambahan" {{ old('rincian') == 'penambahan' ? 'selected' : '' }}>Penambahan</option>
                    <option value="pengurangan" {{ old('rincian') == 'pengurangan' ? 'selected' : '' }}>Pengurangan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Berat (kg)</label>
                <input type="number" step="0.01" name="berat" class="form-input" value="{{ old('berat') }}" required>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn-primary">Simpan</button>
                <a href="{{ route('stok.index') }}" class="btn-secondary" style="text-decoration: none;">Batal</a>
            </div>
        </form>
    </div>

</x-app-layout>