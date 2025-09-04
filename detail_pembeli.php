<?php
include "function.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $pembeli = query("SELECT * FROM pembeli WHERE id_pembeli = $id");
    if ($pembeli) {
        $data = $pembeli[0];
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Detail Pembeli</title>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="pembeli.php">Pembeli</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="barang.php">Barang</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
   

    <div class="container mt-4">
        <h1>Detail Pembeli</h1>
        <div class="card">
            <div class="card-body">
                <p><strong>ID Pembeli:</strong> <?= $data['id_pembeli']; ?></p>
                <p><strong>ID Barang:</strong> <?= $data['id_barang']; ?></p>
                <p><strong>Nama Pembeli:</strong> <?= $data['nama_pembeli']; ?></p>
                <p><strong>No HP:</strong> <?= $data['no_hp']; ?></p>
                <p><strong>Alamat:</strong> <?= $data['alamat']; ?></p>
            </div>
        </div>
        <a href="pembeli.php" class="btn btn-secondary mt-3">Kembali</a>
    </div>

</body>
</html>
