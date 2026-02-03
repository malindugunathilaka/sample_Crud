<?php
include "config.php";

echo "<h2>Database Debugger</h2>";
echo "<p>Connected to Database: <strong>gadget_shop</strong></p>";

// 1. Check if table 'users' exists
$result = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
if (mysqli_num_rows($result) > 0) {
    echo "<p style='color:green'>✓ Table 'users' exists.</p>";
} else {
    echo "<p style='color:red'>✕ Table 'users' DOES NOT EXIST.</p>";
    exit;
}

// 2. Dump all users
$sql = "SELECT id, username, password, role FROM users";
$result = mysqli_query($conn, $sql);

echo "<h3>Current Users in Database:</h3>";
if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='5' style='border-collapse:collapse;'>
            <tr><th>ID</th><th>Username</th><th>Password Hash</th><th>Role</th></tr>";
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>'{$row['username']}'</td>
                <td style='font-size:10px; font-family:monospace;'>{$row['password']}</td>
                <td>{$row['role']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red'>The 'users' table is EMPTY.</p>";
}

// 3. Test a manual query for 'admin'
$test_user = 'admin';
$check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$test_user'");
if (mysqli_num_rows($check) > 0) {
    echo "<p>Test Query: user 'admin' <strong>FOUND</strong> via PHP.</p>";
} else {
    echo "<p>Test Query: user 'admin' <strong>NOT FOUND</strong> via PHP.</p>";
}
echo "<br><a href='setup_users.php'>Run Setup Again</a>";
?>
