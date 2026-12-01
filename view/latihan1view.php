<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
    <table border="1" cellspacing="0" cellpadding="1">
        <thead>
            <tr>
                <th align="left">No.</th>
                <th align="left">NIM</th>
                <th align="left">NAMA MAHASISWA</th>
                <th align="left">ALAMAT</th>
                <th align="left">NO.TELP</th>
            </tr>
        </thead>
<tbody>

    <?php
    $i = 1;
    foreach ($datamhs as $mhs) : ?>
                <tr>
                    <td><?= $i++; ?>.</td>
                    <td><?= $mhs['nim']; ?></td>
                    <td><?= $mhs['nama']; ?></td>
                    <td><?= $mhs['alamat']; ?></td>
                    <td><?= $mhs['telp']; ?></td>
                </tr>
    <?php endforeach; ?>
</tbody>
</table>
Admin, <?= htmlspecialchars($nama_user) ?>

</body>
</html>
  