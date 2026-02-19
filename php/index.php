<?php
// Enable error reporting for debugging purposes
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include the database connection script
require_once("db_connection.php");

// Security check for user type
if (!isset($_SESSION['user_type'])) {
    header("location: logout.php");
    exit; // Terminate script execution after redirect
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="../css/jquery-3.6.4.min.js"></script>
    <link rel="stylesheet" type="text/css" href="../css_dash/style.css">
    <?php include '../idlelogout.php';?>
    <title>Dashboard</title>
    <style>
        /* Define the style for the popup modal */
        .popup {
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            z-index: 1; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            overflow: auto; /* Enable scroll if needed */
            background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
        }

        .popup-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
        }
    </style>
</head>
<body>
<header>
    <?php include '../incs/header.php';?>
</header>
<?php include '../incs/nav.php';?>
<!-- Include the dashboard content -->
<div>
    <main id="main-content">
        <a href="admin_dashboard.php">Back to Dashboard</a>
        <h2>Edit Users</h2>
        <form action="update_users.php" method="post">
            <?php
            // Retrieve all users from the database
            $sql = "SELECT * FROM users";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo '<table>';
                echo '<tr><th>Select</th><th>First Name</th><th>Last Name</th><th>Contact</th><th>Email</th><th>Username</th><th>User Type</th><th>Delete</th></tr>';

                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td><input type="checkbox" name="user_ids[]" value="' . $row['user_id'] . '"></td>';
                    echo '<td>' . $row['first_name'] . '</td>';
                    echo '<td>' . $row['last_name'] . '</td>';
                    echo '<td>' . $row['contact'] . '</td>';
                    echo '<td>' . $row['email'] . '</td>';
                    echo '<td>' . $row['username'] . '</td>';
                    echo '<td><select name="user_type[' . $row['user_id'] . ']">
                            <option value="admin" ' . ($row['user_type'] === 'admin' ? 'selected' : '') . '>Admin</option>
                            <option value="standard" ' . ($row['user_type'] === 'standard' ? 'selected' : '') . '>Standard</option>
                          </select>
                        </td>';
                    echo '<td><button type="submit" name="delete_user_id" value="' . $row['user_id'] . '">Delete</button></td>';
                    echo '</tr>';
                }
                echo '</table>';
                echo '<button type="button" id="openEditBtn">Edit Selected Users</button>';
                echo  " ";
                echo '<button><a href="add_users_form.php">Add User</a></button>';
            } else {
                // Handle case where no users are found
            }
            ?>
        </form>
    </main>
</div>

<!-- Popup Modal for Editing Users -->
<div id="editPopup" class="popup">
    <div class="popup-content">
        <!-- Form to edit user details will be loaded here via AJAX -->
    </div>
</div>

<script>
    // Function to open the edit popup
    function openEditPopup() {
        // Show the popup modal
        console.log("Opening edit popup");
        document.getElementById("editPopup").style.display = "block";

        // Make AJAX request to fetch the form for editing users
        $.ajax({
            url: "edit_users_form.php", // The script that generates the edit form
            type: "POST",
            data: $("form").serialize(), // Send form data if needed
            success: function(response) {
                console.log("Received response:", response);
                $(".popup-content").html(response); // Load the form into the popup content
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", error);
            }
        });
    }

    // Function to close the edit popup
    function closeEditPopup() {
        // Hide the popup modal
        console.log("Closing edit popup");
        document.getElementById("editPopup").style.display = "none";
    }

    // Add event listeners when the document is loaded
    $(document).ready(function() {
        // Open edit popup when the button is clicked
        $("#openEditBtn").click(openEditPopup);
        
        // Close edit popup when the cancel button is clicked
        $("#cancelEditBtn").click(closeEditPopup);
    });
</script>

</body>
</html>
