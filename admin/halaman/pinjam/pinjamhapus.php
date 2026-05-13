<?php
    include "../../koneksi.php";

    $idbuku = $_GET['idbuku'];

    mysqli_query($koneksi,"DELETE from tbl_buku where idbuku='$idbuku'");

    header("location:../index.php?page=buku");

?>