<?php
$conn = mysqli_connect("localhost","root","","ppl");

// cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// fungsi query
function query($query){
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }
    return $rows;
}

// tambah pembeli
function tambahPembeli($data){
    global $conn;
    $nama = htmlspecialchars($data["nama_pembeli"]);
    $no_hp = htmlspecialchars($data["no_hp"]);
    $alamat = htmlspecialchars($data["alamat"]);
    $id_barang = $data["id_barang"];

    $query = "INSERT INTO pembeli (id_barang, nama_pembeli, no_hp, alamat) 
              VALUES ('$id_barang', '$nama', '$no_hp', '$alamat')";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// edit pembeli
function editPembeli($data){
    global $conn;
    $id = $data["id_pembeli"];
    $nama = htmlspecialchars($data["nama_pembeli"]);
    $alamat = htmlspecialchars($data["alamat"]);
    $no_hp = htmlspecialchars($data["no_hp"]);

    $query = "UPDATE pembeli SET 
                nama_pembeli='$nama', 
                alamat='$alamat', 
                no_hp='$no_hp'
              WHERE id_pembeli=$id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// hapus pembeli
function hapusPembeli($id){
    global $conn;
    $query = "DELETE FROM pembeli WHERE id_pembeli=$id";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}
?>
