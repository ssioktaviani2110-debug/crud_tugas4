<?php 
include 'koneksi.php';
mysqli_query($koneksi, "DELETE FROM prodi WHERE id='$_GET[id]'");
header("Location: index.php");
?>