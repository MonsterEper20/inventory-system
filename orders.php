<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'database.php';

// Handle delete
if (isset($_POST['delete_order'])) {
    $order_id = (int)$_POST['order_id'];
    $conn->query("DELETE FROM orders WHERE id = $order_id");
    header("Location: orders.php");
    exit();
}

// Get all orders with customer info
$result = $conn->query("
    SELECT o.id, o.customer_id, c.name as customer_name, o.order_date, o.total_amount, o.status 
    FROM orders o 
    LEFT JOIN customers c ON o.customer_id = c.id 
    ORDER BY o.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - Inventory System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <nav class="nav">
        <div class="nav-logo"><h1>My Shop</h1></div>
        <div class="nav-links">
            <a href="admin.php">Dashboard</a>
            <a href="index.php">Inventory</a>
            <a href="categories.php">📂 Categories</a>
            <a href="customers.php">👥 Customers</a>
            <a href="orders.php" style="font-weight: bold;">📦 Orders</a>
        </div>
    </nav>

    <div class="form-container">
        <h2>Order Management</h2>
        <a href="admin.php">← Back to Dashboard</a>
        <a href="record_order.php" style="margin-left: 10px;"><button>➕ Create New Order</button></a>
        
        <h3>All Orders</h3>
        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; margin-top: 20px;">
            <thead>
                <tr style="background-color: #f0f0f0;">
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Order Date</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $status_color = ($row['status'] == 'completed') ? 'green' : 'orange';
                        echo "<tr>
                            <td>#" . $row['id'] . "</td>
                            <td>" . htmlspecialchars($row['customer_name'] ?? 'N/A') . "</td>
                            <td>" . $row['order_date'] . "</td>
                            <td>₱ " . number_format($row['total_amount'] ?? 0, 2) . "</td>
                            <td><span style='color: $status_color; font-weight: bold;'>" . ucfirst($row['status']) . "</span></td>
                            <td>
                                <a href='view_order.php?id=" . $row['id'] . "'>View</a> | 
                                <form method='post' style='display:inline;' onsubmit='return confirm(\"Delete this order?\");'>
                                    <input type='hidden' name='order_id' value='" . $row['id'] . "'>
                                    <button type='submit' name='delete_order' style='background:none; border:none; color:red; cursor:pointer; text-decoration:underline;'>Delete</button>
                                </form>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center;'>No orders found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
