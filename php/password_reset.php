<?php
require_once("db_connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve token, new password, and confirm password from the form
    $token = $_POST['token'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if the passwords match
    if ($new_password !== $confirm_password) {
        echo "<script>alert('Passwords do not match.');</script>";
        exit;
    }

    // Retrieve user_id associated with the token
    $stmt = $conn->prepare("SELECT user_id, created_at FROM password_reset_tokens WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $user_id = $row['user_id'];
        $created_at = strtotime($row['created_at']);
        $current_time = time();
        $time_difference = $current_time - $created_at;

        // Check if the token is created within the last 2 minutes
        if ($time_difference <= 120) { // 120 seconds = 2 minutes
            // Update the user's password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
            $update_stmt->bind_param("si", $hashed_password, $user_id);
            $update_stmt->execute();

            if ($update_stmt->affected_rows > 0) {
                echo "<script>alert('Password updated successfully.');</script>";
                // Optional: Delete the token from the database to prevent reuse
                $delete_stmt = $conn->prepare("DELETE FROM password_reset_tokens WHERE token = ?");
                $delete_stmt->bind_param("s", $token);
                $delete_stmt->execute();
            } else {
                echo "<script>alert('Failed to update password. Please try again later.');</script>";
            }
        } else {
            echo "<script>alert('Token has expired. Please request a new password reset token.');</script>";
        }
    } else {
        echo "<script>alert('Invalid token.');</script>";
    }

    // Close prepared statements
    $stmt->close();
    $update_stmt->close();
    $delete_stmt->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <!-- Include your CSS links here -->
    <link rel="stylesheet" type="text/css" href="../css/jquery-3.6.4.min.js">
    <link rel="stylesheet" type="text/css" href="../css_dash/style2.css">
    <?php include '../idlelogout.php';?>
    <style>
        /* Style for the form */
        form {
            width: 300px; /* Adjust the width as needed */
            margin: 0 auto; /* Center the form horizontally */
            padding: 20px;
            border: 2px solid #ccc; /* Add border */
            border-radius: 5px; /* Add border radius */
        }
        h2 {
        text-align: center;
            }

        /* Style for form labels */
        label {
            display: block; /* Ensure labels are on their own line */
            margin-bottom: 10px; /* Add spacing between labels */
        }

        /* Style for form input fields */
        input[type="password"] {
            width: 100%; /* Make input fields fill the width of the form */
            padding: 8px; /* Add padding */
            margin-bottom: 15px; /* Add spacing between input fields */
            border: 1px solid #ccc; /* Add border */
            border-radius: 3px; /* Add border radius */
        }
        /* Style for form input fields */
        input[type="text"] {
            width: 100%; /* Make input fields fill the width of the form */
            padding: 8px; /* Add padding */
            margin-bottom: 15px; /* Add spacing between input fields */
            border: 1px solid #ccc; /* Add border */
            border-radius: 3px; /* Add border radius */
        }






        /* Style for the submit button */
        button[type="submit"] {
            width: 100%; /* Make the button fill the width of the form */
            padding: 10px; /* Add padding */
            background-color: #007bff; /* Set background color */
            color: #fff; /* Set text color */
            border: none; /* Remove border */
            border-radius: 3px; /* Add border radius */
            cursor: pointer; /* Add cursor pointer */
        }

        /* Style for the alert messages */
        .alert {
            margin-top: 10px; /* Add spacing above the alert messages */
            padding: 10px; /* Add padding */
            background-color: #f8d7da; /* Set background color */
            border: 1px solid #f5c6cb; /* Add border */
            color: #721c24; /* Set text color */
            border-radius: 3px; /* Add border radius */
        }
    </style>
</head>
<body>
    <header>
        <?php include '../incs/header-restpassword.php';?>
    </header>
    
    <main id="main-content">
        <a href="admin_dashboard.php">Back to Dashboard</a>
        <h2>Change Password</h2>
        <form action="" method="post">
            <label for="Token">Token:</label>
            <input type="text" name="token" required><br><br>
            <label for="new_password">New Password:</label>
            <input type="password" name="new_password" required><br><br>
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" name="confirm_password" required><br><br>
            <button type="submit">Change Password</button>
            <p><a href="../index.php">Go to login page</a></p>
        </form>

    </main>

</body>
</html>
