<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href='style2.css'/>
</head>
<body>
    <h2 style="text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.25);"  >FORUM MAHASISWA </h2>
    <form method="post" action="tambah_aksi.php">
        <fieldset>
                <legend>TAMBAH SISWA</legend><br/>
            <table class="tabel-mahasiswa">
                <tr>
                    <td>Kode Mahasiswa: </td>
                    <td><input type="text" name="kode"></td>
        </tr>
                <tr>
                    <td>Nama Mahasiswa: </td>
                    <td><input type="text" name="nama"></td>
        </tr>
                <tr>
                    <td>NIM           : </td>
                    <td><input type="number" name="nim"></td>
        </tr>
                <tr>
                    <td>Jurusan       : </td>
                    <td><input type="text" name="jurusan"></td>
        </tr>
                <tr>
                    <td>Alamat        : </td>
                    <td><input type="text" name="alamat"></td>
        </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" value="save" class="save"></td>       
        </tr>
            </table>
        </fieldset>
    </form>
</body>
</html>