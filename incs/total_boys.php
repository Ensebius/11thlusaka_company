<?php
// This file should be included after db_connection.php
// Initialize the variable
$boys_count = 0;

// Query to count boys
$boyCountSql = "SELECT COUNT(*) AS boys_count FROM boys";
$boysCountResult = $conn->query($boyCountSql);

if ($boysCountResult) {
    $row = $boysCountResult->fetch_assoc();
    $boys_count = intval($row['boys_count']);
    $boysCountResult->free(); // Free the result set
} else {
    // Handle the query execution error
    error_log("Error executing boys count query: " . $conn->error);
    $boys_count = 0; // Set default value on error
}
?>
