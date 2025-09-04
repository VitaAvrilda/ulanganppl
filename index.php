<?php 
include "function.php";  


$keyword = "";
if (isset($_POST['search'])) {
    $keyword = $_POST['keyword'];
    $penjualan = query("SELECT * FROM penjualan 
                        WHERE id_jual LIKE '%$keyword%' 
                        OR id_barang LIKE '%$keyword%' 
                        OR id_pembeli LIKE '%$keyword%' 
                        OR jumlah_beli LIKE '%$keyword%' ");
} else {
    $penjualan = query("SELECT * FROM penjualan");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Removed Bootstrap and added custom pink CSS styling -->
    <title>Data Penjualan</title>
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

        .search-form {
            margin-bottom: 30px;
        }

        .input-group {
            display: flex;
            gap: 0;
        }

        .input-group input {
            flex: 1;
            padding: 10px;
            border: 2px solid #f8bbd9;
            border-right: none;
            border-radius: 5px 0 0 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .input-group input:focus {
            outline: none;
            border-color: #ad1457;
        }

        .input-group button {
            background-color: #ad1457;
            color: white;
            padding: 10px 20px;
            border: 2px solid #ad1457;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .input-group button:hover {
            background-color: #880e4f;
            border-color: #880e4f;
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

        .btn {
            background-color: #ad1457;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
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

        <h1>Data Penjualan</h1>

        <!-- Updated search form styling -->
        <form method="post" class="search-form">
            <div class="input-group">
                <input type="text" name="keyword" placeholder="Cari data penjualan..." value="<?= $keyword; ?>">
                <button type="submit" name="search">Search</button>
            </div>
        </form>

        <!-- Updated table classes -->
        <table>
            <tr>
                <th>Id Jual</th>
                <th>Barang</th>
                <th>Pembeli</th>
                <th>Jumlah Beli</th>
                <th>Detail</th>
            </tr>
            <?php foreach($penjualan as $row) : ?>
            <tr>
                <td><?= $row['id_jual']; ?></td>
                <td><?= $row['id_barang']; ?></td>
                <td><?= $row['id_pembeli']; ?></td>
                <td><?= $row['jumlah_beli']; ?></td>
                <td>
                    <!-- Updated button class -->
                    <button class="btn" 
                        onclick="alert('ID Jual: <?=$row['id_jual'];?>\nBarang: <?=$row['id_barang'];?>\nPembeli: <?=$row['id_pembeli'];?>\nJumlah: <?=$row['jumlah_beli'];?>')">
                        Detail
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
