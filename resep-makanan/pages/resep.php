<?php
include "../koneksi.php";

if(isset($_GET['cari'])){

    $cari = $_GET['cari'];

    $data = mysqli_query($conn,"SELECT * FROM resep
    WHERE nama_resep LIKE '%$cari%'
    ORDER BY id_resep ASC");

}else{

    $data = mysqli_query($conn,"SELECT * FROM resep
    ORDER BY id_resep ASC");

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Data Resep</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container mt-5">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>
<i class="bi bi-journal-text"></i>
Data Resep
</h2>

<a href="tambah.php" class="btn btn-warning"
style="background:#C68642;border:none;color:white;">
<i class="bi bi-plus-circle"></i>
Tambah Resep
</a>

</div>

<form method="GET" class="mb-4">

<div class="input-group">

<input
type="text"
name="cari"
class="form-control"
placeholder="Cari nama resep..."
value="<?php if(isset($_GET['cari'])) echo $_GET['cari']; ?>">

<button class="btn btn-warning"
style="background:#C68642;border:none;color:white;">

<i class="bi bi-search"></i>

Cari

</button>

<a href="resep.php" class="btn btn-secondary">

Reset

</a>

</div>

</form>

<?php

if(mysqli_num_rows($data)==0){

echo "<div class='alert alert-warning'>
<i class='bi bi-exclamation-circle'></i>
Resep tidak ditemukan.
</div>";

}

?>

<table class="table table-bordered table-hover align-middle">
<thead>
<table class="table table-bordered">

<tr>

<th width="50">No</th>

<th width="120">Gambar</th>

<th>Nama Resep</th>

<th width="120">Waktu</th>

<th width="230">Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no = 1;

while($r = mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td>

<img
src="../assets/img/<?php echo $r['gambar']; ?>"
width="100"
height="70"
style="object-fit:cover;border-radius:10px;">

</td>

<td>

<b><?php echo $r['nama_resep']; ?></b>

</td>

<td>

<i class="bi bi-clock"></i>

<?php echo $r['waktu']; ?>

</td>

<td>

<a href="detail.php?id=<?php echo $r['id_resep']; ?>" class="btn btn-info btn-sm">

<i class="bi bi-eye"></i>

Detail

</a>

<a href="edit.php?id=<?php echo $r['id_resep']; ?>" class="btn btn-warning btn-sm">

<i class="bi bi-pencil"></i>

Edit

</a>

<a href="hapus.php?id=<?php echo $r['id_resep']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus resep ini?')">

<i class="bi bi-trash"></i>

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<a href="../index.php" class="btn btn-secondary mt-3">

<i class="bi bi-arrow-left"></i>

Kembali ke Beranda

</a>

<footer class="text-center mt-5 mb-3">

<hr>

<p class="text-muted">

© 2026 Dapur Nusantara | Resep Makanan indonesia

</p>

</footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>