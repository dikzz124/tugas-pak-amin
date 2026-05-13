<a href="index.php?page=siswa">Kembali</a><br><br>

<?php
include "../koneksi.php";

$idsiswa = $_GET['idsiswa'];
$data = mysqli_query($koneksi, "SELECT * FROM tbl_siswa WHERE idsiswa='$idsiswa'");
$d = mysqli_fetch_array($data);
?>

<form action="halaman/siswa/siswaubah_aksi.php" method="post">
<table>
    <tr>
        <td>ID</td>
        <td><input type="text" name="idsiswa" value="<?= $d['idsiswa'] ?>" readonly></td>
    </tr>
    <tr>
        <td>NIS</td>
        <td><input type="text" name="nis" value="<?= $d['nis'] ?>"></td>
    </tr>
    <tr>
        <td>Nama</td>
        <td><input type="text" name="namasiswa" value="<?= $d['namasiswa'] ?>"></td>
    </tr>
    <tr>
        <td>Kelas</td>
        <td><input type="text" name="kelas" value="<?= $d['kelas'] ?>"></td>
    </tr>
    <tr>
        <td>Alamat</td>
        <td><input type="text" name="alamat" value="<?= $d['alamat'] ?>"></td>
    </tr>
    <tr>
        <td>HP</td>
        <td><input type="text" name="hp" value="<?= $d['hp'] ?>"></td>
    </tr>
    <tr>
        <td></td>
        <td><input type="submit" value="Ubah"></td>
    </tr>
</table>
</form>