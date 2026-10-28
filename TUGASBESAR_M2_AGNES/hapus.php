<?php

require "koneksi.php";

$id = $_GET["id"] ?? "";

$sql = "DELETE FROM mesin WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":id" => $id
]);

// Kembali ke halaman utama
header("Location: index.php");
exit;

?>