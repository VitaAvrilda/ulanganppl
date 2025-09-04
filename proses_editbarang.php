<?php
$conn = mysqli_connect('localhost','root','','ppl');
$id = $_POST['id'];
$nama = $_POST['namaE'];
$harga = $_POST['hargaE'];
$stok = $_POST['stokE'];


$query = "UPDATE barang SET nama_barang= '$nama', stok = '$stok', harga = '$harga' WHERE id_barang = '$id'";
mysqli_query($conn,$query);

require "barang.php";



?>