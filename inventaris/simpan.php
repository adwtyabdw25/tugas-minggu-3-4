<?php
include 'koneksi.php';

$kode = mysqli_real_escape_string($conn, $_POST['kode_barang']);
$nama = mysqli_real_escape_string($conn, $_POST['nama_barang']);
$satuan = mysqli_real_escape_string($conn, $_POST['satuan']);
$beli = $_POST['harga_beli'];
$jual = $_POST['harga_jual'];
$jumlah = $_POST['jumlah'];
$tanggal = $_POST['tanggal_masuk'];
$ket = mysqli_real_escape_string($conn, $_POST['keterangan']);

$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

if($foto != ""){
    move_uploaded_file($tmp,"upload/".$foto);
}

$stmt = $conn->prepare("INSERT INTO barang 
(kode_barang,nama_barang,satuan,harga_beli,harga_jual,jumlah,tanggal_masuk,keterangan,foto) 
VALUES (?,?,?,?,?,?,?,?,?)");

$stmt->bind_param(
"sssddiiss",
$kode,
$nama,
$satuan,
$beli,
$jual,
$jumlah,
$tanggal,
$ket,
$foto
);

$stmt->execute();

header("location:index.php");
?>