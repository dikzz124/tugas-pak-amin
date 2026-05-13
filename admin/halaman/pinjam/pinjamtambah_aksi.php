<?php
    include "../../../koneksi.php";

    if(isset($_POST['tomboltambah'])) {
        $idbuku = $_POST['idbuku'];
        $judul = $_POST['judul'];
        $pengarang = $_POST['pengarang'];
        $penerbit = $_POST['penerbit'];

       mysqli_query($koneksi, "insert into tbl_buku 
(idbuku, judul, pengarang, penerbit, created_at, updated_at)
values 
('$idbuku', '$judul', '$pengarang', '$penerbit', NOW(), NOW())");

    }

    header("location:../../index.php?page=buku");
?>    