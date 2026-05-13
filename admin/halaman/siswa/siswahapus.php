<?php
include "../../../koneksi.php";

$idsiswa = $_GET['idsiswa'];

mysqli_query($koneksi, "DELETE FROM tbl_siswa WHERE idsiswa='$idsiswa'");

header("location:../../index.php?page=siswa");
?>