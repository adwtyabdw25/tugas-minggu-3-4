<?php
session_start();

if(!isset($_SESSION['login'])){
header("location:login.php");
exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Tambah Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">Tambah Barang</h2>

<form method="POST" action="simpan.php" enctype="multipart/form-data">

<div class="mb-3">
<label>Kode Barang</label>
<input type="text" name="kode_barang" class="form-control">
</div>

<div class="mb-3">
<label>Nama Barang</label>
<input type="text" name="nama_barang" class="form-control" id="nama_barang">
</div>

<div class="mb-3">
<label>Satuan</label>
<input type="text" name="satuan" class="form-control">
</div>

<div class="mb-3">
<label>Harga Beli</label>
<input type="number" name="harga_beli" class="form-control">
</div>

<div class="mb-3">
<label>Harga Jual</label>
<input type="number" name="harga_jual" class="form-control">
</div>

<div class="mb-3">
<label>Jumlah</label>
<input type="number" name="jumlah" class="form-control">
</div>

<div class="mb-3">
<label>Tanggal Masuk</label>
<input type="date" name="tanggal_masuk" class="form-control">
</div>

<div class="mb-3">
<label>Keterangan</label>
<textarea name="keterangan" class="form-control"></textarea>
</div>

<div class="mb-3">
<label>Foto</label>
<input type="file" name="foto" class="form-control">
</div>

<button type="submit" class="btn btn-success">
Simpan
</button>

<a href="index.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

<script>

document.getElementById("nama_barang").addEventListener("input", function(){

let nama = this.value;

if(/\d/.test(nama)){
alert("Nama barang tidak boleh mengandung angka!");
this.value = nama.replace(/[0-9]/g,'');
}

});

</script>
</body>
</html>