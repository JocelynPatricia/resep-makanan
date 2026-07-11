<?php
include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM resep WHERE id_resep='$id'");
$r = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

$nama = $_POST['nama_resep'];
$waktu = $_POST['waktu'];
$deskripsi = $_POST['deskripsi'];
$bahan = $_POST['bahan'];
$langkah = $_POST['langkah'];

if($_FILES['gambar']['name']!=""){

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp,"../assets/img/".$gambar);

}else{

    $gambar = $r['gambar'];

}

mysqli_query($conn,"UPDATE resep SET

nama_resep='$nama',
waktu='$waktu',
deskripsi='$deskripsi',
bahan='$bahan',
langkah='$langkah',
gambar='$gambar'

WHERE id_resep='$id'");

echo "<script>
alert('Resep berhasil diubah');
location='resep.php';
</script>";

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Resep</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow border-0">

<div class="card-header bg-warning text-dark">

<h3>
<i class="bi bi-pencil-square"></i>
Edit Resep
</h3>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label">Nama Resep</label>
<input
type="text"
name="nama_resep"
class="form-control"
value="<?= $r['nama_resep']; ?>"
required>
</div>

<div class="mb-3">
<label class="form-label">Waktu Memasak</label>
<input
type="text"
name="waktu"
class="form-control"
value="<?= $r['waktu']; ?>"
required>
</div>

<div class="mb-3">
<label class="form-label">Deskripsi</label>
<textarea
name="deskripsi"
rows="3"
class="form-control"
required><?= $r['deskripsi']; ?></textarea>
</div>

<div class="mb-3">
<label class="form-label">Bahan</label>
<textarea
name="bahan"
rows="5"
class="form-control"
required><?= $r['bahan']; ?></textarea>
</div>

<div class="mb-3">
<label class="form-label">Langkah Memasak</label>
<textarea
name="langkah"
rows="6"
class="form-control"
required><?= $r['langkah']; ?></textarea>
</div>
<div class="mb-3">

<label class="form-label">

Gambar Saat Ini

</label>

<br>

<img src="../assets/img/<?php echo $r['gambar']; ?>"
width="180"
class="rounded mb-3">

<input
type="file"
name="gambar"
class="form-control"
accept=".jpg,.jpeg,.png">

<small class="text-muted">
Kosongkan jika tidak ingin mengganti gambar.
</small>

</div>

<button
type="submit"
name="update"
class="btn btn-warning">

<i class="bi bi-save"></i>
Update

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