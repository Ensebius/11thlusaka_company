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

<?php include '../incs/total_users.php'; ?>
<?php include '../incs/total_boys.php'; ?>
<?php include '../incs/total_officers.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - 11th Lusaka Boys' Brigade</title>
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

    /* Container */
    .container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 20px;
    }

    /* Dashboard Header */
    .dashboard-header {
      text-align: center;
      margin-bottom: 40px;
      background: white;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
      position: relative;
      overflow: hidden;
    }

    .dashboard-header::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: linear-gradient(90deg, #3b82f6, #10b981, #f59e0b);
    }

    .dashboard-header h2 {
      color: #1e40af;
      font-size: 2.8rem;
      font-weight: 700;
      margin-bottom: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .dashboard-header h2::before {
      content: '\f3fd';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      color: #3b82f6;
      margin-right: 15px;
    }

    .dashboard-header p {
      color: #6b7280;
      font-size: 1.2rem;
      margin-bottom: 20px;
    }

    .dashboard-stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }

    .stat-item {
      text-align: center;
      padding: 20px;
      background: #f8fafc;
      border-radius: 15px;
      border: 2px solid #e5e7eb;
      transition: all 0.3s ease;
    }

    .stat-item:hover {
      transform: translateY(-3px);
      border-color: #3b82f6;
    }

    .stat-number {
      font-size: 2rem;
      font-weight: 700;
      color: #1e40af;
      display: block;
    }

    .stat-label {
      color: #6b7280;
      font-size: 0.9rem;
      margin-top: 5px;
    }

    /* Main Content */
    #main-content {
      background: white;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
      position: relative;
      overflow: hidden;
    }

    #main-content::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: linear-gradient(90deg, #3b82f6, #10b981);
    }

    /* Widget Container */
    .widget-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 30px;
      margin-top: 30px;
    }

    /* Widget Styles */
    .widget {
      background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
      border-radius: 20px;
      padding: 35px;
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
      top: 25px;
      right: 25px;
      width: 12px;
      height: 12px;
      background: #10b981;
      border-radius: 50%;
      box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
      70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
      100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    .widget h4 {
      color: #1e40af;
      font-size: 1.6rem;
      font-weight: 700;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
    }

    .widget h4::before {
      margin-right: 15px;
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      color: #3b82f6;
      font-size: 1.4rem;
    }

    /* Specific widget icons */
    .widget:nth-child(1) h4::before {
      content: '\f0c0'; /* users icon for officers */
    }

    .widget:nth-child(2) h4::before {
      content: '\f007'; /* user icon for boys */
    }

    .widget:nth-child(3) h4::before {
      content: '\f2bd'; /* user-shield icon for management */
    }

    .widget p {
      color: #6b7280;
      font-size: 1.1rem;
      margin-bottom: 25px;
      line-height: 1.6;
    }

    .widget-stats {
      background: #f8fafc;
      padding: 20px;
      border-radius: 12px;
      margin: 20px 0;
      border-left: 4px solid #3b82f6;
    }

    .widget-stats .stat-number {
      font-size: 2.2rem;
      font-weight: 700;
      color: #1e40af;
      display: block;
      margin-bottom: 5px;
    }

    .widget-stats .stat-label {
      color: #6b7280;
      font-size: 0.95rem;
    }

    .widget a {
      display: inline-flex;
      align-items: center;
      background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
      color: white;
      text-decoration: none;
      padding: 15px 30px;
      border-radius: 25px;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
      width: fit-content;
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
      margin-left: 10px;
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

    .admin-widget .widget-stats {
      background: rgba(255, 255, 255, 0.7);
      border-left-color: #f59e0b;
    }

    .admin-widget .stat-number {
      color: #92400e;
    }

    /* Footer */
    .footer {
      background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
      color: white;
      text-align: center;
      padding: 30px;
      margin-top: 40px;
      position: relative;
    }

    .footer::before {
      content: '';
      position: absolute;
      top: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 100px;
      height: 4px;
      background: linear-gradient(90deg, #60a5fa, #93c5fd);
    }

    .footer p {
      margin-bottom: 10px;
      font-weight: 500;
    }

    .footer .motto {
      font-style: italic;
      opacity: 0.9;
      font-size: 0.95rem;
    }

    /* Recent Activity Section */
    .recent-activity {
      background: white;
      border-radius: 20px;
      padding: 30px;
      margin-top: 30px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
      border-left: 5px solid #10b981;
    }

    .recent-activity h3 {
      color: #1e40af;
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
    }

    .recent-activity h3::before {
      content: '\f017';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      color: #10b981;
      margin-right: 12px;
    }

    .activity-list {
      list-style: none;
    }

    .activity-item {
      padding: 15px 0;
      border-bottom: 1px solid #e5e7eb;
      display: flex;
      align-items: center;
    }

    .activity-item:last-child {
      border-bottom: none;
    }

    .activity-icon {
      width: 40px;
      height: 40px;
      background: #f3f4f6;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 15px;
      color: #3b82f6;
    }

    .activity-content {
      flex: 1;
    }

    .activity-time {
      color: #6b7280;
      font-size: 0.9rem;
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
        font-size: 2.2rem;
      }

      .widget-container {
        grid-template-columns: 1fr;
        gap: 20px;
      }

      .container {
        margin: 20px auto;
        padding: 0 15px;
      }

      .dashboard-header,
      #main-content {
        padding: 25px;
      }

      .dashboard-stats {
        grid-template-columns: repeat(2, 1fr);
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
    <?php include '../incs/header.php'; ?>
    <div class="header-content">
      <div class="logo-section">
        <i class="fas fa-shield-alt" style="font-size: 2rem;"></i>
        <h1>11th Lusaka Boys' Brigade</h1>
      </div>
      <div class="user-info">
        
        <a href="logout.php" class="logout-btn">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </div>
    </div>
  </header>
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
  
  <div class="container fade-in">
    <!-- Dashboard Header -->
    <div class="dashboard-header">
      <h2>Company Dashboard</h2>
      <p>Welcome to the 11th Lusaka Boys' Brigade Management System</p>
      <div class="dashboard-stats">
        <div class="stat-item">
          <span class="stat-number"><?php echo isset($officers_count) ? $officers_count : ''; ?></span>
          <div class="stat-label">Officers</div>
        </div>
        <div class="stat-item">
          <span class="stat-number"><?php echo isset($boys_count) ? $boys_count : '45'; ?></span>
          <div class="stat-label">Boys</div>
        </div>
        <div class="stat-item">
          <span class="stat-number"><?php echo isset($events_count) ? $events_count : '8'; ?></span>
          <div class="stat-label">Events</div>
        </div>
        <div class="stat-item">
          <span class="stat-number"><?php echo isset($activities_count) ? $activities_count : '15'; ?></span>
          <div class="stat-label">Activities</div>
        </div>
      </div>
    </div>

    <main id="main-content">
      <div class="widget-container">

        <!-- Officers Widget -->
        <div class="widget">
          <div class="pin"></div>
          <h4>Officers Management</h4>
          <p>View and manage all company officers, their roles, and responsibilities within the organization.</p>
          <div class="widget-stats">
          <span class="stat-number"><?php echo isset($officers_count) ? $officers_count : ''; ?></span>

            <div class="stat-label">Total Officers</div>
          </div>
          <a href="officers.php">
            <i class="fas fa-eye"></i> View Details
          </a>
        </div>

        <!-- Boys Widget -->
        <div class="widget">
          <div class="pin"></div>
          <h4>Boys Registry</h4>
          <p>Access the complete registry of all boys in the company, including their progress and achievements.</p>
          <div class="widget-stats">
            <span class="stat-number"><?php echo isset($boys_count) ? $boys_count : '45'; ?></span>
            <div class="stat-label">Registered Boys</div>
          </div>
          <a href="boys.php">
            <i class="fas fa-users"></i> View Details
          </a>
        </div>

        <!-- Admin-specific Widget -->
        <?php if ($_SESSION['user_type'] == 'admin'): ?>
          <div class="widget admin-widget">
            <div class="pin"></div>
            <h4>System Management</h4>
            <p>Access advanced management features, user controls, and system administration tools.</p>
            <div class="widget-stats">
              <span class="stat-number"><?php echo isset($userCount) ? $userCount : '5'; ?></span>
              <div class="stat-label">System Users</div>
            </div>
            <a href="management_dashboard.php">
              <i class="fas fa-cogs"></i> Manage System
            </a>
          </div>
        <?php endif; ?>

      </div>

      <!-- Recent Activity Section -->
      <div class="recent-activity">
        <h3>Recent Activity</h3>
        <ul class="activity-list">
          <li class="activity-item">
            <div class="activity-icon">
              <i class="fas fa-user-plus"></i>
            </div>
            <div class="activity-content">
              <strong>New boy registered</strong><br>
              John Mwanza joined the company
            </div>
            <div class="activity-time">2 hours ago</div>
          </li>
          <li class="activity-item">
            <div class="activity-icon">
              <i class="fas fa-calendar"></i>
            </div>
            <div class="activity-content">
              <strong>Event scheduled</strong><br>
              Annual camp planning meeting
            </div>
            <div class="activity-time">1 day ago</div>
          </li>
          <li class="activity-item">
            <div class="activity-icon">
              <i class="fas fa-medal"></i>
            </div>
            <div class="activity-content">
              <strong>Badge awarded</strong><br>
              Leadership badge to Peter Banda
            </div>
            <div class="activity-time">3 days ago</div>
          </li>
          <li class="activity-item">
            <div class="activity-icon">
              <i class="fas fa-clipboard-check"></i>
            </div>
            <div class="activity-content">
              <strong>Attendance recorded</strong><br>
              Saturday meeting attendance updated
            </div>
            <div class="activity-time">1 week ago</div>
          </li>
        </ul>
      </div>
    </main>
  </div>
  
  <footer class="footer">
    <p>&copy; 2025 The Boys' Brigade, 11th Lusaka. All Rights Reserved.</p>
    <p class="motto">Sure & Steadfast - Building Tomorrow's Christian Leaders</p>
  </footer>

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
        }, index * 200);
      });

      // Animate stats
      const statNumbers = document.querySelectorAll('.stat-number');
      statNumbers.forEach(stat => {
        const finalValue = parseInt(stat.textContent);
        let currentValue = 0;
        const increment = finalValue / 50;
        
        const timer = setInterval(() => {
          currentValue += increment;
          if (currentValue >= finalValue) {
            stat.textContent = finalValue;
            clearInterval(timer);
          } else {
            stat.textContent = Math.floor(currentValue);
          }
        }, 30);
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