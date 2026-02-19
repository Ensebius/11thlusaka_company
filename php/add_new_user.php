<?php
require_once("db_connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_svc_no = $_POST['svc_no'];
    $new_rank = $_POST['rank'];
    $new_firstname = $_POST['first_name'];
    $new_lastname = $_POST['last_name'];
    $new_unit = $_POST['unit'];
    $new_contact = $_POST['contact'];
    $new_email = $_POST['email'];
    $new_username = $_POST['username'];
    $new_password = $_POST['password'];
    $new_user_type = $_POST['user_type'];

    if (empty($new_firstname) || empty($new_lastname) || empty($new_contact) || empty($new_email) || empty($new_username) || empty($new_password) || empty($new_user_type)) {
        echo "All fields are required.";
    } else {
        // Generate token
        $token = bin2hex(random_bytes(32));

        // Hash the password
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

        // Prepare SQL statement
        $stmt = $conn->prepare("INSERT INTO users (svc_no,rank,first_name, last_name,unit, contact, email, username, password, user_type) VALUES (?, ?, ?, ?, ?, ?, ?,?,?,?)");
        $stmt->bind_param("ssssssssss", $new_svc_no, $new_rank, $new_firstname, $new_lastname, $new_unit, $new_contact, $new_email, $new_username, $hashed_password, $new_user_type);

        // Execute SQL statement
        if ($stmt->execute()) {
            // Insert token into password_reset_tokens table
            $stmt_token = $conn->prepare("INSERT INTO password_reset_tokens (user_id, token) VALUES (?, ?)");
            $user_id = $stmt->insert_id; // Get the ID of the inserted user
            $stmt_token->bind_param("is", $user_id, $token);

            if ($stmt_token->execute()) {
                echo "New user added successfully.";
            } else {
                echo "Error adding new user: " . $stmt_token->error;
            }
        } else {
            echo "Error adding new user: " . $stmt->error;
        }
    }
}

$conn->close();
?>
