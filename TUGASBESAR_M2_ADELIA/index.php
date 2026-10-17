<?php
require_once "koneksi.php";

$cari = trim($_GET["cari"] ?? "");
$kategori = trim($_GET["kategori"] ?? "SEMUA");

$sql = "SELECT * FROM artikel WHERE 1=1";
$params = [];
$types = "";

if ($cari !== "") {
    $sql .= " AND (judul LIKE ? OR deskripsi LIKE ?)";
    $keyword = "%" . $cari . "%";
    $params[] = $keyword;
    $params[] = $keyword;
    $types .= "ss";
}

if ($kategori !== "SEMUA") {
    $sql .= " AND kategori = ?";
    $params[] = $kategori;
    $types .= "s";
}

$sql .= " ORDER BY id DESC";
$stmt = mysqli_prepare($conn, $sql);

if ($params) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>"";
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knowledge Base - IT Helpdesk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
    <h1>📚 Knowledge Base</h1>
    <p>Pusat panduan & solusi mandiri IT Support</p>
</header>

<main class="container">
    <div class="top-actions">
        <h2>Daftar Artikel</h2>
        <a href="proses-tambah.php" class="btn">+ Tambah Artikel</a>
    </div>

    <?php if (isset($_GET["pesan"])): ?>
        <div class="alert"><?= e($_GET["pesan"]) ?></div>
    <?php endif; ?>

    <form class="filter" method="get">
        <input type="search" name="cari" placeholder="Cari masalah..." value="<?= e($cari) ?>">
        <select name="kategori">
            <?php foreach (["SEMUA", "NETWORK", "HARDWARE", "SOFTWARE", "ACCOUNT"] as $k): ?>
                <option value="<?= e($k) ?>" <?= $kategori === $k ? "selected" : "" ?>>
                    <?= $k === "SEMUA" ? "Semua Kategori" : e($k) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Cari</button>
        <a href="index.php" class="btn btn-secondary">Reset</a>
    </form>

    <p class="info">Artikel ditemukan: <?= mysqli_num_rows($hasil) ?></p>

    <?php if (mysqli_num_rows($hasil) > 0): ?>
        <div class="grid">
            <?php while ($a = mysqli_fetch_assoc($hasil)): ?>
                <div class="card">
                    <span class="badge badge-<?= strtolower(e($a["kategori"])) ?>"><?= e($a["kategori"]) ?></span>
                    <h3><?= e($a["judul"]) ?></h3>
                    <p><?= e($a["deskripsi"]) ?></p>
                    <div class="card-actions">
                        <a href="edit.php?id=<?= (int)$a["id"] ?>" class="btn">Edit</a>
                        <a href="hapus.php?id=<?= (int)$a["id"] ?>" class="btn btn-danger"
                        onclick="return confirm('Yakin ingin menghapus artikel ini?')">Hapus</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="empty">
            <h3>Artikel tidak ditemukan</h3>
            <p>Coba kata kunci lain atau tambahkan artikel baru.</p>
        </div>
    <?php endif; ?>
</main>

<footer class="footer">
    © <?= date("Y") ?> IT Helpdesk — Modul Knowledge Base
</footer>
</body>
</html>
<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>