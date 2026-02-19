<?php
require_once("db_connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_ids'])) {
    $user_ids = $_POST['user_ids'];

    // Delete selected users from the database
    $user_ids_str = implode(',', $user_ids); // Convert array to comma-separated string
    $sql = "DELETE FROM users WHERE user_id IN ($user_ids_str)";

    if ($conn->query($sql) === TRUE) {
        header("location: add_edit_users.php"); // Redirect back to the user edit page
    } else {
        echo "Error deleting users: " . $conn->error;
    }
}

$conn->close();
?>
