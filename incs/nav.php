
<nav>
      <ul>
        <li><a href="overview.php">Overview</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="contact_us.php">Contact</a></li>
        
        <?php 
              if($_SESSION['user_type'] == 'admin'){

                echo '<li><a href="user_details.php">User Management</a></li>';
                
            }
        ?>
        <li><a href="logout.php">logout</a></li>
      </ul>
</nav>