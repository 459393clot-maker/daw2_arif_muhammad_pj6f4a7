<?php
// File path to the orders database
$file = "../../onlineOrders/onlineOrders.db";

// Start HTML output
echo "<!DOCTYPE html>";
echo "<html lang='en'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>View All Orders - Artesania</title>";
echo "<style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #007BFF;
        }
        a:hover {
            text-decoration: underline;
        }
      </style>";
echo "</head>";
echo "<body>";
echo "<h2>All Orders - Artesania</h2>";

// Check if file exists
if (!file_exists($file)) {
    echo "<p><strong>No orders found.</strong></p>";
    echo "<a href='../cli/menu.html'>Back to Menu</a>";
    echo "</body></html>";
    exit;
}

// Get the content and unserialize
$content = file_get_contents($file);
$orders = unserialize($content);

// Check if we have valid data
if (!$orders || !is_array($orders)) {
    echo "<p><strong>Order data is corrupted or empty.</strong></p>";
    echo "<a href='../cli/menu.html'>Back to Menu</a>";
    echo "</body></html>";
    exit;
}

// Output table of orders
echo "<table>";
echo "<tr>
        <th>Order ID</th>
        <th>Client Name</th>
        <th>Address</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Products</th>
        <th>Total (with VAT)</th>
      </tr>";

foreach ($orders as $order) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($order['id']) . "</td>";
    echo "<td>" . htmlspecialchars($order['name']) . "</td>";
    echo "<td>" . htmlspecialchars($order['address']) . "</td>";
    echo "<td>" . htmlspecialchars($order['email']) . "</td>";
    echo "<td>" . htmlspecialchars($order['phone']) . "</td>";

    // Products list
    echo "<td>";
    if (isset($order['products']) && is_array($order['products'])) {
        echo "<ul>";
        foreach ($order['products'] as $productName => $details) {
            echo "<li>" . htmlspecialchars($productName) . " - Qty: " . htmlspecialchars($details['quantity']) . " - Price: " . htmlspecialchars($details['price']) . "€</li>";
        }
        echo "</ul>";
    } else {
        echo "No products listed";
    }
    echo "</td>";

    echo "<td>" . number_format($order['total'], 2) . "€</td>";
    echo "</tr>";
}
echo "</table>";

// Navigation
echo "<a href='../cli/menu.html'>Back to Menu</a>";
echo "</body></html>";
?>
