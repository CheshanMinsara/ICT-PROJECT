<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); 

require_once 'db_connect.php';

$sql = "SELECT id, name, price, category, image_url FROM products";
$result = $conn->query($sql);

$products = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // Ensure price is a number
        $row['price'] = (float) $row['price'];
        $products[] = $row;
    }
} else if (!$result) {
    // Query failed
    $products = [
        'error' => 'Query failed: ' . $conn->error
    ];
}

echo json_encode($products);

$conn->close();
?>
