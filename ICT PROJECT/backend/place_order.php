<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

session_start();
require_once 'db_connect.php';
require_once 'session.php';

// Check if user is logged in
require_login();

// Get the posted data
$data = json_decode(file_get_contents("php://input"));

if (
    !isset($data->customer_name) || 
    !isset($data->total_amount) || 
    !isset($data->items) || 
    empty($data->items)
) {
    http_response_code(400);
    echo json_encode(["message" => "Incomplete data."]);
    exit();
}

$customer_name = $conn->real_escape_string($data->customer_name);
$email = isset($data->email) ? $conn->real_escape_string($data->email) : '';
$phone = isset($data->phone) ? $conn->real_escape_string($data->phone) : '';
$address = isset($data->address) ? $conn->real_escape_string($data->address) : '';
$total_amount = $data->total_amount;

// Get user_id from session (now required)
$user_id = $_SESSION['user_id'];

// Start transaction
$conn->begin_transaction();

try {
    // Insert order with user_id (required)
    $sql_order = "INSERT INTO orders (customer_name, email, phone, address, total_amount, user_id) VALUES ('$customer_name', '$email', '$phone', '$address', '$total_amount', '$user_id')";
    
    if (!$conn->query($sql_order)) {
        throw new Exception("Error creating order: " . $conn->error);
    }
    $order_id = $conn->insert_id;

    // Insert order items
    $sql_item = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql_item);

    foreach ($data->items as $item) {
        $stmt->bind_param("iiid", $order_id, $item->id, $item->quantity, $item->price);
        if (!$stmt->execute()) {
             throw new Exception("Error adding item: " . $stmt->error);
        }
    }

    $conn->commit();
    http_response_code(201);
    echo json_encode(["message" => "Order placed successfully.", "order_id" => $order_id]);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(["message" => "Failed to place order.", "error" => $e->getMessage()]);
}

$conn->close();
?>
