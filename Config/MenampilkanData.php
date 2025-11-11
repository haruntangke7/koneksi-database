<?php
require "database.php"; // memanggil koneksi PDO

// ambil data dari tabel mahasiswa
$query = $pdo->query("SELECT * FROM mahasiswa ORDER BY id DESC");
$mahasiswa = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f3f3f3;
            padding: 20px;
        }
        table{
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td{
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th{
            background: #009578;
            color: white;
        }
        h2{
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<h2>Data Mahasiswa</h2>

<table>
    <tr>
        <th>No</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Prodi</th>
        <th>Alamat</th>
    </tr>

    <?php 
    $no = 1;
    foreach($mahasiswa as $m) : ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $m['nim']; ?></td>
        <td><?= $m['nama']; ?></td>
        <td><?= $m['prodi']; ?></td>
        <td><?= $m['alamat']; ?></td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
