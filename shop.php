<?php 
include "config.php"; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Handle Add to Cart Logic
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    // Initialize cart if not exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Add or update quantity
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    
    $message = "Product added to cart!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - Gadget Store</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .cart-badge {
            background: #ff4757;
            color: white;
            padding: 2px 6px;
            border-radius: 50%;
            font-size: 12px;
            margin-left: 5px;
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar">
    <div class="nav-container">
        <div class="nav-brand">
            <h2>🛒 Gadget Shop</h2>
        </div>
        <ul class="nav-menu">
            <?php if($_SESSION['role'] == 'admin'): ?>
                <li><a href="products_list.php">Admin Panel</a></li> 
            <?php endif; ?>
            <li><a href="shop.php" class="active">Shop</a></li>
            <li>
                <a href="cart.php">
                    My Cart 
                    <?php 
                    $cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
                    if ($cart_count > 0) echo "<span class='cart-badge'>$cart_count</span>"; 
                    ?>
                </a>
            </li>
            <li><a href="logout.php" style="background: rgba(255,255,255,0.1);">Logout (<?php echo $_SESSION['username']; ?>)</a></li>
        </ul>
    </div>
</nav>

<!-- Page Header -->
<header class="page-header">
    <div class="header-content">
        <h1>Browse Products</h1>
    </div>
</header>

<!-- Main Container -->
<div class="container">

    <?php if (isset($message)): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="product-grid">
        <?php
        $sql = "SELECT * FROM products";
        $result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $price = number_format($row['price'], 2);
                $stock = $row['stock'];
                $is_out_of_stock = $stock <= 0;
        ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php if (!empty($row['image']) && file_exists("uploads/" . $row['image'])): ?>
                            <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" style="width:100%; height:100%; object-fit:cover;">
                        <?php else: ?>
                            <div class="placeholder-img">📦</div>
                        <?php endif; ?>
                        
                        <?php if($is_out_of_stock): ?>
                            <span class="stock-badge out-of-stock">Out of Stock</span>
                        <?php endif; ?>
                    </div>

                    <div class="product-info">
                        <h3 class="product-name"><?php echo htmlspecialchars($row['name']); ?></h3>
                        <p class="product-description">
                            <?php echo substr(htmlspecialchars($row['description']), 0, 60) . '...'; ?>
                        </p>
                        
                        <div class="price-section">
                            <span class="price">$<?php echo $price; ?></span>
                        </div>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                            <div class="product-actions">
                                <?php if(!$is_out_of_stock): ?>
                                    <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-secondary" disabled>Sold Out</button>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
        <?php
            }
        } else {
            echo "<p>No products found.</p>";
        }
        ?>
    </div>
</div>

<footer class="footer">
    <p>&copy; 2025 Gadget Shop. All rights reserved.</p>
</footer>

</body>
</html>
