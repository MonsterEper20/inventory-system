<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'database.php';

$order_id = (int)$_GET['id'];
$order_result = $conn->query("
    SELECT o.*, c.name as customer_name, c.email, c.phone 
    FROM orders o 
    LEFT JOIN customers c ON o.customer_id = c.id 
    WHERE o.id = $order_id
");
$order = $order_result->fetch_assoc();

if (!$order) {
    header("Location: orders.php");
    exit();
}

// Get order items
$items_result = $conn->query("
    SELECT oi.*, p.name as product_name, c.name as category_name 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE oi.order_id = $order_id
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Order #<?php echo $order_id; ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .order-details { background: #f9f9f9; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .order-details p { margin: 10px 0; }
    </style>
</head>
<body>

<div class="container">
    <nav class="nav">
        <div class="nav-logo"><h1>My Shop</h1></div>
        <div class="nav-links">
            <a href="admin.php">Dashboard</a>
            <a href="orders.php">Orders</a>
        </div>
    </nav>

    <div class="form-container">
        <h2>Order #<?php echo $order_id; ?> Details</h2>
        <a href="orders.php">← Back to Orders</a>

        <div class="order-details">
            <h3>Order Information</h3>
            <p><strong>Order ID:</strong> #<?php echo $order['id']; ?></p>
            <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['customer_name'] ?? 'N/A'); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email'] ?? 'N/A'); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone'] ?? 'N/A'); ?></p>
            <p><strong>Order Date:</strong> <?php echo $order['order_date']; ?></p>
            <p><strong>Status:</strong> <span style="color: <?php echo ($order['status'] == 'completed') ? 'green' : 'orange'; ?>; font-weight: bold;"><?php echo ucfirst($order['status']); ?></span></p>
        </div>

        <h3>Order Items</h3>
        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%;">
            <thead>
                <tr style="background-color: #f0f0f0;">
                    <th>Product</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $subtotal = 0;
                if ($items_result->num_rows > 0) {
                    while ($item = $items_result->fetch_assoc()) {
                        $item_total = $item['quantity'] * $item['unit_price'];
                        $subtotal += $item_total;
                        echo "<tr>
                            <td>" . htmlspecialchars($item['product_name']) . "</td>
                            <td>" . htmlspecialchars($item['category_name'] ?? 'Uncategorized') . "</td>
                            <td>" . $item['quantity'] . "</td>
                            <td>₱ " . number_format($item['unit_price'], 2) . "</td>
                            <td>₱ " . number_format($item_total, 2) . "</td>
                        </tr>";
                    }
                }
                ?>
            </tbody>
        </table>

        <h3 style="text-align: right; margin-top: 20px;">
            Total: <span style="color: #667eea; font-size: 24px;">₱ <?php echo number_format($order['total_amount'] ?? $subtotal, 2); ?></span>
        </h3>
    </div>
</div>

</body>
</html>
