<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'database.php';

$is_edit = isset($_GET['id']);
$category = null;

if ($is_edit) {
    $id = (int)$_GET['id'];
    $result = $conn->query("SELECT * FROM categories WHERE id = $id");
    $category = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);

    if ($is_edit) {
        $id = (int)$_POST['id'];
        $sql = "UPDATE categories SET name = '$name', description = '$description' WHERE id = $id";
        $message = "Category updated successfully!";
    } else {
        $sql = "INSERT INTO categories (name, description) VALUES ('$name', '$description')";
        $message = "Category added successfully!";
    }

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('$message'); window.location='categories.php';</script>";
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
    <title><?php echo $is_edit ? 'Edit' : 'Add'; ?> Category</title>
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
        <h2><?php echo $is_edit ? 'Edit Category' : 'Add New Category'; ?></h2>
        <a href="categories.php">← Back to Categories</a>

        <form method="post">
            <?php if ($is_edit): ?>
                <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
            <?php endif; ?>

            <label for="name">Category Name:</label>
            <input type="text" id="name" name="name" value="<?php echo $is_edit ? htmlspecialchars($category['name']) : ''; ?>" required>

            <label for="description">Description:</label>
            <textarea id="description" name="description" rows="4"><?php echo $is_edit ? htmlspecialchars($category['description']) : ''; ?></textarea>

            <button type="submit"><?php echo $is_edit ? 'Update Category' : 'Add Category'; ?></button>
        </form>
    </div>
</div>

</body>
</html>
