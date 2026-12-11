<?php
require 'Kucing.php';
require 'Anjing.php';

$kucing = new Kucing("Mao", 2);
$anjing = new Anjing("Momo", 3);

$daftarHewan = [$kucing, $anjing];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Hewan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Data Hewan</h1>
    <table>
        <tr>
            <th>Nama</th>
            <th>Umur</th>
            <th>Jenis</th>
            <th>Suara</th>
        </tr>
        <?php foreach ($daftarHewan as $hewan): ?>
        <tr>
            <td><?= $hewan->getNama() ?></td>
            <td><?= $hewan->getUmur() ?> tahun</td>
            <td><?= $hewan->getJenis() ?></td>
            <td><?= $hewan->getSuara() ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>