<?php
$host     = "localhost";
$username = "root";
$pass     = "";
$database = "ngawi";

$mysqli = new mysqli($host, $username, $pass, $database);

if (mysqli_connect_errno()) {
    echo "Koneksi gagal, Anda tidak bisa terhubung dengan database";
    exit;
}
