<?php
session_start();


$conn = mysqli_connect("localhost", "root", "", "gadget_shop");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// else echo "<p> successfully connected in to DB </p>";
?>
