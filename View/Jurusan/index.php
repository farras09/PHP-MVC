<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Daftar Jurusan</h2>
    <ul>
        <?php foreach($data as $jurusan): ?>
            <li>
                Nama: <?= $jurusan['nama']; ?>, Kode: <?= $jurusan['kode']; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>