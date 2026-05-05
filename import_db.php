<?php
include 'mysql_DB/db.php';

$sql = file_get_contents('hms_db.sql');

$queries = array_filter(array_map('trim', explode(';', $sql)));

foreach ($queries as $query) {
    if (!empty($query) && !preg_match('/^--/', $query)) {
        if (mysqli_query($conn, $query)) {
            echo "Query executed successfully.\n";
        } else {
            echo "Error executing query: " . mysqli_error($conn) . "\n";
        }
    }
}

echo "Import completed.\n";
?>