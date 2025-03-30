<?php
include('connect.php'); // Ensure this connects to your MySQL database

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || empty($data['cart']) || empty($data['totalAmount']) || empty($data['address']) || empty($data['deliveryOption']) || empty($data['paymentMethod'])) {
    echo json_encode(["status" => "error", "message" => "Invalid order data"]);
    exit;
}

$items = json_encode($data['cart']);
$totalAmount = $data['totalAmount'];
$deliveryAddress = $data['address'];
$deliveryOption = $data['deliveryOption'];
$paymentMethod = $data['paymentMethod'];

$sql = "INSERT INTO orders (items, total_amount, delivery_address, delivery_option, payment_method) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sisss", $items, $totalAmount, $deliveryAddress, $deliveryOption, $paymentMethod);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Order placed successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to place order"]);
}

$stmt->close();
$conn->close();
?>
