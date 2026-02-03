<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Gadget Shop</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar">
    <div class="nav-container">
        <div class="nav-brand">
            <h2>🛒 Gadget Shop</h2>
        </div>
        <ul class="nav-menu">
            <li><a href="products_list.php">Products</a></li>
            <li><a href="products_add.php" class="active">Add Product</a></li>
            <li><a href="categories.php">Categories</a></li>
            <li><a href="orders.php">Orders</a></li>
        </ul>
    </div>
</nav>

<div class="form-container">
    <div class="form-card">
        <h2>Add New Product</h2>
        
        <?php
        // Security: Ensure only Admin can add products
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header("Location: login.php");
            exit;
        }

        if (isset($_POST['add'])) {
            $category_id = intval($_POST['category_id']);
            $name        = mysqli_real_escape_string($conn, $_POST['name']);
            $description = mysqli_real_escape_string($conn, $_POST['description']);
            $price       = floatval($_POST['price']);
            $stock       = intval($_POST['stock']);
            $image       = ""; // Default empty

            // Handle Image Upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                // Use absolute path for reliability
                $target_dir = __DIR__ . "/uploads/";
                
                // Ensure directory exists
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }

                $file_ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
                $new_filename = uniqid() . '.' . $file_ext;
                $target_file = $target_dir . $new_filename;
                
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $image = $new_filename;
                }
            }
            
            // Basic Validation
            if ($name === "" || $price <= 0) {
                 echo '<div class="alert alert-error">Product Name and Price are required!</div>';
            } else {
                $sql = "INSERT INTO products (category_id, name, description, price, stock, image)
                        VALUES ('$category_id', '$name', '$description', '$price', '$stock', '$image')";
                
                if (mysqli_query($conn, $sql)) {
                    echo '<div class="alert alert-success">✓ Product added successfully! <a href="products_list.php">View List</a></div>';
                } else {
                    echo '<div class="alert alert-error">✕ Error: ' . mysqli_error($conn) . '</div>';
                }
            }
        }
        ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label>Category:</label>
                <select name="category_id">
                    <?php
                    $cat_sql = "SELECT * FROM categories";
                    $cat_result = mysqli_query($conn, $cat_sql);
                    if (mysqli_num_rows($cat_result) > 0) {
                        while ($cat = mysqli_fetch_assoc($cat_result)) {
                            echo "<option value='" . $cat['id'] . "'>" . htmlspecialchars($cat['name']) . "</option>";
                        }
                    } else {
                        echo "<option value='0'>No Categories Found</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Product Name: <span class="required">*</span></label>
                <input type="text" name="name" placeholder="Enter product name" required>
            </div>

            <div class="form-group">
                <label>Product Image:</label>
                <input type="file" name="image" accept="image/*">
            </div>
            
            <div class="form-group">
                <label>Description:</label>
                <textarea name="description" placeholder="Enter product description" rows="4"></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Price: <span class="required">*</span></label>
                    <input type="text" name="price" placeholder="0.00" required>
                </div>
                
                <div class="form-group">
                    <label>Stock Quantity:</label>
                    <input type="number" name="stock" value="0" placeholder="0">
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" name="add" class="btn btn-primary">Add Product</button>
                <a href="products_list.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<footer class="footer">
    <p>&copy; 2025 Gadget Shop. All rights reserved.</p>
</footer>

</body>
</html>
