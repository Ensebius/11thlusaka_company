<?php

// Assuming the user's first name is stored in $_SESSION['first_name']

$rank = isset($_SESSION['rank']) ? $_SESSION['rank'] : "";
$firstName = isset($_SESSION['first_name']) ? $_SESSION['first_name'] : "";
$lastname = isset($_SESSION['last_name']) ? $_SESSION['last_name'] : "";

// Get the current hour in 24-hour format
$currentHour = date('G');

// Determine the appropriate greeting based on the time of day
if ($currentHour >= 3 && $currentHour < 11) {
    $greeting = "Good Morning";
} elseif ($currentHour > 11 && $currentHour < 18) {
    $greeting = "Good Afternoon";
} else {
    $greeting = "Good Evening";
}

?>



<?php 
      
            if($_SESSION['user_type'] == 'admin'){
                echo '<h3 align="left" style="margin-left:20px;">Admin Dashboard</h3>';

            }elseif ($_SESSION['user_type'] == 'standard'){
                echo '<h3 align="left" style="margin-left:20px;"> User Dashboard</h3>';

            }
  ?>
<p align='right' style='margin-right: 50px; margin-top: -40px;'>
   <?php 
echo $greeting . ", " . strtoupper($firstName) . " " . strtoupper($lastname) . " " . strtoupper($rank); 
?><br>

    
</p>
