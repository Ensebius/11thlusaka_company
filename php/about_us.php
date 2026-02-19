<?php
  require_once("db_connection.php"); // Include the database connection script

  if (!isset($_SESSION['user_type'])) {
     exit; // Terminate script execution after redirect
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

    <?php include '../incs/total_blood.php';?>
    <?php include '../incs/total_users.php';?>
    <?php include '../incs/total_donors.php';?>
    <?php include '../incs/total_tasks.php';?>
    <?php include '../idlelogout.php';?>


<!DOCTYPE html>
<html lang="en">
<head>
  
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" type="text/css" href="../css_dash/style.css">
  

  
  <title>Overview Dashboard</title>
  
<body>
  <header>
    <?php include '../incs/header.php';?>
  </header>
    <?php include '../incs/nav.php';?>
   

  <main id="main-content">

  <div class="widget-contact" style="padding-top: 50px">
      <div class="widget">
      <h4>ABOUT US</h4>
      <p >This blood bank serve as vital pillars within the healthcare infrastructure, playing a crucial role in enhancing patient care and bolstering public health. The multifaceted activities encompass the collection, testing, processing, storage, and distribution of blood.  By fostering a culture of voluntary blood donation, individuals become instrumental contributors to this life-saving cause. Their selfless contributions not only aid in emergencies, surgeries, and medical treatments but also serve as a cornerstone in the collective effort to combat a spectrum of health conditions. In times of crisis or routine medical procedures, the blood bank stand as a resilient support system, underscoring the profound impact of community involvement and emphasizing the interconnectedness of individuals in sustaining the well-being of society.</p>
      
      </div>

      
  </div>
  

</main>

</body>

</html>
