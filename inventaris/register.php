<?php
include 'koneksi.php';

if(isset($_POST['daftar'])){

$username = $_POST['username'];
$password = md5($_POST['password']);

$stmt = $conn->prepare("INSERT INTO user (username,password) VALUES (?,?)");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();

echo "User berhasil dibuat!";
}
?>

<form method="POST">
<input type="text" name="username" placeholder="Username">
<input type="password" name="password" placeholder="Password">
<button name="daftar">Daftar</button>
</form>