<?php
include "function.php";

$barang = query("SELECT * FROM barang");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
    <!-- Replaced Bootstrap with exact CSS from index.php -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #fce4ec;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }

        .container {
            width: 100%;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar {
            background-color: #ad1457;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 30px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-right: 15px;
            padding: 8px 12px;
            border-radius: 3px;
            transition: background-color 0.3s;
        }

        .navbar a:hover {
            background-color: #880e4f;
        }

        h1 {
            color: #ad1457;
            margin-bottom: 20px;
            border-bottom: 2px solid #f8bbd9;
            padding-bottom: 10px;
        }

        .btn {
            background-color: #ad1457;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #880e4f;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
            margin: 2px;
        }

        .btn-warning {
            background-color: #f8bbd9;
            color: #ad1457;
        }

        .btn-warning:hover {
            background-color: #f48fb1;
        }

        .btn-danger {
            background-color: #c2185b;
        }

        .btn-danger:hover {
            background-color: #ad1457;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background-color: #ad1457;
            color: white;
            padding: 12px;
            text-align: left;
            border: 1px solid #ad1457;
        }

        td {
            padding: 10px;
            border: 1px solid #f8bbd9;
        }

        tr:nth-child(even) {
            background-color: #fce4ec;
        }

        tr:hover {
            background-color: #f8bbd9;
        }
    </style>
</head>
<body>
    <!-- Updated navbar structure to match index.php -->
    <div class="container">
        <div class="navbar">
            <a href="index.php">Home</a>
            <a href="pembeli.php">Pembeli</a>
            <a href="barang.php">Barang</a>
        </div>

        <h1>Data Barang</h1>

        <!-- Updated button class to match index.php -->
        <a href="tambah_barang.php" class="btn">+ Tambah Barang</a>

        <!-- Updated table structure to match index.php -->
        <table>
            <tr>
                <th>Id Barang</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
            <?php foreach($barang as $row) : ?>
            <tr>
                <td><?= $row['id_barang']; ?></td>
                <td><?= $row['nama_barang']; ?></td>
                <td><?= $row['harga']; ?></td>
                <td><?= $row['stok']; ?></td>
                <td>
                    <!-- Updated button classes to match index.php -->
                    <a href="detail_barang.php?id=<?= $row['id_barang']; ?>" 
                       class="btn btn-sm">Detail</a>
                    <a href="edit_barang.php?id=<?= $row['id_barang']; ?>" 
                       class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus_barang.php?id=<?= $row['id_barang']; ?>" 
                       class="btn btn-danger btn-sm" 
                       onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
