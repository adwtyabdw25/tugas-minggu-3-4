<?php
session_start();

if(!isset($_SESSION['login'])){
header("location:login.php");
exit;
}
?>
<a href="logout.php" class="btn btn-danger mb-3">Logout</a>
<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Inventaris Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">📦 Sistem Inventaris Barang</h2>

<a href="tambah.php" class="btn btn-primary mb-3">
Tambah Barang
</a>

<?php
if(isset($_COOKIE['user'])){
echo "Login sebagai: " . $_COOKIE['user'];
}
?>

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
<th>Kode</th>
<th>Nama Barang</th>
<th>Jumlah</th>
<th>Harga Jual</th>
<th>Foto</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$data = mysqli_query($conn,"SELECT * FROM barang");
while($d=mysqli_fetch_array($data)){
?>

<tr>
<td><?php echo $d['kode_barang']; ?></td>
<td><?php echo $d['nama_barang']; ?></td>
<td><?php echo $d['jumlah']; ?></td>
<td>Rp <?php echo number_format($d['harga_jual']); ?></td>

<td>
<img src="upload/<?php echo $d['foto']; ?>" width="80" class="rounded">
</td>

<td>

<a href="edit.php?id=<?php echo $d['id_barang']; ?>" 
class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus.php?id=<?php echo $d['id_barang']; ?>" 
class="btn btn-danger btn-sm">
Hapus
</a>

</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>

</body>
</html>