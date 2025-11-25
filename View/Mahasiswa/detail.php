<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Detail Mahasiswa</h2>
    <p>Nama: <?= $detailData['nama']; ?></p>
    <p>NIM: <?= $detailData['nim']; ?></p>
    <p>Jurusan: <?= $detailData['jurusan']; ?></p>
    <a href="index.php?controller=mahasiswa">Kembali ke Daftar Mahasiswa</a>
</body>
</html> 