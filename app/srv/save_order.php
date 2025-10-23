<?php
header("Content-Type: application/json");

$file = __DIR__ . "/../../onlineOrders/onlineOrders.db";

// Read JSON from client
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// Validate
if (!$data || !isset($data['products']) || !is_array($data['products'])) {
    echo json_encode(["success" => false, "error" => "Invalid or missing data"]);
    exit;
}

// Calculate total
$total = 0;
foreach ($data['products'] as $product) {
    if (isset($product['price']) && isset($product['quantity'])) {
        $total += floatval($product['price']) * intval($product['quantity']);
    }
}
$totalWithVAT = round($total * 1.21, 2);

// Build order
$order = [
    "id" => uniqid("order_"),
    "name" => $data['name'] ?? "",
    "address" => $data['address'] ?? "",
    "email" => $data['email'] ?? "",
    "phone" => $data['phone'] ?? "",
    "products" => $data['products'],
    "total" => $totalWithVAT
];

// Load & save
$orders = [];
if (file_exists($file)) {
    $orders = unserialize(file_get_contents($file));
    if (!is_array($orders)) $orders = [];
}
$orders[] = $order;
file_put_contents($file, serialize($orders));

// Reply
echo json_encode(["success" => true, "total" => $totalWithVAT]);
