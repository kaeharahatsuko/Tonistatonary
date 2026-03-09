<?php
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT count(*) as total FROM products");
$row = mysqli_fetch_assoc($result);
echo "Total products: " . $row['total'] . "\n";

$result = mysqli_query($conn, "SELECT name FROM products");
while($row = mysqli_fetch_assoc($result)) {
    echo "- " . $row['name'] . "\n";
}
?>
