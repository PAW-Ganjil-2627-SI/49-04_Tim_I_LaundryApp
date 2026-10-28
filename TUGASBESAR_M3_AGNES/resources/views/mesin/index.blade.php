<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Operasional Laundry</title>

    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <!-- Header -->
    <header>
        <h1>Sistem Operasional Laundry</h1>
        <p>Mesin & Peralatan</p>
    </header>

    <!-- Konten utama -->
    <main>

        <!-- Pesan sukses -->
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Pesan validasi -->
        @if ($errors->any())
            <div class="error-list">
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Card tabel -->
        <div class="card">

            <h2>Daftar Mesin & Peralatan</h2>

            <!-- Tombol tambah -->
            <a href="{{ route('mesin.create') }}"
               class="btn btn-primary btn-tambah">
                + Tambah Mesin
            </a>

            <!-- Tabel mesin -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Mesin</th>
                            <th>Jenis</th>
                            <th>Merek</th>
                            <th>Kapasitas (kg)</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($mesin as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->jenis }}</td>
                                <td>{{ $item->merek }}</td>
                                <td>{{ $item->kapasitas }}</td>

                                <!-- Status mesin -->
                                <td>
                                    @if ($item->status == 'Operasional')
                                        <span class="status operasional">
                                            {{ $item->status }}
                                        </span>
                                    @elseif ($item->status == 'Perawatan')
                                        <span class="status perawatan">
                                            {{ $item->status }}
                                        </span>
                                    @else
                                        <span class="status rusak">
                                            {{ $item->status }}
                                        </span>
                                    @endif
                                </td>

                                <!-- Tombol aksi -->
                                <td class="aksi">

                                    <!-- Edit -->
                                    <a href="{{ route('mesin.edit', $item->id) }}"
                                       class="btn btn-warning">
                                        Edit
                                    </a>

                                    <!-- Hapus -->
                                    <form
                                        action="{{ route('mesin.destroy', $item->id) }}"
                                        method="POST"
                                        class="form-hapus">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="button"
                                            class="btn btn-danger"
                                            onclick="bukaPopupHapus(this)">
                                            Hapus
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    Belum ada data mesin.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer>
        Sistem Operasional Laundry
    </footer>

    <!-- Popup konfirmasi hapus -->
    <div id="popupHapus" class="popup-overlay">
        <div class="popup-box">

            <div class="popup-icon">!</div>

            <h2>Hapus Data Mesin?</h2>

            <p>
                Apakah kamu yakin ingin menghapus data mesin ini?
            </p>

            <p class="popup-note">
                Data yang dihapus tidak dapat dikembalikan.
            </p>

            <div class="popup-actions">
                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="tutupPopupHapus()">
                    Batal
                </button>

                <button
                    type="button"
                    class="btn btn-danger"
                    onclick="konfirmasiHapus()">
                    Ya, Hapus
                </button>
            </div>

        </div>
    </div>

    <!-- JavaScript popup -->
    <script>
        let formYangAkanDihapus = null;

        function bukaPopupHapus(button) {
            formYangAkanDihapus = button.closest('form');

            document
                .getElementById('popupHapus')
                .classList.add('aktif');
        }

        function tutupPopupHapus() {
            document
                .getElementById('popupHapus')
                .classList.remove('aktif');

            formYangAkanDihapus = null;
        }

        function konfirmasiHapus() {
            if (formYangAkanDihapus) {
                formYangAkanDihapus.submit();
            }
        }
    </script>

</body>
</html>
