<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'database.php';

// Handle order submission with customer and order items
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['customer_id'])) {
    $customer_id = (int)$_POST['customer_id'];
    $product_ids = $_POST['product_id'] ?? [];
    $quantities = $_POST['quantity_sold'] ?? [];
    
    if (empty($product_ids) || empty($quantities)) {
        $error_msg = "Please select at least one product.";
    } else {
        $conn->begin_transaction();
        $success = true;
        $order_total = 0;

        // Create order
        $sql_insert_order = "INSERT INTO orders (customer_id, total_amount, status) VALUES ($customer_id, 0, 'completed')";
        if (!$conn->query($sql_insert_order)) {
            $success = false;
            $error_msg = "Error creating order: " . $conn->error;
        } else {
            $order_id = $conn->insert_id;

            // Process each item
            foreach ($product_ids as $idx => $product_id) {
                $product_id = (int)$product_id;
                $qty = (int)($quantities[$idx] ?? 0);

                if ($qty <= 0) continue;

                $product_result = $conn->query("SELECT price, quantity FROM products WHERE id = $product_id");
                $product = $product_result->fetch_assoc();

                if (!$product || $product['quantity'] < $qty) {
                    $success = false;
                    $error_msg = "Insufficient stock for a product.";
                    break;
                }

                // Add order item
                $price = $product['price'];
                $sql_item = "INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES ($order_id, $product_id, $qty, $price)";
                if (!$conn->query($sql_item)) {
                    $success = false;
                    $error_msg = "Error adding order item: " . $conn->error;
                    break;
                }

                // Deduct stock
                $sql_stock = "UPDATE products SET quantity = quantity - $qty WHERE id = $product_id";
                if (!$conn->query($sql_stock)) {
                    $success = false;
                    $error_msg = "Error updating stock: " . $conn->error;
                    break;
                }

                $order_total += $qty * $price;
            }

            // Update order total
            if ($success) {
                $conn->query("UPDATE orders SET total_amount = $order_total WHERE id = $order_id");
                $conn->commit();
                echo "<div class='message message-success'>Order #$order_id created successfully! Total: ₱ " . number_format($order_total, 2) . "</div>";
            } else {
                $conn->rollback();
                echo "<div class='message message-error'>Error: $error_msg</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record a Sale - Inventory</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .item-row { margin: 15px 0; padding: 10px; background: #f9f9f9; border-radius: 5px; }
        .item-row input { margin-right: 10px; }
    </style>
</head>
<body>

<div class="container">
    <nav class="nav">
        <div class="nav-logo"><h1>My Shop</h1></div>
        <div class="nav-links">
            <a href="admin.php">Dashboard</a>
            <a href="index.php">Inventory</a>
            <a href="record_order.php" style="font-weight: bold;">💸 Record Sale</a>
        </div>
    </nav>

    <div class="form-container">
        <h2>Create New Order</h2>
        <a href="orders.php">← Back to Orders</a>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <label for="customer_id">Select Customer:</label>
            <select id="customer_id" name="customer_id" required>
                <option value="">-- Choose Customer --</option>
                <?php
                $customers_result = $conn->query("SELECT id, name, phone FROM customers ORDER BY name ASC");
                if ($customers_result && $customers_result->num_rows > 0) {
                    while ($cust = $customers_result->fetch_assoc()) {
                        echo "<option value='" . $cust['id'] . "'>" . htmlspecialchars($cust['name']) . " (" . $cust['phone'] . ")</option>";
                    }
                }
                ?>
            </select>

            <h3 style="margin-top: 20px;">Add Items to Order</h3>
            <div id="items-container">
                <div class="item-row">
                    <select name="product_id[]" class="product-select">
                        <option value="">-- Select Product --</option>
                        <?php
                        $products_result = $conn->query("SELECT p.id, p.name, p.price, p.quantity, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.quantity > 0 ORDER BY c.name ASC, p.name ASC");
                        if ($products_result && $products_result->num_rows > 0) {
                            while ($prod = $products_result->fetch_assoc()) {
                                echo "<option value='" . $prod['id'] . "' data-price='" . $prod['price'] . "' data-stock='" . $prod['quantity'] . "' data-category='" . htmlspecialchars($prod['category_name'] ?? 'Uncategorized') . "'>" 
                                    . htmlspecialchars($prod['name']) . " [" . htmlspecialchars($prod['category_name'] ?? 'Uncategorized') . "] (Stock: " . $prod['quantity'] . ", ₱" . number_format($prod['price'], 2) . ")</option>";
                            }
                        }
                        ?>
                    </select>
                    <input type="number" name="quantity_sold[]" min="1" placeholder="Qty" style="width: 80px;">
                    <button type="button" onclick="removeItem(this)">Remove</button>
                </div>
            </div>

            <button type="button" onclick="addItem()" style="margin-top: 10px;">➕ Add Another Item</button>
            <button type="submit" style="margin-top: 20px;">Create Order</button>
        </form>
    </div>
</div>

<script>
function addItem() {
    const container = document.getElementById('items-container');
    const newRow = document.querySelector('.item-row').cloneNode(true);
    newRow.querySelector('select').value = '';
    newRow.querySelector('input').value = '';
    container.appendChild(newRow);
}

function removeItem(btn) {
    btn.parentElement.remove();
}
</script>

</body>
</html>

<?php
if (isset($error_msg)) {
    echo "<script>alert('$error_msg');</script>";
}

