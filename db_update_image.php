<?php
include "config.php";

// Add 'image' column if it doesn't exist
$check = mysqli_query($conn, "SHOW COLUMNS FROM products LIKE 'image'");
if (mysqli_num_rows($check) == 0) {
    if (mysqli_query($conn, "ALTER TABLE products ADD COLUMN image VARCHAR(255) DEFAULT NULL")) {
        echo "<p style='color:green'>✓ Added 'image' column to products table.</p>";
    } else {
        echo "<p style='color:red'>Error adding column: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color:blue'>✓ 'image' column already exists.</p>";
}

// Create uploads folder
if (!file_exists('uploads')) {
    mkdir('uploads', 0777, true);
    echo "<p style='color:green'>✓ Created 'uploads' folder.</p>";
} else {
    echo "<p style='color:blue'>✓ 'uploads' folder exists.</p>";
}

echo "<hr><a href='products_list.php'>Go Back to Product List</a>";
?>
