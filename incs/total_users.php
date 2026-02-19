<?php
// This file should be included after db_connection.php
// Initialize the variable
$users_count = 0;

// Query to count users (assuming you have a users table)
$userCountSql = "SELECT COUNT(*) as users_count FROM users";
$usersCountResult = $conn->query($userCountSql);

if ($usersCountResult) {
    $row = $usersCountResult->fetch_assoc();
    $users_count = intval($row['users_count']);
    $usersCountResult->free(); // Free the result set
} else {
    // Handle the query execution error
    error_log("Error executing users count query: " . $conn->error);
    $users_count = 0; // Set default value on error
}
?>
