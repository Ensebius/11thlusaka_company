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
    // Connect to your database (replace these details with your own)
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "bbm";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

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
        $conn->close();
        return $user_id;
    } else {
        $stmt->close();
        $conn->close();
        return false; // User not found
    }
}

// Function to insert or update the token into the password_reset_tokens table using user_id
function updateTokenInDatabase($token, $user_id) {
    // Connect to your database (replace these details with your own)
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "bbm";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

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
    $stmt->execute();

    // Close connection
    $stmt->close();
    $conn->close();

    return true;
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
            $tokenInserted = updateTokenInDatabase($token, $user_id);

            if ($tokenInserted) {
                // Send email with the token
                $mail = new PHPMailer();
                // Configure PHPMailer (you need to replace these configurations with your own)
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'enockschanda@gmail.com';
                $mail->Password   = 'howlbladtddgpieu';
                $mail->SMTPSecure = 'ssl';
                $mail->Port       = 465;

                // Sender and recipient
                $mail->setFrom('enockschanda@gmail.com', 'Blood Bank Support Team');
                $mail->addAddress('enockschanda@gmail.com', 'Moses Milimo');
                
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
