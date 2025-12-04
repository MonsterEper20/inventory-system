<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'database.php';

// Get summary statistics
$products_count = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$customers_count = $conn->query("SELECT COUNT(*) as count FROM customers")->fetch_assoc()['count'];
$categories_count = $conn->query("SELECT COUNT(*) as count FROM categories")->fetch_assoc()['count'];
$orders_count = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$low_stock = $conn->query("SELECT COUNT(*) as count FROM products WHERE quantity < 10")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Inventory System</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 30px 0; }
        .stat-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .stat-card h3 { margin: 0; font-size: 24px; }
        .stat-card p { margin: 10px 0 0 0; font-size: 14px; opacity: 0.9; }
        .stat-card.warning { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .admin-links { display: flex; gap: 10px; flex-wrap: wrap; margin: 20px 0; }
        .admin-links a { display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; }
        .admin-links a:hover { background: #764ba2; }
    </style>
</head>
<body>

<div class="container">
    <nav class="nav">
        <div class="nav-logo"><h1>📊 My Shop - Admin Panel</h1></div>
        <div class="nav-links">
            <a href="admin.php" style="font-weight: bold;">Dashboard</a>
            <a href="index.php">Inventory</a>
            <a href="categories.php">📂 Categories</a>
            <a href="customers.php">👥 Customers</a>
            <a href="orders.php">📦 Orders</a>
        </div>
    </nav>

    <h2>Dashboard Overview</h2>

    <div class="dashboard-grid">
        <a href="index.php" style="text-decoration: none;">
            <div class="stat-card">
                <h3><?php echo $products_count; ?></h3>
                <p>Total Products</p>
            </div>
        </a>
        <a href="categories.php" style="text-decoration: none;">
            <div class="stat-card">
                <h3><?php echo $categories_count; ?></h3>
                <p>Categories</p>
            </div>
        </a>
        <a href="customers.php" style="text-decoration: none;">
            <div class="stat-card">
                <h3><?php echo $customers_count; ?></h3>
                <p>Customers</p>
            </div>
        </a>
        <a href="orders.php" style="text-decoration: none;">
            <div class="stat-card">
                <h3><?php echo $orders_count; ?></h3>
                <p>Total Orders</p>
            </div>
        </a>
        <div class="stat-card warning">
            <h3><?php echo $low_stock; ?></h3>
            <p>⚠️ Low Stock Items</p>
        </div>
    </div>

    <h3>Quick Actions</h3>
    <div class="admin-links">
        <a href="add_product.php">➕ Add New Product</a>
        <a href="add_category.php">➕ Add Category</a>
        <a href="add_customer.php">➕ Add Customer</a>
        <a href="record_order.php">💸 Record Sale</a>
    </div>

</div>

</body>
</html>
