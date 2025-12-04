<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'database.php';

$id = (int)$_GET['id'];
$result = $conn->query("SELECT * FROM customers WHERE id = $id");
$customer = $result->fetch_assoc();

if (!$customer) {
    header("Location: customers.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);

    $sql = "UPDATE customers SET name = '$name', email = '$email', phone = '$phone', address = '$address' WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Customer updated successfully!'); window.location='customers.php';</script>";
    } else {
        echo "<div class='message message-error'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <nav class="nav">
        <div class="nav-logo"><h1>My Shop</h1></div>
        <div class="nav-links">
            <a href="admin.php">Dashboard</a>
            <a href="customers.php">Customers</a>
        </div>
    </nav>

    <div class="form-container">
        <h2>Edit Customer</h2>
        <a href="customers.php">← Back to Customers</a>

        <form method="post">
            <label for="name">Customer Name:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($customer['name']); ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>">

            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($customer['phone']); ?>">

            <label for="address">Address:</label>
            <textarea id="address" name="address" rows="4"><?php echo htmlspecialchars($customer['address']); ?></textarea>

            <button type="submit">Update Customer</button>
        </form>
    </div>
</div>

</body>
</html>
