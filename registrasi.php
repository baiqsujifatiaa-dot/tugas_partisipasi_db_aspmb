<!DOCTYPE html>
<html>
<head>
    <title>Halaman Registrasi</title>
</head>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penerimaan Siswa Baru</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
    <div class="container-fluid">
    <a class="navbar-brand" href="#">ASPMB</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="buat_akun.php">Buat Akun</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="login.php">Login</a>
      </div>
  </div>
</nav>
<body>
    <h1>Halaman Registrasi Pengelola</h1>
    <p>Silahkan isi form berikut</p>
    
    <form action="" method="post">
        <table>
            <tr>
                <td><label for="username">Username</label></td>
                <td>:</td>
                <td><input type="text" name="username" id="username"></td>
            </tr>
            <tr>
                <td><label for="password">Kata sandi</label></td>
                <td>:</td>
                <td><input type="password" name="password" id="password"></td>
            </tr>
            <tr>
                <td><label for="confirm_password">Konfirmasi Kata sandi</label></td>
                <td>:</td>
                <td><input type="password" name="confirm" id="confirm_password"></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td>
                    <button type="submit" name="register">Registrasi</button>
                    <button type="button" onclick="document.location.href='index.php'">Batal</button>
                </td>
            </tr>
        </table>
    </form>

    <?php
    // menyisipkan file koneks.php
    require('koneksi.php');

    if(isset($_POST["register"])){
        $username = stripslashes($_POST["username"]);
        $password = mysqli_real_escape_string($koneksi, $_POST["password"]);
        $confirm = mysqli_real_escape_string($koneksi, $_POST["confirm"]);

        // cek username sudah ada atau belum
        $hasilCek = mysqli_query($koneksi, "SELECT username FROM tbl_user WHERE username = '$username'");

        if(mysqli_fetch_assoc($hasilCek)){
            echo "<script>
                alert('Username sudah terdaftar');
            </script>";
        } else {
            // cek kesesuaian password
            if($password !== $confirm){
                echo "<script>
                    alert('Konfirmasi Password tidak sesuai');
                </script>";
            } else {
                // enkripsi password
                $password = password_hash($password, PASSWORD_DEFAULT);

                // tambahkan akun pengguna ke tabel tbl_user
                $hasilTambahkan = mysqli_query($koneksi, "INSERT INTO tbl_user VALUES ('', '$username', '$password')");

                if($hasilTambahkan && mysqli_affected_rows($koneksi) > 0){
                    echo "<script>
                        alert('Akun berhasil didaftarkan');
                        document.location.href = 'login.php';
                    </script>";
                } else {
                    echo "Gagal menambahkan : " . mysqli_error($koneksi);
                }
            }
        }
    }
    ?>
</body>
</html>