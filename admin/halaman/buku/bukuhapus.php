<?php
    include "../../../koneksi.php";

    $idbuku = $_GET['idbuku'];

    mysqli_query($koneksi,"DELETE FROM tbl_buku WHERE idbuku='$idbuku'");

    header("location:../../index.php?page=buku");

?>