<?php
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Function to generate a random token
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

// Function to get user_id by email
function getUserIdByEmail($email) {
    // Connect to your database 
    require_once("db_connection.php");
    

    // Prepare and execute the query to get user_id by email
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if any row is returned
    if ($result->num_rows > 0) {
        // Fetch user_id
        $row = $result->fetch_assoc();
        return $row['user_id'];
    } else {
        return false; // User not found
    }

    // Close connection
    $stmt->close();
    $conn->close();
}

// Function to insert or update the token into the password_reset_tokens table using user_id
function UpdateTokenInDatabase($token) {
    // Connect to your database 

    require_once("db_connection.php");



    

    // Check if the user already has a token in the database
    $stmt = $conn->prepare("SELECT * FROM password_reset_tokens WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // If the user already has a token, update it
    if ($result->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE password_reset_tokens SET token = ? WHERE user_id = ?");
        $stmt->bind_param("si", $token, $user_id);
    } else {
        // Otherwise, insert a new token
        $stmt = $conn->prepare("INSERT INTO password_reset_tokens (user_id, token) VALUES (?, ?)");
        $stmt->bind_param("is", $user_id, $token);
    }

    // Execute the query
    if ($stmt->execute() === TRUE) {
        return true;
    } else {
        return false;
    }

    // Close connection
    $stmt->close();
    $conn->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the email is provided
    if (isset($_POST['email'])) {
        $email = $_POST['email'];

        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Invalid email format";
            exit;
        }

        // Check if the email exists in the users table
        $user_id = getUserIdByEmail($email);

        if ($user_id !== false) {
            // Generate a random token
            $token = generateToken();

            // Insert or update the token into the password_reset_tokens table
            $tokenInserted = UpdateTokenInDatabase($token);

            if ($tokenInserted) {
                // Send email with the token
                $mail = new PHPMailer();
                // Configure PHPMailer (you need to replace these configurations with your own)
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'milimo840@gmail.com'; // Your Gmail address
                $mail->Password   = 'howlbladtddgpieu'; // Your Gmail password
                milimo
                $mail->SMTPSecure = 'ssl';
                $mail->Port       = 465;

                // Sender and recipient
                $mail->setFrom('enockschanda@gmail.com', 'Blood Bank Support Team');
                $mail->addAddress($email);
                
                // Email content
                $mail->isHTML(true);
                $mail->Subject = 'Password Reset';
                $mail->Body    = 'Your password reset token is: ' . $token;

                // Send email
                if ($mail->send()) {
                    // Redirect to password_reset.php
                    header("Location: password_reset.php");
                    exit;
                } else {
                    echo 'Email sending failed';
                }
            } else {
                echo "Failed to insert token into the database";
            }
        } else {
            echo "Email does not exist in the database";
        }
    } else {
        echo "Email not provided";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Password Reset</title>
</head>
<body>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        Email: <input type="text" name="email"><br>
        <input type="submit" value="Submit">
    </form>
</body>
</html>
