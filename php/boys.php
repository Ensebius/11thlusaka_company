<?php
require_once("db_connection.php");

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("location: logout.php");
    exit;
}

// Initialize status counts
$statusCounts = [
    "Active" => 0,
    "Inactive" => 0,
];

// Fetch boys status count
$sql = "SELECT status, COUNT(*) as count FROM boys GROUP BY status";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $statusCounts[$row['status']] = $row['count'];
}

// Get total count
$totalBoys = array_sum($statusCounts);

// Get current hour for greeting
$currentHour = date('G');
if ($currentHour >= 0 && $currentHour < 12) {
    $greeting = "Good morning";
} elseif ($currentHour >= 12 && $currentHour < 18) {
    $greeting = "Good afternoon";
} else {
    $greeting = "Good evening";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boys - 11th Lusaka Boys' Brigade</title>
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

        /* Page Header */
        .page-header {
            background: white;
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #3b82f6, #10b981, #f59e0b);
        }

        .page-header h2 {
            color: #1e40af;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .page-header h2::before {
            content: '\f0c0';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: #3b82f6;
            margin-right: 15px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
        }

        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
        }

        .stat-card.total::before {
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
        }

        .stat-card.active::before {
            background: linear-gradient(90deg, #10b981, #34d399);
        }

        .stat-card.inactive::before {
            background: linear-gradient(90deg, #ef4444, #f87171);
        }

        .stat-card .icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 2rem;
        }

        .stat-card.total .icon {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            color: #3b82f6;
        }

        .stat-card.active .icon {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #10b981;
        }

        .stat-card.inactive .icon {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #ef4444;
        }

        .stat-card h3 {
            color: #1e40af;
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .stat-card .count {
            font-size: 3rem;
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 10px;
        }

        .stat-card .label {
            color: #6b7280;
            font-size: 1rem;
            font-weight: 500;
        }

        /* Action Button */
        .action-container {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            color: white;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
        }

        .action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(59, 130, 246, 0.4);
            color: white;
            text-decoration: none;
        }

        .action-btn i {
            margin-right: 10px;
        }

        /* Table Styles */
        .table-container {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            position: relative;
        }

        .table-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #3b82f6, #10b981);
        }

        .boys-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .boys-table th {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            color: #1e40af;
            font-weight: 700;
            text-align: left;
            padding: 20px 15px;
            border-bottom: 3px solid #e5e7eb;
            font-size: 1rem;
        }

        .boys-table td {
            padding: 18px 15px;
            border-bottom: 1px solid #e5e7eb;
            color: #4b5563;
            font-weight: 500;
        }

        .boys-table tr:hover {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            transform: scale(1.01);
            transition: all 0.3s ease;
        }

        .boys-table .btn-view {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
        }

        .boys-table .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
            color: white;
            text-decoration: none;
        }

        .boys-table .btn-view i {
            margin-right: 8px;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            text-align: center;
            display: inline-block;
            min-width: 80px;
        }

        .status-active {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
            border: 2px solid #10b981;
        }

        .status-inactive {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border: 2px solid #ef4444;
        }

        .empty-message {
            text-align: center;
            padding: 40px;
            color: #6b7280;
            font-style: italic;
            font-size: 1.1rem;
        }

        /* Breadcrumb */
        .breadcrumb {
            background: #f8fafc;
            padding: 15px 0;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 30px;
        }

        .breadcrumb-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .breadcrumb a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
        }

        .breadcrumb a:hover {
            color: #1e40af;
        }

        .breadcrumb span {
            color: #6b7280;
            margin: 0 10px;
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

            .page-header h2 {
                font-size: 2rem;
            }

            .container {
                margin: 20px auto;
                padding: 0 15px;
            }

            .page-header,
            .table-container {
                padding: 25px;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }

            .boys-table {
                display: block;
                overflow-x: auto;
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

   
    <nav>
        <div class="nav-container">
            <ul class="nav-links" id="navLinks">
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="officers.php"><i class="fas fa-user-tie"></i> Officers</a></li>
                <li><a href="boys.php" class="active"><i class="fas fa-users"></i> Boys</a></li>
                <li><a href="events.php"><i class="fas fa-calendar"></i> Events</a></li>
                <li><a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
                <?php if(isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin'): ?>
                <li><a href="admin.php"><i class="fas fa-cog"></i> Admin</a></li>
                <?php endif; ?>
            </ul>
            <button class="mobile-toggle" onclick="toggleMobileNav()">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="breadcrumb-content">
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <span>/</span>
            <span>Boys</span>
        </div>
    </div>

    <div class="container fade-in">
        <!-- Page Header -->
        <div class="page-header">
            <h2>Boys</h2>
            <p>Manage and view all boys in the 11th Lusaka Boys' Brigade Company.</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-container">
            <div class="stat-card total">
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Total Boys</h3>
                <div class="count"><?php echo $totalBoys; ?></div>
                <div class="label">Registered boys</div>
            </div>
            
            <div class="stat-card active">
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3>Active Boys</h3>
                <div class="count"><?php echo $statusCounts["Active"] ?? 0; ?></div>
                <div class="label">Currently active</div>
            </div>
            
            <div class="stat-card inactive">
                <div class="icon">
                    <i class="fas fa-pause-circle"></i>
                </div>
                <h3>Inactive Boys</h3>
                <div class="count"><?php echo $statusCounts["Inactive"] ?? 0; ?></div>
                <div class="label">Currently inactive</div>
            </div>
        </div>

        <!-- Action Button -->
        <div class="action-container">
            <a href="add_boy.php" class="action-btn">
                <i class="fas fa-user-plus"></i> Add New Boy
            </a>
        </div>

        <!-- Boys Table -->
        <div class="table-container">
            <table class="boys-table">
                <thead>
                    <tr>
                        <th>Boy ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Section</th>
                        <th>Date Joined</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM boys ORDER BY first_name ASC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['boy_id']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['first_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['last_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['section']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['date_joined']) . "</td>";
                            echo "<td><span class='status-badge status-" . strtolower($row['status']) . "'>" . htmlspecialchars($row['status']) . "</span></td>";
                            echo "<td><a href='boy_details.php?boy_id=" . urlencode($row['boy_id']) . "' class='btn-view'><i class='fas fa-eye'></i> View Details</a></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo '<tr><td colspan="7" class="empty-message">No boys registered yet.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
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

        // Add loading animation to stats
        window.addEventListener('load', function() {
            const statNumbers = document.querySelectorAll('.count');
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

<?php
$conn->close();
?>