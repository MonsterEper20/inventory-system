<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'database.php';

// Handle delete
if (isset($_POST['delete_category'])) {
    $category_id = (int)$_POST['category_id'];
    $conn->query("DELETE FROM categories WHERE id = $category_id");
    header("Location: categories.php");
    exit();
}

// Get all categories
$result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Inventory System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <nav class="nav">
        <div class="nav-logo"><h1>My Shop</h1></div>
        <div class="nav-links">
            <a href="admin.php">Dashboard</a>
            <a href="index.php">Inventory</a>
            <a href="categories.php" style="font-weight: bold;">📂 Categories</a>
            <a href="customers.php">👥 Customers</a>
            <a href="orders.php">📦 Orders</a>
        </div>
    </nav>

    <div class="form-container">
        <h2>Product Categories</h2>
        <a href="admin.php">← Back to Dashboard</a>
        <a href="add_category.php" style="margin-left: 10px;"><button>➕ Add New Category</button></a>
        
        <h3>All Categories</h3>
        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; margin-top: 20px;">
            <thead>
                <tr style="background-color: #f0f0f0;">
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Created</th>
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
                            <td>" . htmlspecialchars(substr($row['description'] ?? '', 0, 50)) . "...</td>
                            <td>" . $row['created_at'] . "</td>
                            <td>
                                <a href='edit_category.php?id=" . $row['id'] . "'>Edit</a> | 
                                <form method='post' style='display:inline;' onsubmit='return confirm(\"Delete this category?\");'>
                                    <input type='hidden' name='category_id' value='" . $row['id'] . "'>
                                    <button type='submit' name='delete_category' style='background:none; border:none; color:red; cursor:pointer; text-decoration:underline;'>Delete</button>
                                </form>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>No categories found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
