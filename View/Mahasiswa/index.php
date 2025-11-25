<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Daftar Mahasiswa</h2>
    <a href="index.php?controller=jurusan">Akses Jurusan</a>
    <ul>
        <?php foreach($data as $mhs): ?>
        <li>
            Nama: <?= $mhs['nama']; ?>, 
            NIM: <?= $mhs['nim']; ?>, 
            <!-- Jurusan: <?= $mhs['jurusan']; ?> -->
            <!-- Detail : <a href="index.php?controller=mahasiswa&action=detail&nim=<?= $mhs['nim']; ?>">Lihat Detail</a> -->
        </li>
        <?php endforeach; ?>
    </ul>
</body>

</html>