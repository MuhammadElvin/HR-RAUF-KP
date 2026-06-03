<?php
$connect = mysqli_connect("localhost", "root", "", "db_sdtq_hrrauf");

if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($connect, "utf8mb4");
?>
