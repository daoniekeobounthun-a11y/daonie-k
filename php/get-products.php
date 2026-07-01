<?php
include '../config.php';

// Get all products or filter by category
$category = isset($_GET['category']) ? $_GET['category'] : '';

if ($category && $category != '*') {
    $query = "SELECT * FROM products WHERE category = '$category' ORDER BY id DESC";
} else {
    $query = "SELECT * FROM products ORDER BY id DESC";
}

$result = $conn->query($query);
$products = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

$conn->close();
echo json_encode($products);
?>
