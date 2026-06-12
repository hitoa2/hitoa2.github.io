<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_antrian_puskesmas"
);

if(!$conn){
    die("Koneksi database gagal");
}
?>