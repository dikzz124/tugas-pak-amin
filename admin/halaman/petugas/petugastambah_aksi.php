<?php
include "../../../koneksi.php";

if(isset($_POST['tomboltambah'])) {
    $idpetugas   = $_POST['idpetugas'];
    $namapetugas = $_POST['namapetugas'];
    $hp          = $_POST['hp'];
    $username    = $_POST['username'];
    $password    = $_POST['password'];

    $query = mysqli_query($koneksi, "INSERT INTO tbl_petugas
    (idpetugas, namapetugas, hp, username, password, created_at, updated_at)
    VALUES
    ('$idpetugas', '$namapetugas', '$hp', '$username', '$password', NOW(), NOW())");

    if(!$query){
        die("Gagal tambah: " . mysqli_error($koneksi));
    }
}

header("location:../../index.php?page=petugas");
?>