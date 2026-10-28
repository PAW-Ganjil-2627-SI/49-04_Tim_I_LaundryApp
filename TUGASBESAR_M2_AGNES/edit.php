<?php

require "koneksi.php";

// Ambil id dari URL
$id = $_GET["id"] ?? ""; //lihat, ambil dr url trs simpen ke variabel id

// Jika tombol Simpan Perubahan ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $jenis = $_POST["jenis"] ?? "";
    $merek = trim($_POST["merek"] ?? "");
    $kapasitas = trim($_POST["kapasitas"] ?? "");
    $status = $_POST["status"] ?? "";

    // Update data ke database
    $sql = "UPDATE mesin SET
            nama = :nama,
            jenis = :jenis,
            merek = :merek,
            kapasitas = :kapasitas,
            status = :status
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":nama" => $nama,
        ":jenis" => $jenis,
        ":merek" => $merek,
        ":kapasitas" => $kapasitas,
        ":status" => $status,
        ":id" => $id
    ]);

    // Kembali ke halaman utama
    header("Location: index.php");
    exit;
}


// Ambil data mesin berdasarkan id
$sql = "SELECT * FROM mesin WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":id" => $id
]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);


// Kalau data tidak ditemukan
if (!$data) {
    die("Data mesin tidak ditemukan.");
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Mesin</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <header>

        <h1>Sistem Operasional Laundry</h1>

        <p>Edit Mesin & Peralatan</p>

    </header>


    <main>

        <section class="card">

            <form method="POST">

                <!-- Nama Mesin -->
                <div class="form-group">

                    <label for="nama">Nama Mesin</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="<?php echo htmlspecialchars($data["nama"]); ?>"
                    >

                </div>


                <!-- Jenis Mesin -->
                <div class="form-group">

                    <label for="jenis">Jenis Mesin</label>

                    <select id="jenis" name="jenis">

                        <option
                            value="Mesin Cuci"
                            <?php echo ($data["jenis"] == "Mesin Cuci") ? "selected" : ""; ?>
                        >
                            Mesin Cuci
                        </option>

                        <option
                            value="Mesin Pengering"
                            <?php echo ($data["jenis"] == "Mesin Pengering") ? "selected" : ""; ?>
                        >
                            Mesin Pengering
                        </option>

                    </select>

                </div>


                <!-- Merek -->
                <div class="form-group">

                    <label for="merek">Merek</label>

                    <input
                        type="text"
                        id="merek"
                        name="merek"
                        value="<?php echo htmlspecialchars($data["merek"]); ?>"
                    >

                </div>


                <!-- Kapasitas -->
                <div class="form-group">

                    <label for="kapasitas">Kapasitas (Kg)</label>

                    <input
                        type="number"
                        id="kapasitas"
                        name="kapasitas"
                        min="1"
                        value="<?php echo htmlspecialchars($data["kapasitas"]); ?>"
                    >

                </div>


                <!-- Status -->
                <div class="form-group">

                    <label for="status">Status Operasional</label>

                    <select id="status" name="status">

                        <option
                            value="Operasional"
                            <?php echo ($data["status"] == "Operasional") ? "selected" : ""; ?>
                        >
                            Operasional
                        </option>

                        <option
                            value="Perawatan"
                            <?php echo ($data["status"] == "Perawatan") ? "selected" : ""; ?>
                        >
                            Perawatan
                        </option>

                        <option
                            value="Rusak"
                            <?php echo ($data["status"] == "Rusak") ? "selected" : ""; ?>
                        >
                            Rusak
                        </option>

                    </select>

                </div>


                <!-- Tombol -->
                <button type="submit">
                    Simpan Perubahan
                </button>

            </form>

        </section>

    </main>


    <footer>

        <p>Sistem Operasional Laundry &copy; 2026</p>

    </footer>

</body>

</html>