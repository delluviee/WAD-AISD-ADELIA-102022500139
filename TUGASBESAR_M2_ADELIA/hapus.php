<?php
require_once "koneksi.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    mysqli_close($conn);
    header("Location: index.php?pesan=" . urlencode("ID artikel tidak valid."));
    exit;
}

$stmt = mysqli_prepare($conn, "DELETE FROM artikel WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
$berhasil = mysqli_stmt_execute($stmt);
$terhapus = mysqli_stmt_affected_rows($stmt);

mysqli_stmt_close($stmt);
mysqli_close($conn);

if ($berhasil && $terhapus > 0) {
    header("Location: index.php?pesan=" . urlencode("Artikel berhasil dihapus."));
} else {
    header("Location: index.php?pesan=" . urlencode("Artikel tidak ditemukan atau gagal dihapus."));
}
exit;
?>