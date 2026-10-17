<?php
require_once "koneksi.php";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kategori = trim($_POST["kategori"] ?? "");
    $judul = trim($_POST["judul"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");
    $langkah = trim($_POST["langkah"] ?? "");

    $kategoriValid = ["NETWORK", "HARDWARE", "SOFTWARE", "ACCOUNT"];

    if ($judul === "" || $deskripsi === "" || $langkah === "" || !in_array($kategori, $kategoriValid, true)) {
        $error = "Semua kolom wajib diisi dengan benar.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO artikel (kategori, judul, deskripsi, langkah) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $kategori, $judul, $deskripsi, $langkah);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            header("Location: index.php?pesan=" . urlencode("Artikel berhasil ditambahkan."));
            exit;
        } else {
            $error = "Artikel gagal ditambahkan.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Artikel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
    <h1>Tambah Artikel</h1>
    <p>Masukkan panduan baru ke Knowledge Base</p>
</header>
<main class="container form-container">
    <a href="index.php" class="back">← Kembali ke daftar</a>
    <h2>Form Tambah Artikel</h2>
    <?php if ($error !== ""): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="data-form">
        <label for="kategori">Kategori</label>
        <select name="kategori" id="kategori" required>
            <option value="">Pilih kategori</option>
            <?php foreach (["NETWORK", "HARDWARE", "SOFTWARE", "ACCOUNT"] as $k): ?>
                <option value="<?= e($k) ?>" <?= (($_POST["kategori"] ?? "") === $k) ? "selected" : "" ?>><?= e($k) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="judul">Judul</label>
        <input type="text" name="judul" id="judul" value="<?= e($_POST["judul"] ?? "") ?>" required>

        <label for="deskripsi">Deskripsi</label>
        <textarea name="deskripsi" id="deskripsi" rows="3" required><?= e($_POST["deskripsi"] ?? "") ?></textarea>

        <label for="langkah">Langkah penyelesaian</label>
        <textarea name="langkah" id="langkah" rows="6" placeholder="Tulis satu langkah pada setiap baris" required><?= e($_POST["langkah"] ?? "") ?></textarea>

        <button type="submit" class="btn">Simpan Artikel</button>
    </form>
</main>
<footer class="footer">© <?= date("Y") ?> IT Helpdesk — Modul Knowledge Base</footer>
</body>
</html>
<?php mysqli_close($conn); ?>