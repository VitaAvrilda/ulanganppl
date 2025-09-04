<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Barang</title>
    <!-- Replaced Bootstrap with exact CSS from barang.php -->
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

        .btn-secondary {
            background-color: #f8bbd9;
            color: #ad1457;
        }

        .btn-secondary:hover {
            background-color: #f48fb1;
        }

        .form-card {
            background-color: #fce4ec;
            padding: 30px;
            border-radius: 8px;
            border: 1px solid #f8bbd9;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #ad1457;
            font-weight: bold;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #f8bbd9;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #ad1457;
        }
    </style>
</head>
<body>

<!-- Updated navbar structure to match barang.php -->
<div class="container">
    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="pembeli.php">Pembeli</a>
        <a href="barang.php">Barang</a>
    </div>

    <h1>Tambah Data Barang</h1>
    
    <!-- Updated form structure with custom styling -->
    <div class="form-card">
        <form action="proses_tambahbarang.php" method="post">
            <div class="form-group">
                <label for="namaB">Nama Barang</label>
                <input type="text" name="namaB" id="namaB" required>
            </div>
            <div class="form-group">
                <label for="stok">Stok</label>
                <input type="text" name="stok" id="stok" required>
            </div>
            <div class="form-group">
                <label for="harga">Harga</label>
                <input type="text" name="Harga" id="harga" required>
            </div>
            <button type="submit" class="btn">Kirim</button>
            <a href="barang.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

</body>
</html>
