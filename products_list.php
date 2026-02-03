<?php 
include "config.php"; 

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check if user is admin
// Note: If you want strict role checking, uncomment below. 
// For now, minimal logic as requested.
if ($_SESSION['role'] !== 'admin') {
     echo "Access Denied. Admins only.";
     exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List - Gadget Shop</title>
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
            <li><a href="products_list.php" class="active">Products</a></li>
            <li><a href="products_add.php">Add Product</a></li>
            <li><a href="categories.php">Categories</a></li>
            <li><a href="orders.php">Orders</a></li>
            <li><a href="logout.php" style="background: rgba(255,255,255,0.1);">Logout (<?php echo $_SESSION['username']; ?>)</a></li>
        </ul>
    </div>
</nav>

<!-- Page Header -->
<header class="page-header">
    <div class="header-content">
        <h1>Product Catalog</h1>
        <a href="products_add.php" class="btn btn-primary">+ Add New Product</a>
    </div>
</header>

<!-- Results Bar -->
<?php
$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);
$total_products = mysqli_num_rows($result);
?>
<div class="results-bar">
    <div class="container">
        <span class="result-count"><?php echo $total_products; ?></span> results found
    </div>
</div>

<!-- Main Container -->
<div class="container">
    <div class="product-grid">
        <?php
        if ($total_products > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $stock = intval($row['stock']);
                if ($stock > 10) {
                    $stock_class = 'in-stock';
                    $stock_text = 'In Stock';
                } elseif ($stock > 0) {
                    $stock_class = 'low-stock';
                    $stock_text = 'Only ' . $stock . ' left';
                } else {
                    $stock_class = 'out-of-stock';
                    $stock_text = 'Out of Stock';
                }

                $price = number_format(floatval($row['price']), 2);
                $price_parts = explode('.', $price);
        ?>
                <div class="product-card">
                    <div class="product-image">
                        <button class="wishlist-btn" title="Add to Wishlist">
                            <svg viewBox="0 0 24 24">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                        </button>
                        
                        <span class="stock-badge <?php echo $stock_class; ?>"><?php echo $stock_text; ?></span>
                        
                        <?php if (!empty($row['image']) && file_exists("uploads/" . $row['image'])): ?>
                            <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" style="width:100%; height:100%; object-fit:cover;">
                        <?php else: ?>
                            <div class="placeholder-img">
                                <span>📦</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="product-info">
                        <p class="product-id">ID: #<?php echo htmlspecialchars($row['id']); ?></p>
                        
                        <h3 class="product-name"><?php echo htmlspecialchars($row['name']); ?></h3>
                        
                        <p class="product-description">
                            <?php 
                            $desc = htmlspecialchars($row['description']);
                            echo strlen($desc) > 80 ? substr($desc, 0, 80) . '...' : $desc; 
                            ?>
                        </p>
                        
                        <div class="rating">
                            <span class="stars">★★★★☆</span>
                            <span class="rating-count">(<?php echo rand(50, 500); ?>)</span>
                        </div>
                        
                        <div class="price-section">
                            <span class="price">
                                <span class="price-symbol">$</span>
                                <span class="price-whole"><?php echo $price_parts[0]; ?></span>
                                <span class="price-decimal">.<?php echo $price_parts[1]; ?></span>
                            </span>
                        </div>
                        
                        <div class="product-actions">
                            <a href="products_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">✏️ Edit</a>
                            <a href="products_delete.php?id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this product?');">🗑️ Delete</a>
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
        ?>
            <div class="no-products">
                <div class="empty-state">
                    <span class="empty-icon">📦</span>
                    <h3>No products found</h3>
                    <p>Start by adding your first product to the catalog</p>
                    <a href="products_add.php" class="btn btn-primary">+ Add New Product</a>
                </div>
            </div>
        <?php
        }
        ?>
    </div>
</div>

<footer class="footer">
    <p>&copy; 2025 Gadget Shop. All rights reserved.</p>
</footer>

</body>
</html>