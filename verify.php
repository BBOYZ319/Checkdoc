<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Dokumen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Document Verification</h1>
    <p class="subtitle">Cek Keaslian Dokumen Digital</p>

    <form action="verify.php" method="post" enctype="multipart/form-data">
        <input type="file" name="doc" required>
        <button type="submit">Verify Document</button>
    </form>

<?php
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {

    if (!isset($_FILES['doc']) || $_FILES['doc']['error'] !== 0) {
        echo "<div class='result error'>File tidak valid.</div>";
        exit;
    }

    $storage  = __DIR__ . "/storage/";
    $hashFile = $storage . "original_hash.txt";

    if (!is_dir($storage)) {
        echo "<div class='result error'>Folder storage tidak ditemukan.</div>";
        exit;
    }

    if (!file_exists($hashFile)) {
        echo "<div class='result error'>Hash asli belum tersedia.</div>";
        exit;
    }


    $hashUpload = hash_file('sha256', $_FILES['doc']['tmp_name']);
    $hashAsli   = trim(file_get_contents($hashFile));

    if ($hashUpload === $hashAsli) {
        echo "<div class='result success'>";
        echo "<b>✔ DOKUMEN ASLI</b><br><br>";
    } else {
        echo "<div class='result error'>";
        echo "<b>✖ DOKUMEN PALSU / TELAH DIUBAH</b><br><br>";
    }

    echo "<b>Hash Upload:</b>";
    echo "<div class='hash-box'>$hashUpload</div>";

    echo "<b>Hash Tersimpan:</b>";
    echo "<div class='hash-box'>$hashAsli</div>";

    echo "</div>";
}
?>

</div>

<div class="footer">
    Sistem Informasi Terdesentralisasi • Verifikasi Publik
</div>

</body>
</html>
