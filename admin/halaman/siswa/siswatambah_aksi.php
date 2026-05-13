<?php
include "../../../koneksi.php";

if(isset($_POST['tomboltambah'])){

    $idsiswa = $_POST['idsiswa'];
    $nis = $_POST['nis'];
    $nama = $_POST['namasiswa'];
    $kelas = $_POST['kelas'];
    $alamat = $_POST['alamat'];
    $hp = $_POST['hp'];

    mysqli_query($koneksi, "INSERT INTO tbl_siswa 
    (idsiswa, nis, namasiswa, kelas, alamat, hp, created_at, updated_at)
    VALUES
    ('$idsiswa','$nis','$nama','$kelas','$alamat','$hp', NOW(), NOW())");
}

header("location:../../index.php?page=siswa");
?>