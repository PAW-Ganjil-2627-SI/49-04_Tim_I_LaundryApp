<?php
// menyimpan informasi yang dibutuhkan PHP agar bisa terhubung ke database MySQL

$host = "localhost"; //$host adalah variabel untuk menyimpan alamat sever database
// localhost artinya server db berada di komputer yang sama dengan server php
$dbname = "db_laundry";
$username = "root";
$password = "";

try { // php mencoba menjalankan kode dalam blok try
//pdo: cara php berkomunikasi dengan db (antara php & mysql)
    $pdo = new PDO( //pdo: PHP data objects
    // artinya membuat objek koneksi database dan menyimpannya dalam variabel $pdo
        "mysql:host=$host;dbname=$dbname", // isi new PDO
        $username,
        $password
    );
// PHP, atur koneksi database ini supaya ketika terjadi error PDO, error tersebut dilaporkan melalui exception agar bisa ditangani
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //$pdo -> artinya kita akan menggunakan sesuatu yang dimiliki oleh objek koneksi $pdo
    //setAttribute: mengatur suatu atribut atau pengaturan pada koneksi PDO
    //attr_errmode menentukan pengaturan yang ingin kita ubah, yaitu cara PDO menangani error, APA YANG DIATUR
    //errmode_exception menentukan PDO melempar exception ketika terjadi error db, BAGAIMANA ERROR DILAPORKAN

} catch (PDOException $e) { // Kalau terjadi exception PDO di dalam try, bagian catch ini bisa menangkapnya dan memberikan akses ke informasi error melalui $e
    die("Koneksi database gagal: " . $e->getMessage()); //mengambil pesan error dari exception
}
?>