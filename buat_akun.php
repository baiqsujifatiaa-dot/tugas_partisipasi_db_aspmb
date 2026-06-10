<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penerimaan Siswa Baru</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <nav class="navbar bg-primary" data-bs-theme="dark">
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
          <a class="nav-link active" aria-current="page" href="registrasi.php">Registrasi</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="login.php">Login</a>
        </li>
    </div>
  </div>
</nav>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

<h2>Formulir Pembuatan Akun</h2>

<div>
    <form action="">

        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username"><br>

        <label for="password">Kata Sandi:</label><br>
        <input type="password" id="password" name="password"><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email"><br><br>

        <input type="submit" value="Buat Akun" name="buatakun"><br>

    </form>
</div>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlvwwx9Hj091cYn3nv7wiPVLz7YWJrWVcXK/BmnVDxMdD2scQbTiXrI"
        crossorigin="anonymous"></script>

</body>
</html>
</html>