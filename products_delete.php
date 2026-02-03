<?php
include "config.php";

// Security: Check for Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied");
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Check if product exists first
    $check_sql = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($result) > 0) {
        $sql = "DELETE FROM products WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            // Success
            header("Location: products_list.php?msg=deleted");
            exit;
        } else {
            echo "Error deleting record: " . mysqli_error($conn);
        }
    } else {
        echo "Product not found.";
    }
} else {
    header("Location: products_list.php");
    exit;
}
?>
