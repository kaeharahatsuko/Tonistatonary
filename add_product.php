<?php
include 'koneksi.php';

$name = "Sticky Notes Pastel 3x3";
$price = 15000;
$image_url = "https://images.unsplash.com/photo-1586075010923-2dd45eeed858?q=80&w=870&auto=format&fit=crop";
$category_label = "Kertas";
$badge_text = "BEST SELLER";
$badge_color = "bg-yellow-500";

$query = "INSERT INTO products (name, price, image_url, category_label, badge_text, badge_color) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "sissss", $name, $price, $image_url, $category_label, $badge_text, $badge_color);

if (mysqli_stmt_execute($stmt)) {
    echo "Product added successfully!";
} else {
    echo "Error adding product: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
