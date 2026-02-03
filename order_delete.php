<?php
include "config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied");
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Check if order exists
    $check = mysqli_query($conn, "SELECT * FROM orders WHERE id = $id");
    if(mysqli_num_rows($check) > 0) {
        $sql = "DELETE FROM orders WHERE id = $id";
        if(mysqli_query($conn, $sql)) {
            header("Location: orders.php?msg=deleted");
            exit;
        } else {
            echo "Error deleting: " . mysqli_error($conn);
        }
    } else {
        echo "Order not found";
    }
} else {
    header("Location: orders.php");
    exit;
}
?>