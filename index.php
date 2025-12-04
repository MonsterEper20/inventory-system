<?php
// Show errors during development so missing output is visible
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'database.php'; 

// --- FUNCTION TO HANDLE STOCK UPDATE ---
function handle_update($conn) {
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_stock'])) {
        $product_id = $conn->real_escape_string($_POST['product_id']);
        $new_quantity = $conn->real_escape_string($_POST['new_quantity']);

        $sql_update = "UPDATE products SET quantity = '$new_quantity' WHERE id = $product_id";

        if ($conn->query($sql_update) !== TRUE) {
            echo "<script>alert('Error updating record: " . $conn->error . "');</script>";
        }
        header("Location: index.php");
        exit();
    }
}

// --- FUNCTION TO HANDLE PRODUCT DELETION ---
function handle_deletion($conn) {
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_product'])) {
        $product_id = $conn->real_escape_string($_POST['product_id']);

        $sql_delete = "DELETE FROM products WHERE id = $product_id";

        if ($conn->query($sql_delete) !== TRUE) {
            echo "<script>alert('Error deleting record: " . $conn->error . "');</script>";
        }
        header("Location: index.php");
        exit();
    }
}

// Execute the functions
handle_update($conn);
handle_deletion($conn);

// Query to display products
$sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Inventory System</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <div class="container">
    <nav class="nav">
      <div class="nav-logo">
        <h1>My Shop</h1>
      </div>
      <div class="nav-links">
        <a href="index.php">Inventory</a>
        <a href="add_product.php">➕ Add Product</a> 
        <a href="record_order.php">💸 Record Sale</a>
        <a href="">About</a>
        <a href="">Values</a>
        <a href="">Contacts</a>
      </div>
      <div class="nav-search">
        <input type="text" placeholder="Search">
        <button>Search</button>
      </div>
    </nav>
    <section class="hero">
      <div class="hero-intro">
        <h1>Products for my Sari Sari Store for Sale!</h1>
        <p>Manage your stock levels below.</p>
        <a href="add_product.php"><button>Add New Product</button></a>
      </div>
      <div class="hero-image">
        <img src="https://imgs.search.brave.com/kZ3OfKaLbQd5BqH3crLphivWbt82sUnnzUalqCh2pGI/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9tZWRp/YS5nZXR0eWltYWdl/cy5jb20vaWQvMTI5/MDU0MTk5Ny9waG90/by9jb2xvci1zd2F0/Y2gtZmFubmVkLW91/dC5qcGc_cz02MTJ4/NjEyJnc9MCZrPTIw/JmM9dWNJQ3ZpcmQ5/MlNWVnRjSGxTeDJl/NzRySjExZ2M0UUlq/MTVEVnlmbHBDdz0" alt="">
      </div>
    </section>
    
    <h2>Current Inventory Stock</h2>
    
    <section class="products">
      <?php
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<div class='product'>
                <h4>" . $row["name"] . "</h4>
                <p><strong>Category:</strong> " . htmlspecialchars($row["category_name"] ?? 'Uncategorized') . "</p>
                <p>Price: Php " . number_format($row["price"], 2) . "</p>
                <p>Quantity: <strong>" . $row["quantity"] . "</strong></p>
                
                <hr>

                <div style='display: flex; justify-content: space-around; align-items: center;'>
                    <form method='post' action='index.php'>
                        <input type='hidden' name='product_id' value='" . $row["id"] . "'>
                        <input type='number' name='new_quantity' 
                            value='" . $row["quantity"] . "' 
                            min='0'>
                        <button type='submit' name='update_stock'>Update</button>
                    </form>

                    <form method='post' action='index.php' onsubmit='return confirm(\"Are you sure you want to delete " . $row["name"] . "? This action is irreversible.\");'>
                        <input type='hidden' name='product_id' value='" . $row["id"] . "'>
                        <button type='submit' name='delete_product'>Delete</button>
                    </form>
                </div>
              </div>";
        }
      } else {
        echo "<p>0 results. Please add products using the 'Add Product' link.</p>";
      }
      ?>
    </section>
  </div>
</body>
</html>

