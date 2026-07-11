<?php
include "../koneksi.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM favorit WHERE id_resep='$id'");

header("Location: favorit.php");
exit;