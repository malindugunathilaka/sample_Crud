<?php
include "config.php";

// DROPPING table to ensure clean slate (Fixes issues if table existed with bad structure or old passwords)
$sql_drop = "DROP TABLE IF EXISTS users";
if (mysqli_query($conn, $sql_drop)) {
    echo "Old users table dropped (if it existed).<br>";
}

// Create Users Table with correct structure
$sql_table = "CREATE TABLE users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') NOT NULL DEFAULT 'customer'
)";

if (mysqli_query($conn, $sql_table)) {
    echo "Table 'users' created successfully.<br>";
} else {
    die("Error creating table: " . mysqli_error($conn));
}

// Function to create user
function create_user($conn, $username, $password, $role) {
    // Hash the password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', '$role')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<div style='color: green; margin: 10px 0;'>
                <strong>✓ User Created:</strong><br>
                Username: <code>$username</code><br>
                Password: <code>$password</code><br>
                Role: <code>$role</code>
              </div>";
    } else {
        echo "<div style='color: red;'>Error adding user '$username': " . mysqli_error($conn) . "</div>";
    }
}

echo "<h3>Resetting User Database...</h3>";

// Add Admin
create_user($conn, 'admin', 'admin123', 'admin');

// Add Customer
create_user($conn, 'user', 'user123', 'customer');

echo "<hr>";
echo "<strong>✅ Database Reset Complete.</strong><br><br>";
echo "<a href='login.php' style='font-size: 20px; font-weight: bold;'>Click here to Login</a>";
?>
