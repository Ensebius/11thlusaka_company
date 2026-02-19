<?php

// Include database connection
require 'db_connection.php';

// Include PHPMailer
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Function to generate a random token
function generateToken($length = 6) {
    return substr(base64_encode(random_bytes(5)), 0, $length);
}

// Function to get user_id by email
function getUserIdByEmail($email) {
    global $conn;

    // Prepare and execute the query to get user_id by email
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if any row is returned
    if ($result->num_rows > 0) {
        // Fetch user_id
        $row = $result->fetch_assoc();
        $user_id = $row['user_id'];
        $stmt->close();
        return $user_id;
    } else {
        $stmt->close();
        return false; // User not found
    }
}

// Function to insert or update the token into the password_reset_tokens table using user_id
function updateTokenInDatabase($token, $user_id) {
    global $conn;

    $now = date("Y-m-d H:i:s");

    // Check if the user already has a token in the database
    $stmt = $conn->prepare("SELECT * FROM password_reset_tokens WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // If the user already has a token, update it
    if ($result->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE password_reset_tokens SET token = ?, created_at = ? WHERE user_id = ?");
        $stmt->bind_param("ssi", $token, $now, $user_id);
    } else {
        // Otherwise, insert a new token
        $stmt = $conn->prepare("INSERT INTO password_reset_tokens (user_id, token, created_at) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $token, $now);
    }

    // Execute the query
    $stmt->execute();

    // Close statement
    $stmt->close();

    return true;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the email is provided
    if (isset($_POST['email'])) {
        $email = $_POST['email'];

        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<script>alert('Invalid email format');</script>";
            exit;
        }

        // Check if the email exists in the users table
        $user_id = getUserIdByEmail($email);

        if ($user_id !== false) {
            // Generate a random token
            $token = generateToken();

            // Insert or update the token into the password_reset_tokens table
            $tokenInserted = updateTokenInDatabase($token, $user_id);

            if ($tokenInserted) {
                // Send email with the token
                $mail = new PHPMailer();
                // Configure PHPMailer (you need to replace these configurations with your own)
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'enockschanda@gmail.com'; // Replace with your email address
                $mail->Password   = 'howlbladtddgpieu'; // Replace with your email password
                $mail->SMTPSecure = 'ssl';
                $mail->Port       = 465;

                // Sender and recipient
                $mail->setFrom('enockschanda@gmail.com', 'Flight Reservation Support Team'); // Replace with your email and name
                $mail->addAddress($email); // Recipient's email address

                // Email content
                $mail->isHTML(true);
                $mail->Subject = 'Password Reset';
                $mail->Body    = 'Your password reset token is: ' . htmlspecialchars($token);

                // Send email
                if ($mail->send()) {
                    // Redirect to password_reset.php
                    header("Location: password_reset.php");
                    exit;
                } else {
                    echo "<script>alert('Email sending failed');</script>";
                }
            } else {
                echo "<script>alert('Failed to insert token into the database');</script>";
            }
        } else {
            echo "<script>alert('Your email is not associated with any account');</script>";
        }
    } else {
        echo "<script>alert('Email not provided');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Password Reset</title>
    <link rel="stylesheet" type="text/css" href="../css_dash/style2.css">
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
        <h2>Password Reset</h2>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <label for="email">Email:</label>
            <input type="text" name="email"><br>
            <button type="submit">Reset Password</button>
        </form>
    </main>
</body>
</html>
