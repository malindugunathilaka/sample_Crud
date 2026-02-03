<?php 
include "config.php"; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Handle Clear Cart Logic
if (isset($_POST['clear_cart'])) {
    unset($_SESSION['cart']);
    $message = "Cart cleared successfully.";
}

// Handle Checkout Logic
if (isset($_POST['checkout'])) {
    if (!empty($_SESSION['cart'])) {
        $user_id = $_SESSION['user_id'];
        
        // 1. Calculate Total
        $cart_ids = array_keys($_SESSION['cart']);
        $ids_string = implode(',', array_map('intval', $cart_ids));
        $sql = "SELECT id, price FROM products WHERE id IN ($ids_string)";
        $result = mysqli_query($conn, $sql);
        
        $total_amount = 0;
        $product_prices = []; // Cache prices
        while($row = mysqli_fetch_assoc($result)) {
            $p_id = $row['id'];
            $qty = $_SESSION['cart'][$p_id];
            $total_amount += $row['price'] * $qty;
            $product_prices[$p_id] = $row['price'];
        }
        
        // 2. Insert Order
        $order_sql = "INSERT INTO orders (user_id, total_amount) VALUES ('$user_id', '$total_amount')";
        if (mysqli_query($conn, $order_sql)) {
            $order_id = mysqli_insert_id($conn);
            
            // 3. Insert Items
            foreach ($_SESSION['cart'] as $p_id => $qty) {
                $price = $product_prices[$p_id] ?? 0;
                $item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                             VALUES ('$order_id', '$p_id', '$qty', '$price')";
                mysqli_query($conn, $item_sql);
            }
            
            // 4. Clear Cart
            unset($_SESSION['cart']);
            $message = "Order placed successfully! Order ID: #$order_id";
        } else {
            $message = "Error placing order: " . mysqli_error($conn);
        }
    } else {
        $message = "Cart is empty!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Gadget Store</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <div class="nav-brand">
            <h2>🛒 Gadget Shop</h2>
        </div>
        <ul class="nav-menu">
            <li><a href="shop.php">Continue Shopping</a></li>
            <li><a href="cart.php" class="active">My Cart</a></li>
            <li><a href="logout.php" style="background: rgba(255,255,255,0.1);">Logout (<?php echo $_SESSION['username']; ?>)</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <header class="page-header">
        <h1>Your Shopping Cart</h1>
    </header>

    <?php if (isset($message)): ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php
    if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
        $cart_ids = array_keys($_SESSION['cart']);
        // Sanitize IDs to ensure they are integers (Security Best Practice)
        $cart_ids = array_map('intval', $cart_ids);
        $ids_string = implode(',', $cart_ids);
        
        // Fetch product details
        // Note: In a real app, use prepared statements or sanitize IDs. 
        // Since these IDs come from session (internal), it's relatively safer but strict validation is better.
        // For simplicity here:
        $sql = "SELECT * FROM products WHERE id IN ($ids_string)";
        $result = mysqli_query($conn, $sql);
        
        $total_price = 0;
    ?>
        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($row = mysqli_fetch_assoc($result)) {
                        $p_id = $row['id'];
                        $quantity = $_SESSION['cart'][$p_id];
                        $price = $row['price'];
                        $subtotal = $price * $quantity;
                        $total_price += $subtotal;
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td>$<?php echo number_format($price, 2); ?></td>
                            <td><?php echo $quantity; ?></td>
                            <td>$<?php echo number_format($subtotal, 2); ?></td>
                            <td>
                                <a href="cart.php?remove=<?php echo $p_id; ?>" class="btn-icon btn-icon-delete" style="padding: 5px 10px; width: auto; font-size: 14px;">Remove</a>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                    <tr style="background-color: #f8f9fa; font-weight: bold;">
                        <td colspan="3" style="text-align: right;">Total:</td>
                        <td colspan="2" style="color: #28a745; font-size: 18px;">$<?php echo number_format($total_price, 2); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 20px; text-align: right;">
            <form method="POST" action="" style="display: inline;">
                <button type="submit" name="clear_cart" class="btn btn-secondary">Clear Cart</button>
            </form>
            <form method="POST" action="" style="display: inline;">
                <button type="submit" name="checkout" class="btn btn-primary">Proceed to Checkout</button>
            </form>
        </div>

    <?php
    } else {
    ?>
        <div class="empty-state">
            <span class="empty-icon">🛒</span>
            <h3>Your cart is empty</h3>
            <p>Looks like you haven't added anything yet.</p>
            <a href="shop.php" class="btn btn-primary">Start Shopping</a>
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
