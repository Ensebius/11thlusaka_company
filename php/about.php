<?php
  require_once("db_connection.php"); // Include the database connection script

  if (!isset($_SESSION['user_type'])) {
     exit; // Terminate script execut]ghion if user type is not set
     header("location: logout.php");

     $currentHour = date('G');
     // Determine the appropriate greeting based on the time of day
     if ($currentHour >= 0 && $currentHour < 12) {
         $greeting = "Good morning";
     } elseif ($currentHour >= 12 && $currentHour < 18) {
         $greeting = "Good afternoon";
     } else {
         $greeting = "Good evening";
     }
  }
?>



<?php /*include '../incs/total_flights.php';*/?>
<?php /*include '../incs/total_bookings.php';*/?>
<?php /*include '../incs/total_passengers.php';*/?>
<?php /*include '../incs/total_tasks.php';*/?>
<?php include '../incs/total_users.php';?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" type="text/css" href="../css_dash/style.css">
  <?php include '../idlelogout.php';?>
  
  <title>Aircraft Booking Dashboard</title>
</head>
<body>
  <header>
    <?php include '../incs/header.php';?>
  </header>
  <?php include '../incs/nav.php';?>
   
  <main id="main-content">
    <div class="widget-container">

      <!-- Flight Overview Widget -->
      <div class="widget">
        <div class="pin"></div>
        <h4>About Us</h4>
        <p>The Zambia Air Force (ZAF) Aircraft Reservation Management System is likely a software platform or system designed to streamline and automate the booking and scheduling of aircraft used by the Zambia Air Force. This system would allow for efficient management of the fleet, ensuring that air force personnel can reserve aircraft for various missions, training exercises, or official tasks.</p>
      </div>


     
      
      

      

    </div>
  </main>
</body>
</html>
