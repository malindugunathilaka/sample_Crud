<?php
include "config.php";

// Admin Only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
     header("Location: login.php");
     exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand"><h2>🛒 Gadget Shop</h2></div>
            <ul class="nav-menu">
                <li><a href="products_list.php">Products</a></li>
                <li><a href="categories.php">Categories</a></li>
                <li><a href="orders.php" class="active">Orders</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="container">
        <header class="page-header">
             <h1>Client Orders</h1>
        </header>
        
        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Use LEFT JOIN so orders show up even if the user was deleted/reset
                    $sql = "SELECT orders.*, users.username FROM orders 
                            LEFT JOIN users ON orders.user_id = users.id 
                            ORDER BY created_at DESC";
                    $result = mysqli_query($conn, $sql);
                    
                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            $username = $row['username'] ? htmlspecialchars($row['username']) : "<em style='color:red'>User Deleted (ID: {$row['user_id']})</em>";
                    ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo $username; ?></td>
                            <td class="price-cell">$<?php echo $row['total_amount']; ?></td>
                            <td><?php echo $row['created_at']; ?></td>
                            <td><span class="badge badge-info"><?php echo $row['status']; ?></span></td>
                            <td>
                                <a href="order_view.php?id=<?php echo $row['id']; ?>" class="btn-icon btn-icon-view" title="View Details">👁️</a>
                                <a href="order_delete.php?id=<?php echo $row['id']; ?>" class="btn-icon btn-icon-delete" onclick="return confirm('Delete this order?')">🗑️</a>
                            </td>
                        </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center;'>No orders found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
