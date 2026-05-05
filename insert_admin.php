<?php
include 'mysql_DB/db.php';

$username = 'admin';
$password = 'admin123';
$role = 'admin';
$full_name = 'Administrator';

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (username, password, role, full_name) VALUES ('$username', '$passwordHash', '$role', '$full_name')";

if (mysqli_query($conn, $query)) {
    echo "Admin user created successfully.";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>