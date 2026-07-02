<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "tokobungaku"
);

if (!$conn) {
    die("Koneksi database gagal.");
}
