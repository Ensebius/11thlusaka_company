<?php
require_once("php/db_connection.php");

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

// Get section counts
$sectionCounts = [
    "Anchor" => 0,
    "Junior" => 0,
    "Company" => 0,
    "Senior" => 0,
];

$sectionSql = "SELECT section, COUNT(*) as count FROM boys GROUP BY section";
$sectionResult = $conn->query($sectionSql);

while ($row = $sectionResult->fetch_assoc()) {
    if (isset($sectionCounts[$row['section']])) {
        $sectionCounts[$row['section']] = $row['count'];
    }
}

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
    <title>Boys Registry - 11th Lusaka Boys' Brigade</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php include 'idlelogout.php';?>
    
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
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
        }

        .stat-card.active::before {
            background: linear-gradient(90deg, #10b981, #34d399);
        }

        .stat-card.inactive::before {
            background: linear-gradient(90deg, #ef4444, #f87171);
        }

        .stat-card.anchor::before {
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
        }

        .stat-card.junior::before {
            background: linear-gradient(90deg, #10b981, #34d399);
        }

        .stat-card.company::before {
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
        }

        .stat-card.senior::before {
            background: linear-gradient(90deg, #8b5cf6, #a78bfa);
        }

        .stat-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .stat-card.active .icon {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #10b981;
        }

        .stat-card.inactive .icon {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #ef4444;
        }

        .stat-card.anchor .icon {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            color: #3b82f6;
        }

        .stat-card.junior .icon {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #10b981;
        }

        .stat-card.company .icon {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #f59e0b;
        }

        .stat-card.senior .icon {
            background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);
            color: #8b5cf6;
        }

        .stat-card h3 {
            color: #1e40af;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .stat-card .count {
            font-size: 2rem;
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 5px;
        }

        .stat-card .label {
            color: #6b7280;
            font-size: 0.9rem;
        }

        /* Action Button */
        .action-container {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
            gap: 15px;
        }

        .action-btn {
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

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
            color: white;
            text-decoration: none;
        }

        .action-btn.secondary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
        }

        .action-btn.secondary:hover {
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        }

        .action-btn i {
            margin-right: 8px;
        }

        /* Search and Filter */
        .search-filter-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .filter-select {
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 1rem;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-select:focus {
            outline: none;
            border-color: #3b82f6;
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
            background: #f8fafc;
            color: #1e40af;
            font-weight: 600;
            text-align: left;
            padding: 15px;
            border-bottom: 2px solid #e5e7eb;
        }

        .boys-table td {
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
            color: #4b5563;
        }

        .boys-table tr:hover {
            background: #f8fafc;
        }

        .boys-table .btn-view {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .boys-table .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
            color: white;
            text-decoration: none;
        }

        .boys-table .btn-view i {
            margin-right: 5px;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 15px;
            font-weight: 500;
            font-size: 0.85rem;
            text-align: center;
        }

        .status-active {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
        }

        .status-inactive {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
        }

        .section-badge {
            padding: 6px 12px;
            border-radius: 15px;
            font-weight: 500;
            font-size: 0.85rem;
            text-align: center;
        }

        .section-anchor {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            color: #1e40af;
        }

        .section-junior {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
        }

        .section-company {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #92400e;
        }

        .section-senior {
            background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);
            color: #5b21b6;
        }

        .empty-message {
            text-align: center;
            padding: 30px;
            color: #6b7280;
            font-style: italic;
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
                grid-template-columns: repeat(2, 1fr);
            }

            .action-container {
                flex-direction: column;
            }

            .search-filter-container {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                min-width: auto;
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
        <?php include 'incs/header.php'; ?>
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

    <?php include 'incs/nav.php'; ?>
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
            <span>Boys Registry</span>
        </div>
    </div>

    <div class="container fade-in">
        <!-- Page Header -->
        <div class="page-header">
            <h2>Boys Registry</h2>
            <p>Manage and view all boys in the 11th Lusaka Boys' Brigade Company across all sections.</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-container">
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

            <div class="stat-card anchor">
                <div class="icon">
                    <i class="fas fa-anchor"></i>
                </div>
                <h3>Anchor Boys</h3>
                <div class="count"><?php echo $sectionCounts["Anchor"] ?? 0; ?></div>
                <div class="label">Ages 5-8</div>
            </div>

            <div class="stat-card junior">
                <div class="icon">
                    <i class="fas fa-child"></i>
                </div>
                <h3>Junior Section</h3>
                <div class="count"><?php echo $sectionCounts["Junior"] ?? 0; ?></div>
                <div class="label">Ages 8-11</div>
            </div>

            <div class="stat-card company">
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Company Section</h3>
                <div class="count"><?php echo $sectionCounts["Company"] ?? 0; ?></div>
                <div class="label">Ages 11-15</div>
            </div>

            <div class="stat-card senior">
                <div class="icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h3>Senior Section</h3>
                <div class="count"><?php echo $sectionCounts["Senior"] ?? 0; ?></div>
                <div class="label">Ages 15-18</div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="search-filter-container">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Search by name, ID, or parent..." onkeyup="filterTable()">
            </div>
            <select class="filter-select" id="sectionFilter" onchange="filterTable()">
                <option value="">All Sections</option>
                <option value="Anchor">Anchor Boys</option>
                <option value="Junior">Junior Section</option>
                <option value="Company">Company Section</option>
                <option value="Senior">Senior Section</option>
            </select>
            <select class="filter-select" id="statusFilter" onchange="filterTable()">
                <option value="">All Status</option>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>
        </div>

        <!-- Action Buttons -->
        <div class="action-container">
            <a href="add_boy.php" class="action-btn secondary">
                <i class="fas fa-user-plus"></i> Add New Boy
            </a>
            <a href="boys_reports.php" class="action-btn">
                <i class="fas fa-file-alt"></i> Generate Reports
            </a>
        </div>

        <!-- Boys Table -->
        <div class="table-container">
            <table class="boys-table" id="boysTable">
                <thead>
                    <tr>
                        <th>Boy ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Age</th>
                        <th>Section</th>
                        <th>Date Joined</th>
                        <th>Parent/Guardian</th>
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
                            // Calculate age from date of birth
                            $age = '';
                            if (!empty($row['date_of_birth'])) {
                                $dob = new DateTime($row['date_of_birth']);
                                $now = new DateTime();
                                $age = $now->diff($dob)->y;
                            }

                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['boy_id']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['first_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['last_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($age) . "</td>";
                            echo "<td><span class='section-badge section-" . strtolower($row['section']) . "'>" . htmlspecialchars($row['section']) . "</span></td>";
                            echo "<td>" . htmlspecialchars($row['date_joined']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['parent_guardian']) . "</td>";
                            echo "<td><span class='status-badge status-" . strtolower($row['status']) . "'>" . htmlspecialchars($row['status']) . "</span></td>";
                            echo "<td><a href='boy_details.php?boy_id=" . urlencode($row['boy_id']) . "' class='btn-view'><i class='fas fa-eye'></i> View</a></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo '<tr><td colspan="9" class="empty-message">No boys registered yet.</td></tr>';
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

        // Filter table function
        function filterTable() {
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            const sectionFilter = document.getElementById('sectionFilter').value;
            const statusFilter = document.getElementById('statusFilter').value;
            const table = document.getElementById('boysTable');
            const rows = table.getElementsByTagName('tr');

            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                const cells = row.getElementsByTagName('td');
                
                if (cells.length > 0) {
                    const firstName = cells[1].textContent.toLowerCase();
                    const lastName = cells[2].textContent.toLowerCase();
                    const boyId = cells[0].textContent.toLowerCase();
                    const parent = cells[6].textContent.toLowerCase();
                    const section = cells[4].textContent;
                    const status = cells[7].textContent;

                    const matchesSearch = firstName.includes(searchInput) || 
                                        lastName.includes(searchInput) || 
                                        boyId.includes(searchInput) || 
                                        parent.includes(searchInput);
                    
                    const matchesSection = sectionFilter === '' || section.includes(sectionFilter);
                    const matchesStatus = statusFilter === '' || status.includes(statusFilter);

                    if (matchesSearch && matchesSection && matchesStatus) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            }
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