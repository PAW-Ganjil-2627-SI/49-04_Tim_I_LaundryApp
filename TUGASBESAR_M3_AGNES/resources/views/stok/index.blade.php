<x-app-layout>

    <!-- HEADER HALAMAN -->
    <div class="welcome-banner">
        <h1>Bahan Pembersih 🧴</h1>
        <p>
            Kelola persediaan deterjen, pewangi, pelembut,
            dan bahan pembersih laundry.
        </p>
    </div>

    <!-- PESAN BERHASIL -->
    @if (session('success'))
        <div class="info-panel" style="margin-bottom: 20px; border-left: 5px solid #22B8A7;">
            {{ session('success') }}
        </div>
    @endif

    <!-- DAFTAR STOK -->
    <div class="info-panel">

        <div style="display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap; margin-bottom: 24px;">

            <div>
                <h2 style="margin-bottom: 5px;">Daftar Stok Bahan Pembersih</h2>
                <p style="color: #8290A3; font-size: 13px;">
                    Berikut merupakan data stok bahan pembersih laundry.
                </p>
            </div>

            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <form action="{{ route('stok.index') }}" method="GET" style="display: flex; gap: 8px;">
                    <input type="text" name="search" class="form-input"
                           placeholder="Cari nama atau jenis..."
                           value="{{ $search ?? '' }}">
                    <button type="submit" class="btn-secondary">Cari</button>
                </form>

                <a href="{{ route('stok.create') }}" class="btn-primary" style="text-decoration: none;">
                    + Tambah Stok
                </a>
            </div>

        </div>

        <!-- TABEL -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Rincian</th>
                        <th>Berat (kg)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($stok_list as $stok)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $stok->nama }}</td>
                            <td>{{ $stok->tanggal }}</td>
                            <td>{{ ucfirst($stok->jenis) }}</td>
                            <td>{{ ucfirst($stok->rincian) }}</td>
                            <td>{{ number_format((float) $stok->berat, 2, ',', '.') }}</td>

                            <td class="aksi">
                                <a href="{{ route('stok.edit', $stok->id) }}" class="btn btn-warning">
                                    Edit
                                </a>

                                @if (auth()->user()->role == 'admin')
                                    <form action="{{ route('stok.destroy', $stok->id) }}"
                                          method="POST"
                                          class="form-hapus">
                                        @csrf
                                        @method('DELETE')

                                        <button type="button"
                                                class="btn btn-danger"
                                                onclick="bukaPopupHapus(this)">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 25px;">
                                Belum ada data stok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <!-- POPUP KONFIRMASI HAPUS -->
    <div id="popupHapus" class="popup-overlay">
        <div class="popup-box">

            <div class="popup-icon">!</div>

            <h2>Hapus Data Stok?</h2>

            <p>Apakah kamu yakin ingin menghapus data stok ini?</p>

            <p class="popup-note">Data yang dihapus tidak dapat dikembalikan.</p>

            <div class="popup-actions">
                <button type="button" class="btn-secondary" onclick="tutupPopupHapus()">
                    Batal
                </button>

                <button type="button" class="btn btn-danger" onclick="konfirmasiHapus()">
                    Ya, Hapus
                </button>
            </div>

        </div>
    </div>

    <script>
        let formYangAkanDihapus = null;

        function bukaPopupHapus(button) {
            formYangAkanDihapus = button.closest('form');
            document.getElementById('popupHapus').classList.add('aktif');
        }

        function tutupPopupHapus() {
            document.getElementById('popupHapus').classList.remove('aktif');
            formYangAkanDihapus = null;
        }

        function konfirmasiHapus() {
            if (formYangAkanDihapus) {
                formYangAkanDihapus.submit();
            }
        }
    </script>

</x-app-layout>