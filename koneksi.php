<?php
$koneksi = mysqli_connect("localhost", "root", "", "ujian_sas");

if (!$koneksi) {
    die("gagal: " . mysqli_connect_error());
}
?>