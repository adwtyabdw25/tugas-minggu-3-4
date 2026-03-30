<?php
session_start();

if(!isset($_SESSION['login'])){
header("location:login.php");
exit;
}
?>
<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($conn,"SELECT * FROM barang WHERE id_barang='$id'");
$d = mysqli_fetch_array($data);
?>

<h2>Edit Barang</h2>

<form method="POST" action="update.php" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $d['id_barang']; ?>">

Kode Barang<br>
<input type="text" name="kode_barang" value="<?php echo $d['kode_barang']; ?>"><br><br>

Nama Barang<br>
<input type="text" name="nama_barang" value="<?php echo $d['nama_barang']; ?>"><br><br>

Satuan<br>
<input type="text" name="satuan" value="<?php echo $d['satuan']; ?>"><br><br>

Harga Beli<br>
<input type="number" name="harga_beli" value="<?php echo $d['harga_beli']; ?>"><br><br>

Harga Jual<br>
<input type="number" name="harga_jual" value="<?php echo $d['harga_jual']; ?>"><br><br>

Jumlah<br>
<input type="number" name="jumlah" value="<?php echo $d['jumlah']; ?>"><br><br>

Tanggal Masuk<br>
<input type="date" name="tanggal_masuk" value="<?php echo $d['tanggal_masuk']; ?>"><br><br>

Keterangan<br>
<textarea name="keterangan"><?php echo $d['keterangan']; ?></textarea><br><br>

Foto Baru<br>
<input type="file" name="foto"><br><br>

<button type="submit">Update</button>

</form>

<br>
<a href="index.php">Kembali</a>