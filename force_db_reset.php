<?php
include "config.php";

// 1. Force Drop Table (Disable FK checks first)
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
$sql_drop = "DROP TABLE IF EXISTS users";
if (mysqli_query($conn, $sql_drop)) {
    echo "<p style='color:green'>1. Old 'users' table dropped successfully.</p>";
} else {
    echo "<p style='color:red'>Error dropping table: " . mysqli_error($conn) . "</p>";
}
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

// 2. Create Table with explicit ROLE column
$sql_create = "CREATE TABLE users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') NOT NULL DEFAULT 'customer'
)";

if (mysqli_query($conn, $sql_create)) {
    echo "<p style='color:green'>2. New 'users' table created successfully.</p>";
} else {
    die("<h2 style='color:red'>CRITICAL ERROR: Could not create table. " . mysqli_error($conn) . "</h2>");
}

// 3. Insert Admin
$pass_admin = password_hash('admin123', PASSWORD_DEFAULT);
$sql_admin = "INSERT INTO users (username, password, role) VALUES ('admin', '$pass_admin', 'admin')";
if (mysqli_query($conn, $sql_admin)) {
    echo "<p style='color:green'>3. Admin user created (admin / admin123).</p>";
} else {
    echo "<p style='color:red'>Error creating admin: " . mysqli_error($conn) . "</p>";
}

// 4. Insert Customer
$pass_user = password_hash('user123', PASSWORD_DEFAULT);
$sql_user = "INSERT INTO users (username, password, role) VALUES ('user', '$pass_user', 'customer')";
if (mysqli_query($conn, $sql_user)) {
    echo "<p style='color:green'>4. Customer user created (user / user123).</p>";
} else {
    echo "<p style='color:red'>Error creating customer: " . mysqli_error($conn) . "</p>";
}

echo "<hr>";
echo "<h1>✅ REPAIR COMPLETE</h1>";
echo "<a href='login.php' style='font-size:24px; font-weight:bold; background: green; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Login</a>";
?>
