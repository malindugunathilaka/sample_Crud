<?php
include "config.php";

// Check if admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
     header("Location: login.php");
     exit;
}

if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // Check if products exist in category
    $check = mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE category_id = $id");
    $data = mysqli_fetch_assoc($check);
    if($data['total'] > 0) {
        die("Cannot delete category. It has " . $data['total'] . " products linked to it. Delete products first.");
    }
    
    $sql = "DELETE FROM categories WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        header("Location: categories.php?msg=deleted");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
