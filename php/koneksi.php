<?php

$conn = mysqli_connect("localhost", "root", "", "db_pertemuan12");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>