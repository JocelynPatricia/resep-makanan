<?php
include "../koneksi.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM resep WHERE id_resep='$id'");

header("Location: resep.php");
exit;
?>