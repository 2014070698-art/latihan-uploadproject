<?php
include 'koneksi.php';

$kode = $_GET['kode'];
mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE kode='$kode'");

header("Location: index.php");
?>