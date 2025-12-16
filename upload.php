<!DOCTYPE html>
<html>
<head>
    <title>Verifikasi Dokumen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Document Verification</h1>
    <p class="subtitle">Cek Keaslian Dokumen Digital</p>

    <form method="post" enctype="multipart/form-data">
        <input type="file" name="doc" required>
        <button>Verify Document</button>
    </form>

<?php
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {

    if (!isset($_FILES['doc']) || $_FILES['doc']['error'] !== 0) {
        die("File tidak valid.");
    }

    $storage = __DIR__ . "/storage/";
    if (!is_dir($storage)) {
        mkdir($storage, 0777, true);
    }

    
    $hash = hash_file('sha256', $_FILES['doc']['tmp_name']);

    
    file_put_contents($storage . "original_hash.txt", $hash);

    echo "<b>Dokumen asli berhasil disimpan</b><br>";
    echo "SHA-256 Hash:<br>";
    echo "<div class='hash-box'>$hash</div>";
}
?>


</div>

<div class="footer">
    Sistem Informasi Terdesentralisasi • Verifikasi Publik
</div>

</body>
</html>
