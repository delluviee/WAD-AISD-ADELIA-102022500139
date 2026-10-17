<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$kategori = trim($_POST["kategori"] ?? "");
$judul = trim($_POST["judul"] ?? "");
$deskripsi = trim($_POST["deskripsi"] ?? "");
$langkah = trim($_POST["langkah"] ?? "");
$kategoriValid = ["NETWORK", "HARDWARE", "SOFTWARE", "ACCOUNT"];

if (!$id || $judul === "" || $deskripsi === "" || $langkah === "" || !in_array($kategori, $kategoriValid, true)) {
    mysqli_close($conn);
    header("Location: index.php?pesan=" . urlencode("Data tidak valid. Silakan coba lagi."));
    exit;
}

$stmt = mysqli_prepare($conn, "UPDATE artikel SET kategori = ?, judul = ?, deskripsi = ?, langkah = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "ssssi", $kategori, $judul, $deskripsi, $langkah, $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    header("Location: index.php?pesan=" . urlencode("Artikel berhasil diperbarui."));
    exit;
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
header("Location: index.php?pesan=" . urlencode("Artikel gagal diperbarui."));
exit;
?>