<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPDATE DATA</title>
    <link rel="stylesheet" href='style.css'/>
</head>
<body>

    <h2>UPDATE DATA MAHASISWA</h2>
    <br/>
    <a href="index.php" class="kembali">KEMBALI</a>
    <br/>
    <br/>

    <?php
    include 'koneksi.php';
    $kode = $_GET['kode'];
    $tugas = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE kode='$kode'");
    while($d = mysqli_fetch_array($tugas)){
        ?>
        <form method="post" action="ubah.php">
        <fieldset>
                <legend>EDIT SISWA</legend><br/>
            <table>
                <tr>
                    <td>Kode Mahasiswa: </td>
                    <td>
                        <input type='hidden' name="kode" value="<?php echo $d['kode'];?>">
                        <input type="text" name="kode" value="<?php echo $d['kode'];?>"></td>
        </tr>
                <tr>
                    <td>Nama Mahasiswa: </td>
                    <td><input type="text" name="nama" value="<?php echo $d['nama'];?>"></td>
        </tr>
                <tr>
                    <td>NIM           : </td>
                    <td><input type="number" name="nim" value="<?php echo $d['nim'];?>"></td>
        </tr>
                <tr>
                    <td>Jurusan       : </td>
                    <td><input type="text" name="jurusan" value="<?php echo $d['jurusan'];?>"></td>
        </tr>
                <tr>
                    <td>Alamat        : </td>
                    <td><input type="text" name="alamat" value="<?php echo $d['alamat'];?>"><td>
        </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" value="SIMPAN" class="save"></td>
                    <input type='hidden' name="kode" value="<?php echo $d['kode'];?>">      
        </tr>
            </table>
        </fieldset>
    </form>
        <?php
        
    }
    ?>

    
    
</body>
</html>