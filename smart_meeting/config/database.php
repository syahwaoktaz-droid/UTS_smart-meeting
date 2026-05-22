<?php

$conn = mysqli_connect(
    "db",
    "user_php",
    "password_php",
    "db_office_smart"
);

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>