<?php
include "config.php";

// Check if admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
     header("Location: login.php");
     exit;
}

if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    $sql = "INSERT INTO categories (name, description) VALUES ('$name', '$description')";
    if (mysqli_query($conn, $sql)) {
         header("Location: categories.php?msg=added");
         exit;
    } else {
         $error = mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Category</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand"><h2>🛒 Gadget Shop</h2></div>
            <ul class="nav-menu">
                <li><a href="products_list.php">Products</a></li>
                <li><a href="categories.php" class="active">Categories</a></li>
            </ul>
        </div>
    </nav>
    <div class="form-container">
        <div class="form-card">
            <h2>Add Category</h2>
            <?php if(isset($error)) echo "<div class='alert alert-error'>$error</div>"; ?>
            <form method="POST">
                <div class="form-group">
                     <label>Category Name</label>
                     <input type="text" name="name" required>
                </div>
                <div class="form-group">
                     <label>Description</label>
                     <textarea name="description"></textarea>
                </div>
                <button type="submit" name="add" class="btn btn-primary">Save Category</button>
            </form>
        </div>
    </div>
</body>
</html>
