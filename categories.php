<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Gadget Shop</title>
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
            <li><a href="categories.php" class="active">Categories</a></li>
            <li><a href="orders.php">Orders</a></li>
        </ul>
    </div>
</nav>

<!-- Page Header -->
<header class="page-header">
    <div class="header-content">
        <h1>Product Categories</h1>
        <a href="category_add.php" class="btn btn-primary">+ Add New Category</a>
    </div>
</header>

<!-- Results Bar -->
<?php
$sql = "SELECT * FROM categories";
$result = mysqli_query($conn, $sql);
$total_categories = mysqli_num_rows($result);
?>
<div class="results-bar">
    <div class="container">
        <span class="result-count"><?php echo $total_categories; ?></span> categories found
    </div>
</div>

<!-- Main Container -->
<div class="container">
    <?php
    if ($total_categories > 0) {
    ?>
        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Total Products</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    mysqli_data_seek($result, 0);
                    while ($row = mysqli_fetch_assoc($result)) {
                        // Count products in this category
                        $cat_id = $row['id'];
                        $count_sql = "SELECT COUNT(*) as total FROM products WHERE category_id = $cat_id";
                        $count_result = mysqli_query($conn, $count_sql);
                        $count_data = mysqli_fetch_assoc($count_result);
                        $product_count = $count_data['total'];
                    ?>
                        <tr>
                            <td><span class="badge badge-primary">#<?php echo htmlspecialchars($row['id']); ?></span></td>
                            <td class="category-name">
                                <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                            </td>
                            <td class="description-cell">
                                <?php 
                                $desc = htmlspecialchars($row['description']);
                                echo strlen($desc) > 100 ? substr($desc, 0, 100) . '...' : $desc; 
                                ?>
                            </td>
                            <td>
                                <span class="badge badge-info"><?php echo $product_count; ?> products</span>
                            </td>
                            <td class="action-cell">
                                <a href="category_edit.php?id=<?php echo $row['id']; ?>" class="btn-icon btn-icon-edit" title="Edit">✏️</a>
                                <a href="category_delete.php?id=<?php echo $row['id']; ?>" class="btn-icon btn-icon-delete" title="Delete" onclick="return confirm('Are you sure you want to delete this category?');">🗑️</a>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php
    } else {
    ?>
        <div class="empty-state">
            <span class="empty-icon">📁</span>
            <h3>No categories found</h3>
            <p>Start by adding your first product category</p>
            <a href="category_add.php" class="btn btn-primary">+ Add New Category</a>
        </div>
    <?php
    }
    ?>
</div>

<footer class="footer">
    <p>&copy; 2025 Gadget Shop. All rights reserved.</p>
</footer>

</body>
</html>