<?php
include "../koneksi.php";

if(isset($_POST['simpan'])){

$nama = $_POST['nama_resep'];
$waktu = $_POST['waktu'];
$deskripsi = $_POST['deskripsi'];
$bahan = $_POST['bahan'];
$langkah = $_POST['langkah'];

$gambar = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

$ekstensi = strtolower(pathinfo($gambar, PATHINFO_EXTENSION));

if($ekstensi!="jpg" && $ekstensi!="jpeg" && $ekstensi!="png"){

echo "<script>
alert('File harus berupa JPG, JPEG atau PNG!');
history.back();
</script>";

exit;

}

move_uploaded_file($tmp,"../assets/img/".$gambar);

mysqli_query($conn,"INSERT INTO resep
(nama_resep,waktu,deskripsi,bahan,langkah,gambar)
VALUES
('$nama',
'$waktu',
'$deskripsi',
'$bahan',
'$langkah',
'$gambar')");

echo "<script>
alert('Resep berhasil ditambahkan');
location='resep.php';
</script>";

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Tambah Resep</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow border-0">

<div class="card-header text-white"
     style="background:#C68642;">

<h3>
<i class="bi bi-plus-circle"></i>
Tambah Resep
</h3>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label class="form-label">
Nama Resep
</label>

<input
type="text"
name="nama_resep"
class="form-control"
placeholder="Masukkan nama resep"
required>

</div>

<div class="mb-3">

<label class="form-label">
Waktu Memasak
</label>

<input
type="text"
name="waktu"
class="form-control"
placeholder="Contoh: 30 Menit"
required>

</div>

<div class="mb-3">

<label class="form-label">
Deskripsi
</label>

<textarea
name="deskripsi"
rows="3"
class="form-control"
required></textarea>

</div>

<div class="mb-3">

<label class="form-label">
Bahan
</label>

<textarea
name="bahan"
rows="5"
class="form-control"
required></textarea>

</div>

<div class="mb-3">

<label class="form-label">
Langkah Memasak
</label>

<textarea
name="langkah"
rows="6"
class="form-control"
required></textarea>

</div>

<div class="mb-3">

<label class="form-label">
Gambar Resep
</label>

<input
type="file"
name="gambar"
class="form-control"
accept=".jpg,.jpeg,.png"
required>

</div>

<button
type="submit"
name="simpan"
class="btn btn-warning"
style="background:#C68642;border:none;color:white;">
<i class="bi bi-save"></i>

Simpan

</button>

<a href="resep.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

</form>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>