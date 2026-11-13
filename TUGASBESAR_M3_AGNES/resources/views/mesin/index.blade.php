
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Operasional Laundry</title>

    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <header>
        <div class="header-wrapper">
            <div>
                <h1>Sistem Operasional Laundry</h1>
                <p>Mesin & Peralatan</p>
            </div>

            <!-- Dropdown Pengguna -->
            <div class="user-dropdown">
                <button type="button" onclick="toggleDropdown()">
                    {{ ucfirst(auth()->user()->role) }} ▼
                </button>

                <div id="dropdownMenu">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <main>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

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

        <div class="card">

            <h2>Daftar Mesin & Peralatan</h2>

            @if (in_array(auth()->user()->role, ['admin', 'petugas']))
                <a href="{{ route('mesin.create') }}"
                   class="btn btn-primary btn-tambah">
                    + Tambah Mesin
                </a>
            @endif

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

                                <td class="aksi">

                                    @if (in_array(auth()->user()->role, ['admin', 'petugas']))
                                        <a href="{{ route('mesin.edit', $item->id) }}"
                                           class="btn btn-warning">
                                            Edit
                                        </a>
                                    @endif

                                    @if (auth()->user()->role == 'admin')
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
                                    @endif

                                    @if (auth()->user()->role == 'pemilik')
                                        -
                                    @endif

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

    <footer>
        Sistem Operasional Laundry
    </footer>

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

    <script>
        // Dropdown pengguna
        function toggleDropdown() {
            document
                .getElementById('dropdownMenu')
                .classList.toggle('aktif');
        }

        // Popup hapus mesin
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
