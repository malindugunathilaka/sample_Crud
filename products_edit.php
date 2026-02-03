<?php 
include "config.php";

$id = $_GET['id'];
$sql = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Gadget Shop</title>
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
            <li><a href="products_add.php">Add Product</a></li>
            <li><a href="categories.php">Categories</a></li>
            <li><a href="orders.php">Orders</a></li>
        </ul>
    </div>
</nav>

<div class="form-container">
    <div class="form-card">
        <h2>Edit Product</h2>
        
        <?php
        // Security: Ensure only Admin can edit products
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header("Location: login.php");
            exit;
        }

        if (isset($_POST['update'])) {
            $category_id = intval($_POST['category_id']);
            $name        = mysqli_real_escape_string($conn, $_POST['name']);
            $description = mysqli_real_escape_string($conn, $_POST['description']);
            $price       = floatval($_POST['price']);
            $stock       = intval($_POST['stock']);
            
            // Handle Image Upload
            $image_query_part = "";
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
                    $image_query_part = ", image='$new_filename'";
                } else {
                     echo '<div class="alert alert-error">Error uploading file. Check permissions.</div>';
                }
            }

            $update_sql = "UPDATE products SET
                            category_id='$category_id',
                            name='$name',
                            description='$description',
                            price='$price',
                            stock='$stock'
                            $image_query_part
                            WHERE id=$id";

            if (mysqli_query($conn, $update_sql)) {
                echo '<div class="alert alert-success">✓ Product updated successfully! <a href="products_list.php">Return to List</a></div>';
                
                // Refresh data to show changes immediately in form
                $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
                $data = mysqli_fetch_assoc($result);
            } else {
                echo '<div class="alert alert-error">✕ Error: ' . mysqli_error($conn) . '</div>';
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
                    while ($cat = mysqli_fetch_assoc($cat_result)) {
                        $selected = ($cat['id'] == $data['category_id']) ? "selected" : "";
                        echo "<option value='" . $cat['id'] . "' $selected>" . htmlspecialchars($cat['name']) . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Product Name: <span class="required">*</span></label>
                <input type="text" name="name" value="<?php echo $data['name']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Current Image:</label><br>
                <?php if (!empty($data['image']) && file_exists("uploads/" . $data['image'])): ?>
                    <img src="uploads/<?php echo $data['image']; ?>" style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px; margin-bottom: 5px;">
                <?php else: ?>
                    <span>No image uploaded</span>
                <?php endif; ?>
                <br>
                <label>Change Image:</label>
                <input type="file" name="image" accept="image/*">
            </div>

            <div class="form-group">
                <label>Description:</label>
                <textarea name="description" rows="4"><?php echo $data['description']; ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Price: <span class="required">*</span></label>
                    <input type="text" name="price" value="<?php echo $data['price']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Stock Quantity:</label>
                    <input type="number" name="stock" value="<?php echo $data['stock']; ?>">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" name="update" class="btn btn-primary">Update Product</button>
                <a href="products_list.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<footer class="footer">
    <p>&copy; 2024 Gadget Shop. All rights reserved.</p>
</footer>

</body>
</html>