<?php
require_once("db_connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        // Verify password using password_verify
        if (password_verify($password, $row['password'])) {
            // Assign user information to session variables
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['rank'] = $row['rank'];

            $_SESSION['first_name'] = $row['first_name'];
            $_SESSION['last_name'] = $row['last_name'];
            $_SESSION['unit'] = $row['unit'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['user_type'] = $row['user_type'];

            // Redirect to admin dashboard or appropriate page
            header("location:dashboard.php");
            exit(); // Ensure that script stops execution after redirection
        } else {
            // Invalid password, display an error message
            $error_message = "Invalid username or password";
            header("location: ../index.php");
        }
    } else {
        // Invalid username, display an error message
        $error_message = "Invalid username or password";
        header("location: ../index.php");
        
    }

    $stmt->close(); // Close the prepared statement
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    
</head>
<body>
    <h2>Login</h2>
    
    <?php
    if (isset($error_message)) {
        echo "<p>{$error_message}</p>";
    }
    ?>
</body>
</html>
