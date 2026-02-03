<?php
include "config.php";
$result = mysqli_query($conn, "SHOW COLUMNS FROM orders");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row['Field'] . "<br>";
    }
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
