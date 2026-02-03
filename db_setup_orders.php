<?php
include "config.php";

echo "<h2>Setting up Order Tables...</h2>";

// 1. Create orders table
$sql_orders = "CREATE TABLE IF NOT EXISTS orders (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

if (mysqli_query($conn, $sql_orders)) {
    echo "<p style='color:green'>✓ Table 'orders' ready.</p>";
} else {
    echo "<p style='color:red'>Error creating orders table: " . mysqli_error($conn) . "</p>";
}

// 2. Create order_items table
$sql_items = "CREATE TABLE IF NOT EXISTS order_items (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    order_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    quantity INT(11) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";

if (mysqli_query($conn, $sql_items)) {
    echo "<p style='color:green'>✓ Table 'order_items' ready.</p>";
} else {
    echo "<p style='color:red'>Error creating order_items table: " . mysqli_error($conn) . "</p>";
}

echo "<hr><a href='orders.php'>Go to Orders Page</a>";
?>
