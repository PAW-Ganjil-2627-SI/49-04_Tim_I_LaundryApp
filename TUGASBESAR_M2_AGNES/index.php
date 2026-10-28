<?php

require "koneksi.php"; // index.php membutuhkan koneksi ke database agar dapat melakukan operasi penyimpanan & pengambilan data mesin

$nama = $jenis = $merek = $kapasitas = $status = "";
$namaErr = $jenisErr = $merekErr = $kapasitasErr = $statusErr = ""; //$namaErr menyimpan pesan kesalahan jika nama mesin tidak valid
// satu variabel untuk datanya, satu variabel untuk pesan kesalahannya

if ($_SERVER["REQUEST_METHOD"] == "POST") { // jika halaman menerima permintaan post, maka jalankan kodenya
// GET -> user membuka halaman, liat nilainya (buat edit)
// POST -> user mengirim formulir menggunakan metode POST

    $nama = trim($_POST["nama"] ?? ""); // ambil nama mesin dari form, bersihkan spasi di awal dan akhir, lalu simpan hasilnya di variabel $nama
    if (empty($nama)) {
        $namaErr = "Nama wajib diisi"; //jika kosong, maka jalanin ini
    }

    $jenis = $_POST["jenis"] ?? "";
    if (empty($jenis)) {
        $jenisErr = "Pilih jenis perangkat";
    } 

    $merek = trim($_POST["merek"] ?? "");
    if (empty($merek)) {
        $merekErr = "Merek wajib diisi";
    }

    $kapasitas = trim($_POST["kapasitas"] ?? "");
    if (empty($kapasitas)) {
        $kapasitasErr = "Kapasitas wajib diisi";
    } elseif (!ctype_digit($kapasitas)) {
        $kapasitasErr = "Kapasitas hanya boleh angka"; //Jika kapasitas tidak kosong, tetapi mengandung karakter selain digit, tampilkan pesan "Kapasitas hanya boleh angka"
    }

    $status = $_POST["status"] ?? "";
    if (empty($status)) {
        $statusErr = "Status wajib diisi";
    }

    // 5 kondisi ini gaboleh ada error
    if (
        !$namaErr && 
        !$jenisErr &&
        !$merekErr &&
        !$kapasitasErr &&
        !$statusErr
    ) {

        // Simpan data ke database
        $sql = "INSERT INTO mesin
                (nama, jenis, merek, kapasitas, status)
                VALUES
                (:nama, :jenis, :merek, :kapasitas, :status)";

        $stmt = $pdo->prepare($sql); // pdo adalah penghubung php ke database 
        // prepare digunakan untuk menyiapkan perintah SQL sebelum dijalankan
        // stmt adalah hasil dari prepare disimpan ke variabel $stmt

        $stmt->execute([ //execute menjalankan perintah SQL yang sudah disiapkan oleh prepare & memberi nilai untuk placeholdernya
            ":nama" => $nama, // tanda => itu artinya menghubungkan
            ":jenis" => $jenis,
            ":merek" => $merek,
            ":kapasitas" => $kapasitas,
            ":status" => $status
        ]);

        // Kosongkan form setelah berhasil disimpan
        $nama = $jenis = $merek = $kapasitas = $status = "";
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Operasional Laundry</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <header>

        <h1>Sistem Operasional Laundry</h1>

        <p>Mesin & Peralatan</p>

    </header>


    <main>

        <!-- FORM INPUT -->
        <section class="card">

            <form method="POST">

                <!-- Nama Mesin -->
                <div class="form-group">

                    <label for="nama">Nama Mesin</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama mesin"
                        value="<?php echo htmlspecialchars($nama); ?>"
                    >

                    <span class="error">
                        <?php echo $namaErr ? "* $namaErr" : ""; ?>
                    </span>

                </div>


                <!-- Jenis Mesin -->
                <div class="form-group">

                    <label for="jenis">Jenis Mesin</label>

                    <select id="jenis" name="jenis">

                        <option value="">
                            -- Pilih Jenis Mesin --
                        </option>

                        <option
                            value="Mesin Cuci"
                            <?php echo ($jenis == "Mesin Cuci") ? "selected" : ""; ?>
                        >
                            Mesin Cuci
                        </option>

                        <option
                            value="Mesin Pengering"
                            <?php echo ($jenis == "Mesin Pengering") ? "selected" : ""; ?>
                        >
                            Mesin Pengering
                        </option>

                    </select>

                    <span class="error">
                        <?php echo $jenisErr ? "* $jenisErr" : ""; ?>
                    </span>

                </div>


                <!-- Merek -->
                <div class="form-group">

                    <label for="merek">Merek</label>

                    <input
                        type="text"
                        id="merek"
                        name="merek"
                        placeholder="Masukkan merek mesin"
                        value="<?php echo htmlspecialchars($merek); ?>"
                    >

                    <span class="error">
                        <?php echo $merekErr ? "* $merekErr" : ""; ?>
                    </span>

                </div>


                <!-- Kapasitas -->
                <div class="form-group">

                    <label for="kapasitas">Kapasitas (Kg)</label>

                    <input
                        type="number"
                        id="kapasitas"
                        name="kapasitas"
                        placeholder="Contoh: 10"
                        min="1"
                        value="<?php echo htmlspecialchars($kapasitas); ?>"
                    >

                    <span class="error">
                        <?php echo $kapasitasErr ? "* $kapasitasErr" : ""; ?>
                    </span>

                </div>


                <!-- Status -->
                <div class="form-group">

                    <label for="status">Status Operasional</label>

                    <select id="status" name="status">

                        <option value="">
                            -- Pilih Status --
                        </option>

                        <option
                            value="Operasional"
                            <?php echo ($status == "Operasional") ? "selected" : ""; ?>
                        >
                            Operasional
                        </option>

                        <option
                            value="Perawatan"
                            <?php echo ($status == "Perawatan") ? "selected" : ""; ?>
                        >
                            Perawatan
                        </option>

                        <option
                            value="Rusak"
                            <?php echo ($status == "Rusak") ? "selected" : ""; ?>
                        >
                            Rusak
                        </option>

                    </select>

                    <span class="error">
                        <?php echo $statusErr ? "* $statusErr" : ""; ?>
                    </span>

                </div>


                <button type="submit">
                    Simpan Data
                </button>

            </form>

        </section>


        <!-- DATA MESIN -->
        <section class="card">

            <h2>Data Mesin dan Peralatan</h2>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Nama Mesin</th>

                            <th>Jenis</th>

                            <th>Merek</th>

                            <th>Kapasitas</th>

                            <th>Status</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php

                        // Mengambil semua data mesin dari database
                        $sql = "SELECT * FROM mesin ORDER BY id DESC";

                        $stmt = $pdo->query($sql);

                        $no = 1;

                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

                        ?>

                            <tr>

                                <td>
                                    <?php echo $no++; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["nama"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["jenis"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["merek"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["kapasitas"]); ?> Kg
                                </td>

                                <td>

                                    <span class="status">

                                        <?php echo htmlspecialchars($row["status"]); ?>

                                    </span>

                                </td>

                                <td>

                                    <!-- Tombol Edit -->
                                    <a href="edit.php?id=<?php echo $row["id"]; ?>">
                                        Edit
                                    </a>

                                    <!-- Tombol Hapus -->
                                    <a href="hapus.php?id=<?php echo $row["id"]; ?>">
                                        Hapus
                                    </a>

                                </td>

                            </tr>

                        <?php

                        }

                        ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>


    <footer>

        <p>
            Sistem Operasional Laundry &copy; 2026
        </p>

    </footer>

</body>

</html>
