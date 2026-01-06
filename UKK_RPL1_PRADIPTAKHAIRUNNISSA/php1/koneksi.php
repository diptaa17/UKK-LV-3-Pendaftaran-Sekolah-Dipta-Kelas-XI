<?php

$koneksi = mysqli_connect("localhost", "root", "", "pendaftaran");

if(!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

?>
