<a href="index.php?page=petugas">Kembali</a>
<br><br>

<?php
include "../koneksi.php";

$idpetugas = $_GET['idpetugas'];
$data = mysqli_query($koneksi, "SELECT * FROM tbl_petugas WHERE idpetugas='$idpetugas'");

while($d = mysqli_fetch_array($data)){
?>

<form action="halaman/petugas/petugasubah_aksi.php" method="post">
<table>
    <tr>
        <td>ID</td>
        <td><input type="text" name="idpetugas" value="<?= $d['idpetugas'] ?>"></td>
    </tr>
    <tr>
        <td>Nama</td>
        <td><input type="text" name="namapetugas" value="<?= $d['namapetugas'] ?>"></td>
    </tr>
    <tr>
        <td>HP</td>
        <td><input type="text" name="hp" value="<?= $d['hp'] ?>"></td>
    </tr>
    <tr>
        <td>Username</td>
        <td><input type="text" name="username" value="<?= $d['username'] ?>"></td>
    </tr>
    <tr>
        <td>Password</td>
        <td><input type="text" name="password" value="<?= $d['password'] ?>"></td>
    </tr>
    <tr>
        <td></td>
        <td><input type="submit" value="Ubah"></td>
    </tr>
</table>
</form>

<?php } ?>