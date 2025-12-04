<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'database.php';

$id = (int)$_GET['id'];
$result = $conn->query("SELECT * FROM categories WHERE id = $id");
$category = $result->fetch_assoc();

if (!$category) {
    header("Location: categories.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $sql = "UPDATE categories SET name = '$name', description = '$description' WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Category updated successfully!'); window.location='categories.php';</script>";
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
    <title>Edit Category</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <nav class="nav">
        <div class="nav-logo"><h1>My Shop</h1></div>
        <div class="nav-links">
            <a href="admin.php">Dashboard</a>
            <a href="categories.php">Categories</a>
        </div>
    </nav>

    <div class="form-container">
        <h2>Edit Category</h2>
        <a href="categories.php">← Back to Categories</a>

        <form method="post">
            <label for="name">Category Name:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>

            <label for="description">Description:</label>
            <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($category['description']); ?></textarea>

            <button type="submit">Update Category</button>
        </form>
    </div>
</div>

</body>
</html>
