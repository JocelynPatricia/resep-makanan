<?php
include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM resep WHERE id_resep='$id'");
$r = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Detail Resep</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

<style>

body{
    background:#f4f6f9;
}

.detail-card{
    border:none;
    border-radius:20px;
    overflow:hidden;
}

.detail-img{
    width:100%;
    height:250px;
    object-fit:contain;
    background:#f8f9fa;
}

.section-title{
    color:#8B5E3C;
    font-weight:bold;
    margin-top:25px;
}
</style>

</head>

<body>

<div class="container py-5">

<div class="card detail-card shadow-lg">

<img src="../assets/img/<?php echo $r['gambar']; ?>"
class="detail-img">

<div class="card-body p-4">

<h2 class="fw-bold">
<?php echo $r['nama_resep']; ?>
</h2>

<p class="text-muted mb-3">

<i class="bi bi-clock-fill" style="color:#C68642;"></i>

<?php echo $r['waktu']; ?>

</p>

<hr>

<h4 class="section-title">

<i class="bi bi-card-text"></i>

Deskripsi

</h4>

<p>

<?php echo $r['deskripsi']; ?>

</p>

<h4 class="section-title">

<i class="bi bi-basket-fill"></i>

Bahan

</h4>

<ul class="list-group list-group-flush mb-4">

<?php

$bahan = explode(",", $r['bahan']);

foreach($bahan as $b){

?>

<li class="list-group-item">

<i class="bi bi-check-circle-fill" style="color:#C68642;"></i>

<?= trim($b); ?>

</li>

<?php } ?>

</ul>

<h4 class="section-title">

<i class="bi bi-list-check"></i>

Langkah Memasak

</h4>

<ol class="mt-3">

<?php

$langkah = preg_split("/\r\n|\n|\r/", $r['langkah']);

foreach($langkah as $l){

if(trim($l)!=""){

?>

<li class="mb-2">

<?= trim($l); ?>

</li>

<?php

}

}

?>

</ol>

<div class="mt-4 d-flex gap-2">

<a href="tambah_favorit.php?id=<?php echo $r['id_resep']; ?>"
class="btn btn-danger">

<i class="bi bi-heart-fill"></i>

Tambah Favorit

</a>

<a href="resep.php"
class="btn btn-warning"
style="background:#C68642;border:none;color:white;">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>