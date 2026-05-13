<?php
include "../../../koneksi.php";

$idsiswa = $_POST['idsiswa'];
$nis = $_POST['nis'];
$nama = $_POST['namasiswa'];
$kelas = $_POST['kelas'];
$alamat = $_POST['alamat'];
$hp = $_POST['hp'];

$update = mysqli_query($koneksi, "UPDATE tbl_siswa SET 
nis='$nis',
namasiswa='$nama',
kelas='$kelas',
alamat='$alamat',
hp='$hp',
updated_at=NOW()
WHERE idsiswa='$idsiswa'");

if($update){
    header("location:../../index.php?page=siswa");
}else{
    echo "Gagal update: ".mysqli_error($koneksi);
}
?>