<?php
include "../koneksi.php";

$id = $_GET['id'];

// Cek apakah sudah ada di favorit
$cek = mysqli_query($conn, "SELECT * FROM favorit WHERE id_resep='$id'");

if(mysqli_num_rows($cek)==0){

    mysqli_query($conn, "INSERT INTO favorit(id_resep)
    VALUES('$id')");

}

header("Location: favorit.php");
exit;
?>