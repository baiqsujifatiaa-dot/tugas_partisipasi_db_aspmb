<?php
session_start();

if(isset($_SESSION["login"])){
    header("location: index.php");
}
?>

<!DOCTYPE html>
<html>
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
<head>
    <title>Halaman Login</title>
</head>
<body>
    <h1>Halaman Login</h1>
    <p>Silahkan masukkan username dan password</p>

    <form action="" method="POST">
        <table>
            <tr>
                <td><label for="username">Username</label></td>
                <td>:</td>
                <td><input type="text" name="username" id="username"></td>
            </tr>
            <tr>
                <td><label for="password">Kata Sandi</label></td>
                <td>:</td>
                <td><input type="password" name="password" id="password"></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td>
                    <button type="submit" name="login">Login</button>
                </td>
            </tr>
        </table>
    </form>

    <?php
    // menyisipkan file koneksi
    require('koneksi.php');

    // cek apakah tombol login ditekan dan ambil data username dan password
    if(isset($_POST["login"])){
        $username = $_POST["username"];
        $password = $_POST["password"];

        $cekUser = "SELECT * FROM tbl_user WHERE username = '$username'";
        
        $queryCekUser = mysqli_query($koneksi, $cekUser);
        $hasilCekUser = mysqli_num_rows($queryCekUser);

        // cek apakah user ada atau tidak
        if($hasilCekUser === 1){
            // cek password
            $cekPass = mysqli_fetch_assoc($queryCekUser);
            if(password_verify($password, $cekPass['password'])){
                //set session
                $_SESSION["login"]= true;
                $_SESSION["username"] = $cekPass["username"];
                header("location: index.php");
                exit;
            }
        }
        
        $error = true;

        if(isset($error)){
            echo "<script>
                alert('Maaf... username/password yang anda masukkan salah');
            </script>";
        }
    }
    ?>
</body>
</html>