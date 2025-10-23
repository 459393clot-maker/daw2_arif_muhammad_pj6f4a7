<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Invalid request.";
    exit;
}

$orderId = $_POST['orderId'] ?? '';
$file = "../../onlineOrders/onlineOrders.db";

if (!file_exists($file)) {
    echo "Order file not found.";
    exit;
}

$orders = unserialize(file_get_contents($file));

foreach ($orders as $order) {
    if ($order['id'] === $orderId) {
        echo "<h2>Order Details</h2>";
        echo "<p><strong>Name:</strong> {$order['name']}</p>";
        echo "<p><strong>Email:</strong> {$order['email']}</p>";
        echo "<p><strong>Total with VAT:</strong> " . number_format($order['total'], 2) . "€</p>";
        exit;
    }
}
echo "Order not found.";
?>
