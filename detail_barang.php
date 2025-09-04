<?php
include "function.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $barang = query("SELECT * FROM barang WHERE id_barang = $id");
    if ($barang) {
        $data = $barang[0];
    } else {
        echo "Data tidak ditemukan.";
        exit;
    }
} else {
    echo "ID tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Replaced Bootstrap with custom pink CSS styling -->
    <title>Detail Barang</title>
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

        .card {
            background-color: #fce4ec;
            border: 2px solid #f8bbd9;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .card p {
            margin-bottom: 10px;
            font-size: 16px;
        }

        .card strong {
            color: #ad1457;
        }

        .btn {
            background-color: #ad1457;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #880e4f;
        }
    </style>
</head>
<body>
    <!-- Updated navbar structure and classes -->
    <div class="container">
        <div class="navbar">
            <a href="index.php">Home</a>
            <a href="pembeli.php">Pembeli</a>
            <a href="barang.php">Barang</a>
        </div>

        <h1>Detail Barang</h1>
        <!-- Updated card styling -->
        <div class="card">
            <p><strong>ID Barang:</strong> <?= $data['id_barang']; ?></p>
            <p><strong>Nama Barang:</strong> <?= $data['nama_barang']; ?></p>
            <p><strong>Harga:</strong> <?= $data['harga']; ?></p>
            <p><strong>Stok:</strong> <?= $data['stok']; ?></p>
        </div>
        <!-- Updated button class -->
        <a href="barang.php" class="btn">Kembali</a>
    </div>
</body>
</html>
