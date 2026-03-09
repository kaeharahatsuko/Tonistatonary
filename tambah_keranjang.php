<?php
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'];

// Cek apakah produk sudah ada di keranjang user
$cek_cart = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id'");

if (mysqli_num_rows($cek_cart) > 0) {
    // Jika ada, tambahkan quantity
    mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id = '$user_id' AND product_id = '$product_id'");
} else {
    // Jika belum, masukkan baru
    mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', 1)");
}

header("Location: keranjang.php");
?>