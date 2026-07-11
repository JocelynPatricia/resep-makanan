<?php
include "../koneksi.php";

$data = mysqli_query($conn, "
SELECT favorit.id_favorit, resep.*
FROM favorit
JOIN resep ON favorit.id_resep = resep.id_resep
ORDER BY favorit.id_favorit DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Resep Favorit</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container mt-5">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>
<i class="bi bi-heart-fill text-danger"></i>
Resep Favorit
</h2>

<a href="../index.php" class="btn btn-warning"
style="background:#C68642;border:none;color:white;">
<i class="bi bi-house-door-fill"></i>
Beranda
</a>

</div>

<div class="row">

<?php if(mysqli_num_rows($data) > 0){ ?>

<?php while($r = mysqli_fetch_assoc($data)){ ?>

<div class="col-md-4 mb-4">

<div class="card shadow-sm h-100">

<img src="../assets/img/<?php echo $r['gambar']; ?>"
class="card-img-top"
style="height:220px; object-fit:cover;">

<div class="card-body">

<h5><?php echo $r['nama_resep']; ?></h5>

<p class="text-muted">
<i class="bi bi-clock"></i>
<?php echo $r['waktu']; ?>
</p>

<p>
<?php echo substr($r['deskripsi'],0,80); ?>...
</p>

<div class="d-grid gap-2">

<a href="detail.php?id=<?php echo $r['id_resep']; ?>"
class="btn btn-warning"
style="background:#C68642;border:none;color:white;">

<i class="bi bi-eye"></i>
Lihat Detail

</a>

<a href="hapus_favorit.php?id=<?php echo $r['id_resep']; ?>"
class="btn btn-danger"
onclick="return confirm('Hapus dari favorit?')">

<i class="bi bi-heartbreak-fill"></i>

Hapus Favorit

</a>

</div>

</div>

</div>

</div>

<?php } ?>

<?php } else { ?>

<div class="alert alert-warning text-center">

<i class="bi bi-heart"></i>

Belum ada resep favorit.

</div>

<?php } ?>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<footer class="text-center mt-5 mb-3 text-muted">

<hr>

© 2026 Dapur Nusantara | Resep Makanan Indonesia

</footer>
</body>
</html>