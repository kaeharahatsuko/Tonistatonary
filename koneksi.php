<?php
session_start(); // Wajib ada di baris pertama untuk fitur login/cart

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tonis_stationery";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>