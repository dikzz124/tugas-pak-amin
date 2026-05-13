<?php
    session_start();

    include "koneksi.php";
      
    $username = $_POST['nama'];
    $password = $_POST['katakunci'];

    $ambildata = mysqli_query ($koneksi, "SELECT * from tbl_petugas WHERE username='$username' and password='$password'");

    $cek = mysqli_num_rows($ambildata);
    if($cek>0) {
        $_SESSION['$username'] = $username;
        $_SESSION['status'] = 'login';
        header("location:admin/index.php");
    } else {
        header("location:index.php?pesan=gagal");
    }
?>