<?php

// Mock data - in a real application, this would come from your MySQL database
require_once 'db_connection.php';

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "11thlusaka";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get counts for each rank from database
try {
    $lieutenant_result = $conn->query("SELECT COUNT(*) as count FROM officers WHERE rank = 'Lt'");
    $lieutenant_count = $lieutenant_result ? $lieutenant_result->fetch_assoc()['count'] : 0;

    $warrant_result = $conn->query("SELECT COUNT(*) as count FROM officers WHERE rank = 'WO'");
    $warrant_count = $warrant_result ? $warrant_result->fetch_assoc()['count'] : 0;

    $potential_result = $conn->query("SELECT COUNT(*) as count FROM officers WHERE rank = 'PO'");
    $potential_count = $potential_result ? $potential_result->fetch_assoc()['count'] : 0;

    // Get recent officers (last 10, ordered by created_at)
    $recent_query = "
        SELECT officer_id, first_name, last_name, rank, date_of_joining, 
               address, section, enrolled, year_enrolled, created_at 
        FROM officers 
        ORDER BY created_at DESC 
        LIMIT 10
    ";
    $recent_result = $conn->query($recent_query);
    $recent_officers = [];
    
    if ($recent_result && $recent_result->num_rows > 0) {
        while($row = $recent_result->fetch_assoc()) {
            $recent_officers[] = $row;
        }
    }

} catch(Exception $e) {
    // Fallback to 0 counts if database error
    $lieutenant_count = 0;
    $warrant_count = 0;
    $potential_count = 0;
    $recent_officers = [];
    error_log("Database error: " . $e->getMessage());
}

$conn->close();

function getRankFullName($rank) {
    switch($rank) {
        case 'Lt': return 'Lieutenant Officers';
        case 'WO': return 'Warrant Officers';
        case 'PO': return 'Potential Officers';
        default: return 'Unknown';
    }
}

function formatDate($datetime) {
    return date('M j, Y', strtotime($datetime));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Officers Management - 11th Lusaka Boys' Brigade</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8fafc;
            color: #334155;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 1.5rem 0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .logo-section h1 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .logo-section p {
            opacity: 0.9;
            font-size: 0.875rem;
        }

        .nav-menu {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            transition: background-color 0.2s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* Mobile menu toggle */
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Main content */
        .main-content {
            padding: 2rem 0;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #1e293b;
        }

        .page-subtitle {
            color: #64748b;
            margin-bottom: 2rem;
        }

        /* Stats grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            border-left: 4px solid;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .stat-card.lieutenant {
            border-left-color: #dc2626;
        }

        .stat-card.warrant {
            border-left-color: #059669;
        }

        .stat-card.potential {
            border-left-color: #d97706;
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
        }

        .stat-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .stat-icon {
            width: 2rem;
            height: 2rem;
            border-radius: 0.375rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
        }

        .stat-icon.lieutenant {
            background-color: #dc2626;
        }

        .stat-icon.warrant {
            background-color: #059669;
        }

        .stat-icon.potential {
            background-color: #d97706;
        }

        .stat-number {
            font-size: 2.25rem;
            font-weight: 700;
            color: #1e293b;
        }

        /* Recent officers table */
        .recent-section {
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .section-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e293b;
        }

        .table-container {
            overflow-x: auto;
        }

        .officers-table {
            width: 100%;
            border-collapse: collapse;
        }

        .officers-table th {
            background-color: #f8fafc;
            padding: 0.75rem 1.5rem;
            text-align: left;
            font-weight: 600;
            color: #374151;
            font-size: 0.875rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .officers-table td {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .officers-table tr:hover {
            background-color: #f8fafc;
        }

        .rank-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .rank-badge.lieutenant {
            background-color: #fef2f2;
            color: #dc2626;
        }

        .rank-badge.warrant {
            background-color: #f0fdf4;
            color: #059669;
        }

        .rank-badge.potential {
            background-color: #fffbeb;
            color: #d97706;
        }

        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-badge.enrolled {
            background-color: #f0fdf4;
            color: #059669;
        }

        .status-badge.not-enrolled {
            background-color: #fef2f2;
            color: #dc2626;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .nav-menu {
                display: none;
                width: 100%;
                flex-direction: column;
                gap: 0;
            }

            .nav-menu.active {
                display: flex;
            }

            .nav-menu a {
                padding: 0.75rem 0;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }

            .mobile-toggle {
                display: block;
                position: absolute;
                top: 1.5rem;
                right: 1rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .officers-table {
                font-size: 0.875rem;
            }

            .officers-table th,
            .officers-table td {
                padding: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo-section">
                    <h1>11th Lusaka Boys' Brigade</h1>
                    <p>Officers Management System</p>
                </div>
                <button class="mobile-toggle" onclick="toggleMobileMenu()">☰</button>
                <nav>
                    <ul class="nav-menu" id="navMenu">
                        <li><a href="#" class="active">Dashboard</a></li>
                        <li><a href="#">Officers</a></li>
                        <li><a href="#">Reports</a></li>
                        <li><a href="#">Settings</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <h1 class="page-title">Officers Dashboard</h1>
            <p class="page-subtitle">Overview of all officers in the 11th Lusaka Boys' Brigade</p>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card lieutenant">
                    <div class="stat-header">
                        <span class="stat-title">Lieutenant Officers</span>
                        <div class="stat-icon lieutenant">Lt</div>
                    </div>
                    <div class="stat-number"><?php echo $lieutenant_count; ?></div>
                </div>

                <div class="stat-card warrant">
                    <div class="stat-header">
                        <span class="stat-title">Warrant Officers</span>
                        <div class="stat-icon warrant">WO</div>
                    </div>
                    <div class="stat-number"><?php echo $warrant_count; ?></div>
                </div>

                <div class="stat-card potential">
                    <div class="stat-header">
                        <span class="stat-title">Potential Officers</span>
                        <div class="stat-icon potential">PO</div>
                    </div>
                    <div class="stat-number"><?php echo $potential_count; ?></div>
                </div>
            </div>

            <!-- Recent Officers Table -->
            <div class="recent-section">
                <div class="section-header">
                    <h2 class="section-title">Recently Added Officers</h2>
                </div>
                <div class="table-container">
                    <?php if (empty($recent_officers)): ?>
                    <div style="padding: 2rem; text-align: center; color: #64748b;">
                        <p>No officers found in the database.</p>
                        <p style="font-size: 0.875rem; margin-top: 0.5rem;">Make sure the database is connected and contains officer records.</p>
                    </div>
                    <?php else: ?>
                    <table class="officers-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Rank</th>
                                <th>Section</th>
                                <th>Enrolled</th>
                                <th>Date Joined</th>
                                <th>Added</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_officers as $officer): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($officer['first_name'] . ' ' . $officer['last_name']); ?></strong>
                                </td>
                                <td>
                                    <span class="rank-badge <?php echo strtolower($officer['rank'] === 'Lt' ? 'lieutenant' : ($officer['rank'] === 'WO' ? 'warrant' : 'potential')); ?>">
                                        <?php echo htmlspecialchars($officer['rank']); ?>
                                    </span>
                                </td>
                                <td><?php echo ucfirst(htmlspecialchars($officer['section'])); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $officer['enrolled'] === 'YES' ? 'enrolled' : 'not-enrolled'; ?>">
                                        <?php echo $officer['enrolled']; ?>
                                    </span>
                                </td>
                                <td><?php echo formatDate($officer['date_of_joining']); ?></td>
                                <td><?php echo formatDate($officer['created_at']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script>
        function toggleMobileMenu() {
            const navMenu = document.getElementById('navMenu');
            navMenu.classList.toggle('active');
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const navMenu = document.getElementById('navMenu');
            const mobileToggle = document.querySelector('.mobile-toggle');
            
            if (!navMenu.contains(event.target) && !mobileToggle.contains(event.target)) {
                navMenu.classList.remove('active');
            }
        });

        // Add smooth animations
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.stat-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>
