<?php
require "function.php";

if (isset($_POST["simpan_pembeli"])) {
    $nama   = htmlspecialchars($_POST["nama_pembeli"]);
    $no_hp  = htmlspecialchars($_POST["no_hp"]);
    $alamat = htmlspecialchars($_POST["alamat"]);

    $query = "INSERT INTO pembeli (nama_pembeli, no_hp, alamat) 
              VALUES ('$nama', '$no_hp', '$alamat')";
    mysqli_query($conn, $query);

    if (mysqli_affected_rows($conn) > 0) {
        echo "<script>alert('Pembeli baru berhasil ditambahkan'); document.location.href='pembeli.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan pembeli');</script>";
    }
}

$pembeli = query("SELECT * FROM pembeli");
$barang  = query("SELECT * FROM barang");

if (isset($_POST["simpan_pembelian"])) {
    $id_pembeli = $_POST["id_pembeli"];
    $id_barang  = $_POST["id_barang"];
    $jumlah     = $_POST["jumlah"];

    $brg = query("SELECT * FROM barang WHERE id_barang = $id_barang")[0];
    $harga = $brg["harga"];
    $total = $jumlah * $harga;

    $query = "INSERT INTO pembelian (id_pembeli, id_barang, jumlah_beli, total_harga) 
              VALUES ('$id_pembeli', '$id_barang', '$jumlah', '$total')";
    mysqli_query($conn, $query);

    if (mysqli_affected_rows($conn) > 0) {
        echo "<script>alert('Pembelian berhasil ditambahkan'); document.location.href='home.php';</script>";
    } else {
        echo "<script>alert('Pembelian gagal');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pembelian</title>
    <!-- Added CSS styling with pink color scheme -->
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

        .nav {
            background-color: #ad1457;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 30px;
        }

        .nav a {
            color: white;
            text-decoration: none;
            margin-right: 15px;
            padding: 8px 12px;
            border-radius: 3px;
            transition: background-color 0.3s;
        }

        .nav a:hover {
            background-color: #880e4f;
        }

        h2 {
            color: #ad1457;
            margin-bottom: 20px;
            border-bottom: 2px solid #f8bbd9;
            padding-bottom: 10px;
        }

        form {
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #ad1457;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 10px;
            border: 2px solid #f8bbd9;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus {
            outline: none;
            border-color: #ad1457;
        }

        button {
            background-color: #ad1457;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #880e4f;
        }

        hr {
            border: none;
            height: 2px;
            background-color: #f8bbd9;
            margin: 30px 0;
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
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #f8bbd9;
        }

        tr:nth-child(even) {
            background-color: #fce4ec;
        }

        tr:hover {
            background-color: #f8bbd9;
        }

        .action-links a {
            color: #ad1457;
            text-decoration: none;
            margin-right: 10px;
        }

        .action-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="index.php">Home</a>
            <a href="pembeli.php">Pembeli</a>
            <a href="barang.php">Barang</a>
        </div>

        <h2>Tambah Pembeli</h2>
        <form method="post">
            <label>Nama Pembeli:</label>
            <input type="text" name="nama_pembeli" required>

            <label>No HP:</label>
            <input type="text" name="no_hp" required>

            <label>Alamat:</label>
            <input type="text" name="alamat" required>

            <button type="submit" name="simpan_pembeli">Simpan Pembeli</button>
        </form>

        <hr>

        <h2>Pembelian</h2>
        <form method="post">
            <label>Pilih Pembeli:</label>
            <select name="id_pembeli" required>
                <option value="">-- pilih pembeli --</option>
                <?php foreach($pembeli as $p): ?>
                    <option value="<?= $p['id_pembeli'] ?>"><?= $p['nama_pembeli'] ?></option>
                <?php endforeach; ?>
            </select>

            <label>Pilih Barang:</label>
            <select name="id_barang" required>
                <option value="">-- pilih barang --</option>
                <?php foreach($barang as $b): ?>
                    <option value="<?= $b['id_barang'] ?>"><?= $b['nama_barang'] ?></option>
                <?php endforeach; ?>
            </select>

            <label>Jumlah Beli:</label>
            <input type="number" name="jumlah" min="1" required>

            <button type="submit" name="simpan_pembelian">Simpan Pembelian</button>
        </form>

        <hr>
        
        <h2>Daftar Pembeli</h2>
        <table>
            <tr>
                <th>ID Pembeli</th>
                <th>Nama Pembeli</th>
                <th>Telepon</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
            <?php foreach($pembeli as $row): ?>
            <tr>
                <td><?= $row['id_pembeli'] ?></td>
                <td><?= $row['nama_pembeli'] ?></td>
                <td><?= $row['no_hp'] ?></td>
                <td><?= $row['alamat'] ?></td>
                <td class="action-links">
                    <a href="edit_pembeli.php?id=<?= $row['id_pembeli'] ?>">Edit</a> | 
                    <a href="hapus_pembeli.php?id=<?= $row['id_pembeli'] ?>" onclick="return confirm('Yakin hapus pembeli ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
