<?php
require_once "koneksi.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$id = filter_input (INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php?pesan=" . urlencode("ID artikel tidak valid."));
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM artikel WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$artikel = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);


if (!$artikel) {
    mysqli_close($conn);
    header("Location: index.php?pesan=" . urlencode("Artikel tidak ditemukan."));
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artikel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
    <h1>Edit Artikel</h1>
    <p>Perbarui informasi panduan IT Support</p>
</header>
<main class="container form-container">
    <a href="index.php" class="back">← Kembali ke daftar</a>
    <h2>Form Edit Artikel</h2>
    <form action="proses-edit.php" method="post" class="data-form">
        <input type="hidden" name="id" value="<?= (int)$artikel["id"] ?>">

        <label for="kategori">Kategori</label>
        <select name="kategori" id="kategori" required>
            <?php foreach (["NETWORK", "HARDWARE", "SOFTWARE", "ACCOUNT"] as $k): ?>
                <option value="<?= e($k) ?>" <?= $artikel["kategori"] === $k ? "selected" : "" ?>><?= e($k) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="judul">Judul</label>
        <input type="text" name="judul" id="judul" value="<?= e($artikel["judul"]) ?>" required>

        <label for="deskripsi">Deskripsi</label>
        <textarea name="deskripsi" id="deskripsi" rows="3" required><?= e($artikel["deskripsi"]) ?></textarea>

        <label for="langkah">Langkah penyelesaian</label>
        <textarea name="langkah" id="langkah" rows="6" required><?= e($artikel["langkah"]) ?></textarea>

        <button type="submit" class="btn">Simpan Perubahan</button>
    </form>
</main>
<footer class="footer">© <?= date("Y") ?> IT Helpdesk — Modul Knowledge Base</footer>
</body>
</html>
<?php mysqli_close($conn); ?>