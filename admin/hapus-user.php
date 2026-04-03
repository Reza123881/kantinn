<?php
$id = $_GET['id'];

$sql = $koneksi->query("DELETE FROM user WHERE UserID='$id'");
echo "<script>alert('Berhasil menghapus user');
window.location,href='?page=user';</script>";
?>