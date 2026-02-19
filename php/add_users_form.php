<?php
  require_once("db_connection.php"); // Include the database connection script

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
  <title>Add User</title>
  <style>
    /* Modal Overlay */
    #modal-overlay {
      display: block; /* Display modal overlay on page load */
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.7);
      z-index: 1000;
    }

    /* Modal Content */
    #modal {
      display: block; /* Display modal on page load */
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: white;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      border-radius: 8px;
      z-index: 1100;
      width: 80%;
      max-width: 600px;
    }

    /* Close Button */
    #modal-close {
      float: right;
      font-size: 1.5em;
      cursor: pointer;
    }

    /* Form Styling */
    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .form-group {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .form-group label {
      width: 150px;
      font-weight: bold;
    }

    .form-group input, .form-group select {
      flex: 1;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    button[type="submit"] {
      align-self: flex-end;
      padding: 10px 20px;
      background: #28a745;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    button[type="submit"]:hover {
      background: #218838;
    }
  </style>
</head>

<body>
  <header>
    <?php include '../incs/header.php'; ?>
  </header>
  <?php include '../incs/nav.php'; ?>
  <main>
    <!-- Modal Overlay -->
    <div id="modal-overlay"></div>

    <!-- Modal -->
    <div id="modal">
      <span id="modal-close">&times;</span>
      <form action="add_new_user.php" method="post">
        <h2>Add New User</h2>

        <div class="form-group">
          <label for="svc_no">Service Number:</label>
          <input type="text" id="svc_no" name="svc_no" placeholder="Enter Service number" required>
        </div>

        <div class="form-group">
          <label for="rank">Rank:</label>
          <input type="text" id="rank" name="rank" placeholder="Enter Rank" required>
        </div>

        <div class="form-group">
          <label for="first_name">First Name:</label>
          <input type="text" id="first_name" name="first_name" placeholder="Enter First Name" required>
        </div>

        <div class="form-group">
          <label for="last_name">Last Name:</label>
          <input type="text" id="last_name" name="last_name" placeholder="Enter Last Name" required>
        </div>

        <div class="form-group">
          <label for="unit">Unit:</label>
          <input type="text" id="unit" name="unit" placeholder="Enter Unit" required>
        </div>

        <div class="form-group">
          <label for="contact">Contact:</label>
          <input type="text" id="contact" name="contact" placeholder="Enter Contact" required>
        </div>

        <div class="form-group">
          <label for="email">Email:</label>
          <input type="email" id="email" name="email" placeholder="Enter Email" required>
        </div>

        <div class="form-group">
          <label for="username">Username:</label>
          <input type="text" id="username" name="username" placeholder="Enter Username" required>
        </div>

        <div class="form-group">
          <label for="password">Password:</label>
          <input type="text" id="password" name="password" placeholder="Enter Password" required>
        </div>

        <div class="form-group">
          <label for="user_type">Role:</label>
          <select id="user_type" name="user_type" required>
            <option value="admin">Admin</option>
            <option value="standard">Standard</option>
          </select>
        </div>

        <button type="submit">Add New User</button>
      </form>
    </div>
  </main>

  <script>
    // JavaScript to close modal and redirect to previous page
    const modal = document.getElementById('modal');
    const overlay = document.getElementById('modal-overlay');
    const closeModal = document.getElementById('modal-close');

    closeModal.addEventListener('click', () => {
      modal.style.display = 'none';
      overlay.style.display = 'none';
      window.history.back(); // Redirect to the previous page when modal is closed
    });

    overlay.addEventListener('click', () => {
      modal.style.display = 'none';
      overlay.style.display = 'none';
      window.history.back(); // Redirect to the previous page when overlay is clicked
    });
  </script>
</body>
</html>
