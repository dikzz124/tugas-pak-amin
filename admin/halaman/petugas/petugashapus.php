<?php
include "../../../koneksi.php";

$idpetugas = $_GET['idpetugas'];

mysqli_query($koneksi, "DELETE FROM tbl_petugas WHERE idpetugas='$idpetugas'");

header("location:../../index.php?page=petugas");
?>