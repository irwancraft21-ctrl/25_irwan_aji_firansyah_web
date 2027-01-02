<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "praktikumdb"; // sesuaikan dengan nama DB di phpMyAdmin

$connect = mysqli_connect($host, $user, $pass, $db);

if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>