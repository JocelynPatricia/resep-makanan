<?php
include "koneksi.php";

if(isset($_POST['register'])){

$username = $_POST['username'];
$password = $_POST['password'];

$cek = mysqli_query($conn,"SELECT * FROM user WHERE username='$username'");

if(mysqli_num_rows($cek)>0){

echo "<script>
alert('Username sudah digunakan!');
</script>";

}else{

mysqli_query($conn,"INSERT INTO user(username,password)
VALUES('$username','$password')");

echo "<script>
alert('Registrasi berhasil!');
location='login.php';
</script>";

}

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Register Dapur Nusantara</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#FDF8F2;
    font-family:Arial, Helvetica, sans-serif;
}

.register-box{
    width:420px;
    margin:50px auto;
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
    color:#8B5E3C;
    font-weight:bold;
    margin-bottom:5px;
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
    text-decoration:none;
}

a:hover{
    color:#8B5E3C;
    text-decoration:underline;
}

</style>

</head>

<body>

<div class="register-box">

<div class="logo">
<i class="bi bi-person-plus-fill"></i>
</div>

<h2 class="text-center">Register</h2>

<p class="text-center text-muted mb-4">
Buat akun baru
</p>

<form method="POST">

<div class="mb-3">

<label>Username</label>

<input
type="text"
name="username"
class="form-control"
placeholder="Masukkan username"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Masukkan password"
required>

</div>

<button
type="submit"
name="register"
 class="btn btn-warning w-100"
style="background:#C68642;border:none;color:white;">


<i class="bi bi-person-plus-fill"></i>

Daftar

</button>

</form>

<hr>

<p class="text-center">

Sudah punya akun?

<a href="login.php">

Login

</a>

</p>

</div>

</body>
</html>