<?php
// This file should be included after db_connection.php
// Initialize the variable
$officers_count = 0;

// Query to count officers
$officerCountSql = "SELECT COUNT(*) as officers_count FROM officers";
$officersCountResult = $conn->query($officerCountSql);

if ($officersCountResult) {
    $row = $officersCountResult->fetch_assoc();
    $officers_count = intval($row['officers_count']);
    $officersCountResult->free(); // Free the result set
} else {
    // Handle the query execution error
    error_log("Error executing officers count query: " . $conn->error);
    $officers_count = 0; // Set default value on error
}
?>
