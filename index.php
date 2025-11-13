<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href='style3.css'/>
</head>
<body>
    <a href="tambah.php" class="button"><b>TAMBAH MAHASISWA</b></a>
    <br/>
    <br/>
    <table border="1"; class="tabel-mahasiswa">
        <tr> 
            <th>Kode Mahasiswa</th>
            <th>Nama Mahasiswa</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Alamat</th>
        </tr> 
        <?php
        include "koneksi.php";
        $no= 1;
        $tugas = mysqli_query($koneksi,"select * from mahasiswa");
        while($d = mysqli_fetch_array($tugas)){
            ?>
            <tr>
                <td><?php echo $d['kode']; ?></td>
                <td><?php echo $d['nama']; ?></td>
                <td><?php echo $d['nim']; ?></td>
                <td><?php echo $d['jurusan']; ?></td>
                <td><?php echo $d['alamat']; ?></td>
                <td>
                    <a href="update.php?kode=<?php echo $d['kode']; ?>"><b>UPDATE</b></a>
                    <a href="delete.php?kode=<?php echo $d['kode']; ?>"><b>DELETE</b></a>
                </td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>