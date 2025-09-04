<?php
require "function.php";
$id = $_GET["id"];
$pembeli = query("SELECT * FROM pembeli WHERE id_pembeli=$id")[0];

if (isset($_POST["submit"])) {
    if (editPembeli($_POST) > 0) {
        echo "<script>alert('Data berhasil diubah'); document.location.href='pembeli.php';</script>";
    } else {
        echo "<script>alert('Data gagal diubah');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Edit Pembeli</title>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">TOKO</a>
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
    <!-- End Navbar -->

    <div class="container mt-4">
        <h1>Edit Data Pembeli</h1>

        <form method="post" class="mt-3">
            <input type="hidden" name="id_pembeli" value="<?= $pembeli['id_pembeli'] ?>">

            <div class="mb-3">
                <label class="form-label">Nama Pembeli</label>
                <input type="text" name="nama_pembeli" class="form-control" 
                       value="<?= $pembeli['nama_pembeli'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-control" 
                       value="<?= $pembeli['alamat'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" class="form-control" 
                       value="<?= $pembeli['no_hp'] ?>" required>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">Update</button>
            <a href="pembeli.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

</body>
</html>
