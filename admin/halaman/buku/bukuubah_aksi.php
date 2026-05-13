<?php
    include "../../../koneksi.php"; 

    $idbuku    = $_POST['idbuku'];
    $judul     = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $penerbit  = $_POST['penerbit'];

    $update = mysqli_query($koneksi, "UPDATE tbl_buku SET judul='$judul', pengarang='$pengarang', penerbit='$penerbit' WHERE idbuku='$idbuku'");

    if($update){
        header("location:../../index.php?page=buku");
    } else {
        echo "Gagal Update: " . mysqli_error($koneksi);
    }
?>