<?php
require_once("db_connection.php");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: logout.php");
    exit;
}

// Validate and sanitize officer ID
if (!isset($_GET['officer_id']) || !is_numeric($_GET['officer_id'])) {
    die("Invalid officer ID.");
}

$officerId = intval($_GET['officer_id']); // Ensure it's an integer

// Fetch officer details securely
$stmt = $conn->prepare("SELECT * FROM officers WHERE officer_id = ?");
$stmt->bind_param("i", $officerId);
$stmt->execute();
$result = $stmt->get_result();
$officer = $result->fetch_assoc();

if (!$officer) {
    die("Officer not found.");
}

// Fetch officer image securely
$imageStmt = $conn->prepare("SELECT image FROM officer_pictures WHERE officer_id = ?");
$imageStmt->bind_param("i", $officerId);
$imageStmt->execute();
$imageResult = $imageStmt->get_result();
$imageRow = $imageResult->fetch_assoc();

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
    <title>Officer Details - 11th Lusaka Boys' Brigade</title>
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

        /* Officer Profile */
        .officer-profile {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        @media (max-width: 768px) {
            .officer-profile {
                grid-template-columns: 1fr;
            }
        }

        /* Officer Image Section */
        .officer-image-section {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .officer-image-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #3b82f6, #10b981);
        }

        .officer-image-container {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            overflow: hidden;
            margin-bottom: 20px;
            border: 5px solid #f0f9ff;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .officer-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .officer-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3b82f6;
            font-size: 3rem;
        }

        .officer-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 5px;
        }

        .officer-rank {
            font-size: 1.2rem;
            color: #6b7280;
            margin-bottom: 20px;
        }

        .officer-badge {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .badge-enrolled {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
        }

        .badge-not-enrolled {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
        }

        /* Officer Details Section */
        .officer-details-section {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }

        .officer-details-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #3b82f6, #10b981);
        }

        .section-title {
            color: #1e40af;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .section-title::before {
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            margin-right: 10px;
            color: #3b82f6;
        }

        .personal-details .section-title::before {
            content: '\f007'; /* user icon */
        }

        .courses-section .section-title::before {
            content: '\f19d'; /* graduation cap icon */
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .details-table th {
            background: #f8fafc;
            color: #1e40af;
            font-weight: 600;
            text-align: left;
            padding: 15px;
            border-bottom: 2px solid #e5e7eb;
            width: 30%;
        }

        .details-table td {
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
            color: #4b5563;
        }

        .details-table tr:hover {
            background: #f8fafc;
        }

        /* Courses Section */
        .courses-section {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            margin-top: 30px;
            position: relative;
            overflow: hidden;
        }

        .courses-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #3b82f6, #10b981);
        }

        .courses-table {
            width: 100%;
            border-collapse: collapse;
        }

        .courses-table th {
            background: #f8fafc;
            color: #1e40af;
            font-weight: 600;
            text-align: left;
            padding: 15px;
            border-bottom: 2px solid #e5e7eb;
        }

        .courses-table td {
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
            color: #4b5563;
        }

        .courses-table tr:hover {
            background: #f8fafc;
        }

        .empty-message {
            text-align: center;
            padding: 30px;
            color: #6b7280;
            font-style: italic;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn i {
            margin-right: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
            color: white;
            text-decoration: none;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(107, 114, 128, 0.3);
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(107, 114, 128, 0.4);
            color: white;
            text-decoration: none;
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
            color: white;
            text-decoration: none;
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

            .container {
                margin: 20px auto;
                padding: 0 15px;
            }

            .officer-image-section,
            .officer-details-section,
            .courses-section {
                padding: 25px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .details-table,
            .courses-table {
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

    <?php include '../incs/nav.php'; ?>
    <nav>
        <div class="nav-container">
            <ul class="nav-links" id="navLinks">
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="officers.php" class="active"><i class="fas fa-user-tie"></i> Officers</a></li>
                <li><a href="boys.php"><i class="fas fa-users"></i> Boys</a></li>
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
            <a href="officers.php">Officers</a>
            <span>/</span>
            <span>Officer Details</span>
        </div>
    </div>

    <div class="container fade-in">
        <div class="officer-profile">
            <!-- Officer Image Section -->
            <div class="officer-image-section">
                <div class="officer-image-container">
                    <?php if ($imageRow): ?>
                        <img src="<?php echo htmlspecialchars($imageRow['image']); ?>" class="officer-image" alt="<?php echo htmlspecialchars($officer['first_name'] . ' ' . $officer['last_name']); ?>">
                    <?php else: ?>
                        <div class="officer-placeholder">
                            <i class="fas fa-user"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <h2 class="officer-name"><?php echo htmlspecialchars($officer['first_name'] . ' ' . $officer['last_name']); ?></h2>
                <p class="officer-rank"><?php echo htmlspecialchars($officer['rank'] ?? 'Officer'); ?></p>
                
                <?php if ($officer['enrolled'] == 'YES'): ?>
                    <div class="officer-badge badge-enrolled">
                        <i class="fas fa-check-circle"></i> Enrolled
                    </div>
                <?php else: ?>
                    <div class="officer-badge badge-not-enrolled">
                        <i class="fas fa-times-circle"></i> Not Enrolled
                    </div>
                <?php endif; ?>
            </div>

            <!-- Officer Details Section -->
            <div class="officer-details-section">
                <div class="personal-details">
                    <h3 class="section-title">Personal Details</h3>
                    <table class="details-table">
                        <tr>
                            <th>Officer ID</th>
                            <td><?php echo htmlspecialchars($officer['officer_id']); ?></td>
                        </tr>
                        <tr>
                            <th>First Name</th>
                            <td><?php echo htmlspecialchars($officer['first_name']); ?></td>
                        </tr>
                        <tr>
                            <th>Last Name</th>
                            <td><?php echo htmlspecialchars($officer['last_name']); ?></td>
                        </tr>
                        <tr>
                            <th>Date of Joining</th>
                            <td><?php echo htmlspecialchars($officer['date_of_joining']); ?></td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td><?php echo htmlspecialchars($officer['address']); ?></td>
                        </tr>
                        <tr>
                            <th>Section</th>
                            <td><?php echo htmlspecialchars($officer['section']); ?></td>
                        </tr>
                        <tr>
                            <th>Enrolled</th>
                            <td><?php echo htmlspecialchars($officer['enrolled']); ?></td>
                        </tr>
                        <tr>
                            <th>Year Enrolled</th>
                            <td><?php echo htmlspecialchars($officer['year_enrolled']); ?></td>
                        </tr>
                        <tr>
                            <th>Created At</th>
                            <td><?php echo htmlspecialchars($officer['created_at']); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Courses Section -->
        <div class="courses-section">
            <h3 class="section-title">Courses Completed</h3>
            <table class="courses-table">
                <thead>
                    <tr>
                        <th>Course Name</th>
                        <th>Date Completed</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch officer courses securely
                    $courseStmt = $conn->prepare("SELECT course_name, date_enrolled FROM officer_courses WHERE officer_id = ?");
                    $courseStmt->bind_param("i", $officerId);
                    $courseStmt->execute();
                    $courseResult = $courseStmt->get_result();

                    if ($courseResult->num_rows > 0) {
                        while ($course = $courseResult->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($course['course_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($course['date_enrolled']) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='2' class='empty-message'>No courses enrolled.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <div class="action-buttons">
                <a href="edit_officer.php?officer_id=<?php echo $officerId; ?>" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit Officer
                </a>
                <a href="officers.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Officers
                </a>
                <a href="delete_officer.php?officer_id=<?php echo $officerId; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this officer?')">
                    <i class="fas fa-trash"></i> Delete Officer
                </a>
            </div>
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