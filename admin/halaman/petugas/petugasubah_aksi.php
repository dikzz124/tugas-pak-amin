<?php
include "../../../koneksi.php";

$idpetugas   = $_POST['idpetugas'];
$namapetugas = $_POST['namapetugas'];
$hp          = $_POST['hp'];
$username    = $_POST['username'];
$password    = $_POST['password'];

$update = mysqli_query($koneksi, "UPDATE tbl_petugas SET
    namapetugas='$namapetugas',
    hp='$hp',
    username='$username',
    password='$password'
WHERE idpetugas='$idpetugas'");

if($update){
    header("location:../../index.php?page=petugas");
} else {
    echo "Gagal: " . mysqli_error($koneksi);
}
?>