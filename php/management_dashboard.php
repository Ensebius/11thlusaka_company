<?php
  require_once("db_connection.php"); // Include the database connection script

  if (!isset($_SESSION['user_type'])) {
     exit; // Terminate script execution if user type is not set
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

<?php include '../incs/total_users.php';?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Management Dashboard - 11th Lusaka Boys' Brigade</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <?php include '../idlelogout.php';?>
  
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', Arial, sans-serif;
      line-height: 1.6;
      color: #333;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
    }

    /* Header Styles */
    header {
      background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
      color: white;
      padding: 20px 0;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .header-content {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo-section {
      display: flex;
      align-items: center;
    }

    .logo-section h1 {
      font-size: 1.8rem;
      font-weight: 700;
      margin-left: 15px;
    }

    .user-info {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .greeting {
      font-size: 1.1rem;
      opacity: 0.9;
    }

    .logout-btn {
      background: rgba(255, 255, 255, 0.2);
      color: white;
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 25px;
      font-weight: 500;
      transition: all 0.3s ease;
      border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .logout-btn:hover {
      background: rgba(255, 255, 255, 0.3);
      transform: translateY(-2px);
      color: white;
      text-decoration: none;
    }

    /* Navigation Styles */
    nav {
      background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
      padding: 0;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .nav-container {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      align-items: center;
    }

    .nav-links {
      display: flex;
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .nav-links li {
      position: relative;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      padding: 18px 25px;
      display: block;
      font-weight: 500;
      transition: all 0.3s ease;
      border-bottom: 3px solid transparent;
    }

    .nav-links a:hover {
      background: rgba(255, 255, 255, 0.1);
      border-bottom: 3px solid #60a5fa;
      transform: translateY(-2px);
    }

    .nav-links a.active {
      background: rgba(255, 255, 255, 0.2);
      border-bottom: 3px solid #60a5fa;
    }

    /* Mobile Navigation */
    .mobile-toggle {
      display: none;
      background: none;
      border: none;
      color: white;
      font-size: 1.5rem;
      padding: 15px 20px;
      cursor: pointer;
    }

    /* Main Content */
    #main-content {
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 20px;
    }

    .dashboard-header {
      text-align: center;
      margin-bottom: 40px;
    }

    .dashboard-header h2 {
      color: #1e40af;
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .dashboard-header p {
      color: #6b7280;
      font-size: 1.1rem;
    }

    /* Widget Container */
    .widget-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 30px;
      margin-top: 40px;
    }

    /* Widget Styles */
    .widget {
      background: white;
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      border: 1px solid #e5e7eb;
    }

    .widget::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: linear-gradient(90deg, #3b82f6, #10b981, #f59e0b);
    }

    .widget:hover {
      transform: translateY(-8px);
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    }

    .widget .pin {
      position: absolute;
      top: 20px;
      right: 20px;
      width: 12px;
      height: 12px;
      background: #10b981;
      border-radius: 50%;
      box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }

    .widget h4 {
      color: #1e40af;
      font-size: 1.5rem;
      font-weight: 700;
      margin-bottom: 15px;
      display: flex;
      align-items: center;
    }

    .widget h4::before {
      margin-right: 12px;
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      color: #3b82f6;
      font-size: 1.3rem;
    }

    /* Specific widget icons */
    .widget:nth-child(1) h4::before {
      content: '\f0c0'; /* users icon for officers */
    }

    .widget:nth-child(2) h4::before {
      content: '\f007'; /* user icon for boys */
    }

    .widget:nth-child(3) h4::before {
      content: '\f2bd'; /* user-shield icon for admin */
    }

    .widget p {
      color: #6b7280;
      font-size: 1rem;
      margin-bottom: 20px;
      line-height: 1.6;
    }

    .widget p:first-of-type {
      font-size: 1.1rem;
      font-weight: 600;
      color: #374151;
    }

    .widget a {
      display: inline-flex;
      align-items: center;
      background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
      color: white;
      text-decoration: none;
      padding: 12px 25px;
      border-radius: 25px;
      font-weight: 500;
      transition: all 0.3s ease;
      box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
    }

    .widget a:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
      color: white;
      text-decoration: none;
    }

    .widget a::after {
      content: '\f061';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      margin-left: 8px;
      transition: transform 0.3s ease;
    }

    .widget a:hover::after {
      transform: translateX(3px);
    }

    /* Admin Widget Special Styling */
    .admin-widget {
      background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
      border-left: 5px solid #f59e0b;
    }

    .admin-widget h4 {
      color: #92400e;
    }

    .admin-widget .pin {
      background: #f59e0b;
      box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2);
    }

    .admin-widget a {
      background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
      box-shadow: 0 5px 15px rgba(245, 158, 11, 0.3);
    }

    .admin-widget a:hover {
      box-shadow: 0 8px 25px rgba(245, 158, 11, 0.4);
    }

    /* Stats Display */
    .stat-number {
      font-size: 2.5rem;
      font-weight: 700;
      color: #1e40af;
      display: block;
      margin: 10px 0;
    }

    .admin-widget .stat-number {
      color: #92400e;
    }

    /* Quick Actions Section */
    .quick-actions {
      background: white;
      border-radius: 20px;
      padding: 30px;
      margin-top: 40px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
      border-left: 5px solid #10b981;
    }

    .quick-actions h3 {
      color: #1e40af;
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
    }

    .quick-actions h3::before {
      content: '\f0ae';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      color: #10b981;
      margin-right: 12px;
    }

    .action-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin-top: 20px;
    }

    .action-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      background: #f8fafc;
      color: #374151;
      text-decoration: none;
      padding: 15px 20px;
      border-radius: 12px;
      font-weight: 500;
      transition: all 0.3s ease;
      border: 2px solid #e5e7eb;
    }

    .action-btn:hover {
      background: #3b82f6;
      color: white;
      transform: translateY(-2px);
      text-decoration: none;
      border-color: #3b82f6;
    }

    .action-btn i {
      margin-right: 8px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .mobile-toggle {
        display: block;
      }

      .nav-links {
        display: none;
        flex-direction: column;
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background: #1e40af;
      }

      .nav-links.active {
        display: flex;
      }

      .header-content {
        flex-direction: column;
        gap: 15px;
      }

      .dashboard-header h2 {
        font-size: 2rem;
      }

      .widget-container {
        grid-template-columns: 1fr;
        gap: 20px;
      }

      #main-content {
        margin: 20px auto;
        padding: 0 15px;
      }

      .action-grid {
        grid-template-columns: 1fr;
      }
    }

    /* Loading animation */
    .fade-in {
      animation: fadeIn 1s ease-in;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <header>
    <?php include '../incs/header.php';?>
    <div class="header-content">
      <div class="logo-section">
        <i class="fas fa-shield-alt" style="font-size: 2rem;"></i>
        <h1>11th Lusaka Boys' Brigade</h1>
      </div>
      <div class="user-info">
        <span class="greeting">
          <?php echo isset($greeting) ? $greeting : 'Welcome'; ?>, 
          <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'User'; ?>
        </span>
        <a href="logout.php" class="logout-btn">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </div>
    </div>
  </header>

  <?php include '../incs/nav.php';?>
  <nav>
    <div class="nav-container">
      <ul class="nav-links" id="navLinks">
        <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="officers.php"><i class="fas fa-user-tie"></i> Officers</a></li>
        <li><a href="boys.php"><i class="fas fa-users"></i> Boys</a></li>
        <li><a href="events.php"><i class="fas fa-calendar"></i> Events</a></li>
        <li><a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
        <?php if($_SESSION['user_type'] == 'admin'): ?>
        <li><a href="admin.php"><i class="fas fa-cog"></i> Admin</a></li>
        <?php endif; ?>
      </ul>
      <button class="mobile-toggle" onclick="toggleMobileNav()">
        <i class="fas fa-bars"></i>
      </button>
    </div>
  </nav>
   
  <main id="main-content" class="fade-in">
    <div class="dashboard-header">
      <h2>Management Dashboard</h2>
      <p>Welcome to the 11th Lusaka Boys' Brigade Management System</p>
    </div>

    <div class="widget-container">
      <!-- Officers Widget -->
      <div class="widget">
        <div class="pin"></div>
        <h4>Add Officers</h4>
        <span class="stat-number"><?php echo isset($officer_count) ? $officer_count : '0'; ?></span>
        <p>Manage and add new officers to the company</p>
        <a href="add_officers.php">
          <i class="fas fa-plus"></i> Add New Officer
        </a>
      </div>

      <!-- Boys Widget -->
      <div class="widget">
        <div class="pin"></div>
        <h4>Add Boys</h4>
        <span class="stat-number"><?php echo isset($boys_count) ? $boys_count : '0'; ?></span>
        <p>Register new boys and manage existing members</p>
        <a href="add_boys.php">
          <i class="fas fa-user-plus"></i> Add New Boy
        </a>
      </div>

      <!-- Admin-specific Widget -->
      <?php if($_SESSION['user_type'] == 'admin'): ?>
      <div class="widget admin-widget">
        <div class="pin"></div>
        <h4>System Users</h4>
        <span class="stat-number"><?php echo isset($userCount) ? $userCount : '0'; ?></span>
        <p>Manage system users and permissions</p>
        <a href="user_details.php">
          <i class="fas fa-users-cog"></i> Manage Users
        </a>
      </div>
      <?php endif; ?>
    </div>

    <!-- Quick Actions Section -->
    <div class="quick-actions">
      <h3>Quick Actions</h3>
      <div class="action-grid">
        <a href="attendance.php" class="action-btn">
          <i class="fas fa-clipboard-check"></i>
          Take Attendance
        </a>
        <a href="add_event.php" class="action-btn">
          <i class="fas fa-calendar-plus"></i>
          Create Event
        </a>
        <a href="reports.php" class="action-btn">
          <i class="fas fa-file-alt"></i>
          Generate Report
        </a>
        <a href="announcements.php" class="action-btn">
          <i class="fas fa-bullhorn"></i>
          Make Announcement
        </a>
        <a href="badges.php" class="action-btn">
          <i class="fas fa-medal"></i>
          Award Badges
        </a>
        <a href="settings.php" class="action-btn">
          <i class="fas fa-cog"></i>
          Settings
        </a>
      </div>
    </div>
  </main>

  <script>
    function toggleMobileNav() {
      const navLinks = document.getElementById('navLinks');
      navLinks.classList.toggle('active');
    }

    // Add loading animation to widgets
    window.addEventListener('load', function() {
      const widgets = document.querySelectorAll('.widget');
      widgets.forEach((widget, index) => {
        setTimeout(() => {
          widget.style.opacity = '0';
          widget.style.transform = 'translateY(20px)';
          widget.style.transition = 'all 0.6s ease';
          
          setTimeout(() => {
            widget.style.opacity = '1';
            widget.style.transform = 'translateY(0)';
          }, 100);
        }, index * 150);
      });
    });

    // Auto-hide mobile nav when clicking outside
    document.addEventListener('click', function(event) {
      const navLinks = document.getElementById('navLinks');
      const mobileToggle = document.querySelector('.mobile-toggle');
      
      if (!navLinks.contains(event.target) && !mobileToggle.contains(event.target)) {
        navLinks.classList.remove('active');
      }
    });
  </script>
</body>
</html>