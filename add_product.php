<?php
// Show errors during development so missing output is visible
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product - Inventory</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

<div class="container">
    <nav class="nav">
      <div class="nav-logo"><h1>My Shop</h1></div>
      <div class="nav-links">
        <a href="index.php">Inventory</a>
        <a href="add_product.php"> Add Product</a> 
        <a href="record_order.php"> Record Sale</a>
      </div>
    </nav>
    <div class="form-container">
        <h2>Add a New Inventory Item</h2>
        <a href="index.php">← Back to Inventory List</a>
        
        <?php
        include 'database.php';

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Get and sanitize input data
            $name = $conn->real_escape_string($_POST['name']);
            $category_id = (int)$_POST['category_id'];
            $price = $conn->real_escape_string($_POST['price']);
            $quantity = $conn->real_escape_string($_POST['quantity']);
            $description = $conn->real_escape_string($_POST['description'] ?? '');

            // Validate category is selected
            if ($category_id <= 0) {
                echo "<div class='message message-error'>Please select a category for this product.</div>";
            } else {
                // Prepare the SQL INSERT statement
                $sql = "INSERT INTO products (name, category_id, price, quantity, description) VALUES ('$name', $category_id, '$price', '$quantity', '$description')";

                // Execute the query
                if ($conn->query($sql) === TRUE) {
                    echo "<div class='message message-success'>New product added successfully!</div>";
                    echo "<script>setTimeout(function() { window.location='index.php'; }, 1500);</script>";
                } else {
                    echo "<div class='message message-error'>Error: " . $sql . "<br>" . $conn->error . "</div>";
                }
            }
        }
        ?>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
            <label for="name">Product Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="category_id">Category:</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- Select Category --</option>
                <?php
                $categories_result = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
                if ($categories_result && $categories_result->num_rows > 0) {
                    while ($cat = $categories_result->fetch_assoc()) {
                        echo "<option value='" . $cat['id'] . "'>" . htmlspecialchars($cat['name']) . "</option>";
                    }
                } else {
                    echo "<option value=''>No categories available. Add one first.</option>";
                }
                ?>
            </select>

            <label for="price">Price (e.g., 25.50):</label>
            <input type="number" id="price" name="price" step="0.01" min="0" required>

            <label for="quantity">Initial Quantity:</label>
            <input type="number" id="quantity" name="quantity" min="0" required>

            <label for="description">Description:</label>
            <textarea id="description" name="description" rows="3" placeholder="Optional product description"></textarea>

            <button type="submit">Add Product to Inventory</button>
        </form>
    </div>
</div>

</body>
</html>