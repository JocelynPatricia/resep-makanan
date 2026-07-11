<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include "koneksi.php";

// Total resep
$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM resep"));

// Total favorit
$favorit = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM favorit"));

// Resep baru (sementara sama dengan total resep)
$baru = $total;

// Ambil 5 resep
if(isset($_GET['cari'])){

    $cari = $_GET['cari'];

    $resep = mysqli_query($conn,
    "SELECT * FROM resep
    WHERE nama_resep LIKE '%$cari%'
    ORDER BY id_resep DESC");

}else{

    $resep = mysqli_query($conn,
    "SELECT * FROM resep
    ORDER BY id_resep DESC LIMIT 6");

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dapur Nusantara</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="sidebar">

<h3 class="logo fw-bold">
    <i class="bi bi-egg-fried"></i>
    Dapur Nusantara
</h3>

<p style="color:#8B5E3C;" class="mb-4">
    Aneka Resep Masakan Indonesia
</p>

<div class="card border-0 shadow-sm mb-4">

    <div class="card-body text-center">

        <i class="bi bi-person-circle" style="font-size:65px;color:#C68642;"></i>
        <h6 class="mt-3 fw-bold text-dark">
            Selamat Datang,
        </h6>

        <h5 class="fw-bold" style="color:#8B5E3C;">
            <?= ucfirst($_SESSION['username']); ?>
        </h5>

        <small class="text-muted">
            Administrator
        </small>

    </div>

</div>
<ul>

<li class="active">
<a href="index.php">
<i class="bi bi-house-door-fill"></i>
Beranda
</a>
</li>

<li>
<a href="pages/resep.php">
<i class="bi bi-journal-text"></i>
Data Resep
</a>
</li>

<li>
<a href="pages/favorit.php">
<i class="bi bi-heart-fill"></i>
Favorit
</a>
</li>

<li>
<a href="pages/tentang.php">
<i class="bi bi-info-circle-fill"></i>
Tentang Kami
</a>
</li>

</ul>

<a href="logout.php" class="btn btn-warning w-100 mt-4 text-white">
Logout
</a>

</div>

<div class="main">



<div id="sliderResep"
     class="carousel slide mb-4"
     data-bs-ride="carousel"
     data-bs-interval="3000"
     data-bs-pause="false"
     data-bs-wrap="true">
     
<div class="carousel-inner rounded-4 shadow">

<div class="carousel-item active">

<img src="assets/img/banner1.jpg"
class="d-block w-100"
style="height: 320px;px; object-fit:cover;">

<div class="carousel-caption">

<h2>Selamat Datang di Dapur Nusantara</h2>

<p>
Temukan berbagai resep masakan khas Indonesia yang mudah dibuat di rumah.
</p>

<a href="pages/resep.php"class="btn btn-warning"
style="background:#C68642;border:none;color:white;">

<i class="bi bi-journal-richtext"></i>

Lihat Semua Resep

</a>

</div>

</div>

<div class="carousel-item">

<img src="assets/img/banner2.jpg"
class="d-block w-100"
style="height: 320px;px; object-fit:cover;">

<div class="carousel-caption">

<h2>10 Resep Pilihan</h2>

<p>
Lengkap dengan bahan dan langkah memasak.
</p>

</div>

</div>

<div class="carousel-item">

<img src="assets/img/banner3.jpg"
class="d-block w-100"
style="height: 320px;px; object-fit:cover;">

<div class="carousel-caption">

<h2>Masak Jadi Lebih Mudah</h2>

<p>
Cari resep favoritmu sekarang juga.
</p>

</div>

</div>

</div>

<button class="carousel-control-prev"
type="button"
data-bs-target="#sliderResep"
data-bs-slide="prev">

<span class="carousel-control-prev-icon"></span>

</button>

<button class="carousel-control-next"
type="button"
data-bs-target="#sliderResep"
data-bs-slide="next">

<span class="carousel-control-next-icon"></span>

</button>

</div>

<div class="row mt-4">

<div class="col-md-4">

<div class="stat">

<div>

<h2><?= $total ?></h2>

<p>Total Resep</p>

</div>

<i class="bi bi-book-fill"></i>

</div>

</div>

<div class="col-md-4">

<div class="stat">

<div>

<h2><?= $favorit ?></h2>

<p>Favorit</p>

</div>

<i class="bi bi-heart-fill"></i>

</div>

</div>

<div class="col-md-4">

<div class="stat">

<div>

<h2><?= $baru ?></h2>

<p>Resep Baru</p>

</div>

<i class="bi bi-star-fill"></i>

</div>

</div>

</div>

<div class="d-flex justify-content-between mt-5 mb-3">

<form method="GET" class="mb-4">

<div class="input-group">

<input
type="text"
name="cari"
class="form-control"
placeholder="Cari resep..."

value="<?php if(isset($_GET['cari'])) echo $_GET['cari']; ?>">

<button class="btn btn-warning"
style="background:#C68642;border:none;color:white;">

<i class="bi bi-search"></i>

Cari

</button>

</div>

</form>

<h3>Resep Terbaru</h3>

<a href="pages/resep.php" class="btn btn-warning"
style="background:#C68642;border:none;color:white;">
Lihat Semua
</a>

</div>

<div class="row">

<?php while($r = mysqli_fetch_assoc($resep)){ ?>

<div class="col-md-4 mb-4">

<div class="card recipe h-100">

<img src="assets/img/<?php echo $r['gambar']; ?>" class="card-img-top">

<div class="card-body">
<span class="badge bg-danger mb-2">
🔥 Populer
</span>
<h5 class="fw-bold">
<?php echo $r['nama_resep']; ?>
</h5>

<p class="text-muted mb-2">
<i class="bi bi-clock"></i>
<?php echo $r['waktu']; ?>
</p>

<div class="mb-2 text-warning">
⭐⭐⭐⭐⭐
</div>

<p>
<?php echo substr($r['deskripsi'],0,70); ?>...
</p>

<a href="pages/detail.php?id=<?php echo $r['id_resep']; ?>"
class="btn btn-warning"
style="background:#C68642;border:none;color:white;">

<i class="bi bi-eye"></i>

Lihat Detail

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<footer class="text-center mt-5 py-4">

<hr>

<p class="text-muted mb-0">

© 2026 Dapur Nusantara | Resep Masakan Indonesia
</p>

</footer>
</body>
</html>