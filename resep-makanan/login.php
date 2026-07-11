<?php
session_start();
include "koneksi.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password'");

    if(mysqli_num_rows($cek) > 0){

        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;

        header("Location: index.php");
        exit;

    }else{

        $error = "Username atau Password salah!";

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login Dapur Nusantara</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#FDF8F2;
    font-family:Arial, Helvetica, sans-serif;
}

.login-box{
    width:380px;
    margin:80px auto;
    background:#fff;
    padding:35px;
    border-radius:20px;
    border:1px solid #E5D3B3;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
}

.logo{
    text-align:center;
    font-size:55px;
    color:#C68642;
}

h2{
    text-align:center;
    margin-bottom:5px;
    color:#8B5E3C;
    font-weight:bold;
}

p{
    text-align:center;
    color:#8B5E3C;
    margin-bottom:25px;
}

.form-control{
    border-radius:10px;
}

.form-control:focus{
    border-color:#C68642;
    box-shadow:0 0 0 .2rem rgba(198,134,66,.25);
}

.btn-warning{
    background:#C68642 !important;
    border:none !important;
    color:white !important;
}

.btn-warning:hover{
    background:#A86F36 !important;
}

a{
    color:#C68642;
}

a:hover{
    color:#8B5E3C;
}

</style>
</head>

<body>

<div class="login-box">

<div class="logo">
<i class="bi bi-egg-fried"></i>
</div>

<h2>Dapur Nusantara</h2>

<p>Silakan login terlebih dahulu</p>

<?php if(isset($error)){ ?>

<div class="alert alert-danger">
<?= $error; ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Username
</label>

<input
type="text"
name="username"
class="form-control"
placeholder="Masukkan username"
required>

</div>

<div class="mb-3">

<label class="form-label">
Password
</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Masukkan password"
required>

</div>

<button type="submit" name="login"  class="btn btn-warning w-100"
style="background:#C68642;border:none;color:white;">

<i class="bi bi-box-arrow-in-right"></i>

Login

</button>

</form>
<hr>

<p class="text-center">

Belum punya akun?

<a href="register.php">

Daftar di sini

</a>

</p>
</div>

</body>
</html>