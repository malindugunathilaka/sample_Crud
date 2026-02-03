<?php
include "config.php";

// Admin Only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
     header("Location: login.php");
     exit;
}

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch Order Info
$order_sql = "SELECT orders.*, users.username, users.role FROM orders 
              LEFT JOIN users ON orders.user_id = users.id 
              WHERE orders.id = $order_id";
$order_result = mysqli_query($conn, $order_sql);
$order = mysqli_fetch_assoc($order_result);

$username = $order['username'] ? $order['username'] : "User Deleted (ID: {$order['user_id']})";

if (!$order) {
    die("Order not found.");
}

// Fetch Order Items
$items_sql = "SELECT order_items.*, products.name, products.image FROM order_items 
              JOIN products ON order_items.product_id = products.id 
              WHERE order_items.order_id = $order_id";
$items_result = mysqli_query($conn, $items_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order #<?php echo $order_id; ?> Details</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand"><h2>🛒 Gadget Shop</h2></div>
            <ul class="nav-menu">
                <li><a href="orders.php">Back to Orders</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="container">
        <div class="page-header">
            <h1>Order #<?php echo $order_id; ?> Details</h1>
            <span class="badge badge-info"><?php echo $order['status']; ?></span>
        </div>
        
        <div class="form-card" style="max-width: 100%; margin-bottom: 20px;">
            <h3>Customer Information</h3>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
            <p><strong>Order Date:</strong> <?php echo $order['created_at']; ?></p>
            <p><strong>Total Amount:</strong> <span class="price-cell">$<?php echo $order['total_amount']; ?></span></p>
        </div>
        
        <h3>Items Ordered</h3>
        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Image</th>
                        <th>Quantity</th>
                        <th>Price (Each)</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while($item = mysqli_fetch_assoc($items_result)) {
                        $subtotal = $item['price'] * $item['quantity'];
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td>
                            <?php if(!empty($item['image']) && file_exists(__DIR__ . "/uploads/" . $item['image'])): ?>
                                <img src="uploads/<?php echo $item['image']; ?>" style="width: 50px; height: 50px; object-fit: cover;">
                            <?php else: ?>
                                📦
                            <?php endif; ?>
                        </td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>$<?php echo $item['price']; ?></td>
                        <td>$<?php echo number_format($subtotal, 2); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
