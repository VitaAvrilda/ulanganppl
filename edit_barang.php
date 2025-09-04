<?php
$conn = mysqli_connect("localhost","root","","ppl");

$id = $_GET["id"];

$query = "SELECT * FROM barang WHERE id_barang='$id'";
$result = mysqli_query($conn,$query);

$rows = [];

while($row = mysqli_fetch_assoc($result)){
    $rows[] = $row;
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
    <!-- Replaced Bootstrap with custom pink CSS styling from index.php -->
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

        .form-card {
            background-color: #fce4ec;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-top: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #ad1457;
            font-weight: bold;
        }

        input[type="text"], input[type="hidden"] {
            width: 100%;
            padding: 10px;
            border: 2px solid #f8bbd9;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #ad1457;
        }

        .btn {
            background-color: #ad1457;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
            margin-right: 10px;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background-color: #880e4f;
        }

        .btn-secondary {
            background-color: #666;
        }

        .btn-secondary:hover {
            background-color: #555;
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

    <h1>Edit Data Barang</h1>
    
    <!-- Updated form styling to match index.php design -->
    <div class="form-card">
        <form action="proses_editbarang.php" method="post">
        <?php foreach ($rows as $row) :?>
            <input type="hidden" name="id" value="<?=$row['id_barang']; ?>">

            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" name="namaE" id="nama" value="<?=$row['nama_barang']; ?>" required>
            </div>

            <div class="form-group">
                <label for="stok">Stok</label>
                <input type="text" name="stokE" id="stok" value="<?=$row['stok']; ?>" required>
            </div>

            <div class="form-group">
                <label for="harga">Harga</label>
                <input type="text" name="hargaE" id="harga" value="<?=$row['harga']; ?>" required>
            </div>

            <button type="submit" class="btn">Edit</button>
            <a href="barang.php" class="btn btn-secondary">Kembali</a>
        <?php endforeach ?>
        </form>
    </div>
</div>

</body>
</html>
