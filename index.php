<DOCTYPE html>
<html>
    <head>
        <title>Perpustakaan | Smk N 1 Sayung</title>
    </head>
    <body>
        <h2><center>Aplikasi Perpustakaan</center></h2>
        <h2><center>SMK N 1 SAYUNG</center></h2>
        <?php
            if(isset($_GET['pesan']))
            {
                if($_GET['pesan']=='gagal')
                {
                    echo "Gagal Login, username atau password salah";
                }
                else
                if($_GET['pesan']=='logout')
                {
                    echo "Anda sudah logout";
                }
                if($_GET['pesan']=='belum_login')
                {
                    echo "Anda harus login dahulu untuk mengakses halaman admin";
                }
            }
        ?>

        <form action="login_aksi.php" name="formlogin" method="post">
            <table align="center">
                <tr>
                    <td>Username</td>
                    <td><input type="text" name="nama" placeholder="Masukan username"></td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td><input type="password" name="katakunci" placeholder="Masukan password"></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" name="tombolLogin" value="Login"></td>
                </tr>
            </table>
        </form>
    </body>
</html>