<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'database.php';

// Handle delete
if (isset($_POST['delete_customer'])) {
    $customer_id = (int)$_POST['customer_id'];
    $conn->query("DELETE FROM customers WHERE id = $customer_id");
    header("Location: customers.php");
    exit();
}

// Get all customers
$result = $conn->query("SELECT * FROM customers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers - Inventory System</title>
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
            <a href="customers.php" style="font-weight: bold;">👥 Customers</a>
            <a href="orders.php">📦 Orders</a>
        </div>
    </nav>

    <div class="form-container">
        <h2>Customer Management</h2>
        <a href="admin.php">← Back to Dashboard</a>
        <a href="add_customer.php" style="margin-left: 10px;"><button>➕ Add New Customer</button></a>
        
        <h3>All Customers</h3>
        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; margin-top: 20px;">
            <thead>
                <tr style="background-color: #f0f0f0;">
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>" . $row['id'] . "</td>
                            <td>" . htmlspecialchars($row['name']) . "</td>
                            <td>" . htmlspecialchars($row['email'] ?? '-') . "</td>
                            <td>" . htmlspecialchars($row['phone'] ?? '-') . "</td>
                            <td>" . htmlspecialchars(substr($row['address'] ?? '', 0, 30)) . "</td>
                            <td>" . $row['created_at'] . "</td>
                            <td>
                                <a href='edit_customer.php?id=" . $row['id'] . "'>Edit</a> | 
                                <form method='post' style='display:inline;' onsubmit='return confirm(\"Delete this customer?\");'>
                                    <input type='hidden' name='customer_id' value='" . $row['id'] . "'>
                                    <button type='submit' name='delete_customer' style='background:none; border:none; color:red; cursor:pointer; text-decoration:underline;'>Delete</button>
                                </form>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align:center;'>No customers found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
