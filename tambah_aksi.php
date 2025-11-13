<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "koneksi.php";

$kode = $_POST['kode'];
$nama = $_POST['nama'];
$nim = $_POST['nim'];
$jurusan = $_POST['jurusan'];
$alamat = $_POST['alamat'];

mysqli_query($koneksi, "INSERT INTO mahasiswa (kode, nama, nim, jurusan, alamat) VALUES ('$kode', '$nama', '$nim', '$jurusan', '$alamat')");

header("Location: index.php");
exit();

?>