<?php

$conn = mysqli_connect(
    "db",
    "root",
    "root",
    "db_office_smart"
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>