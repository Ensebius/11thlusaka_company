<?php
require_once("db_connection.php");

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("location: logout.php");
    exit;
}

$message = "";
$messageType = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $boy_id = trim($_POST['boy_id']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $date_of_birth = $_POST['date_of_birth'];
    $section = $_POST['section'];
    $date_joined = $_POST['date_joined'];
    $status = $_POST['status'];
    $address = trim($_POST['address']);
    $parent_guardian = trim($_POST['parent_guardian']);
    $relationship = trim($_POST['relationship']);
    $contact_phone = trim($_POST['contact_phone']);

    // Validate required fields
    if (empty($boy_id) || empty($first_name) || empty($last_name) || empty($date_of_birth) || 
        empty($section) || empty($date_joined) || empty($status) || 
        empty($parent_guardian) || empty($contact_phone)) {
        $message = "Please fill in all required fields.";
        $messageType = "error";
    } else {
        // Check if boy_id already exists
        $check_sql = "SELECT boy_id FROM boys WHERE boy_id = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $boy_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $message = "Boy ID already exists. Please use a different ID.";
            $messageType = "error";
        } else {
            // Insert new boy
            $sql = "INSERT INTO boys (boy_id, first_name, last_name, date_of_birth, section, date_joined, status, 
                    address, parent_guardian, relationship, contact_phone) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssssssss", 
                $boy_id, $first_name, $last_name, $date_of_birth, $section, $date_joined, $status,
                $address, $parent_guardian, $relationship, $contact_phone);

            if ($stmt->execute()) {
                $message = "Boy added successfully!";
                $messageType = "success";
                // Clear form data after successful submission
                $_POST = array();
            } else {
                $message = "Error adding boy: " . $conn->error;
                $messageType = "error";
            }
            $stmt->close();
        }
        $check_stmt->close();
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
    <title>Add New Boy - 11th Lusaka Boys' Brigade</title>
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
            max-width: 1000px;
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
            content: '\f007';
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

        /* Form Styles */
        .form-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }

        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #3b82f6, #10b981);
        }

        .form-section {
            margin-bottom: 40px;
        }

        .form-section h3 {
            color: #1e40af;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e5e7eb;
            display: flex;
            align-items: center;
        }

        .form-section h3 i {
            margin-right: 10px;
            color: #3b82f6;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
        }

        .form-group label.required::after {
            content: ' *';
            color: #ef4444;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: 'Inter', Arial, sans-serif;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Message Styles */
        .message {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .message i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .message.success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
            border: 2px solid #10b981;
        }

        .message.error {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border: 2px solid #ef4444;
        }

        /* Button Styles */
        .button-group {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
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
            .form-container {
                padding: 25px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .button-group {
                flex-direction: column;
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
            <a href="boys.php">Boys</a>
            <span>/</span>
            <span>Add New Boy</span>
        </div>
    </div>

    <div class="container fade-in">
        <!-- Page Header -->
        <div class="page-header">
            <h2>Add New Boy</h2>
            <p>Register a new boy to join the 11th Lusaka Boys' Brigade Company.</p>
        </div>

        <!-- Form Container -->
        <div class="form-container">
            <?php if (!empty($message)): ?>
                <div class="message <?php echo $messageType; ?>">
                    <i class="fas <?php echo $messageType == 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <!-- Basic Information Section -->
                <div class="form-section">
                    <h3><i class="fas fa-user"></i> Basic Information</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="boy_id" class="required">Boy ID</label>
                            <input type="text" id="boy_id" name="boy_id" value="<?php echo isset($_POST['boy_id']) ? htmlspecialchars($_POST['boy_id']) : ''; ?>" placeholder="e.g., BB-2025-001" required>
                        </div>
                        <div class="form-group">
                            <label for="first_name" class="required">First Name</label>
                            <input type="text" id="first_name" name="first_name" value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="last_name" class="required">Last Name</label>
                            <input type="text" id="last_name" name="last_name" value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="date_of_birth" class="required">Date of Birth</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" value="<?php echo isset($_POST['date_of_birth']) ? $_POST['date_of_birth'] : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="section" class="required">Section</label>
                            <select id="section" name="section" required>
                                <option value="">Select Section</option>
                                <option value="Anchor" <?php echo (isset($_POST['section']) && $_POST['section'] == 'Anchor') ? 'selected' : ''; ?>>Anchor Boys (Ages 4-6)</option>
                                <option value="Junior" <?php echo (isset($_POST['section']) && $_POST['section'] == 'Junior') ? 'selected' : ''; ?>>Junior Section (Ages 7-11)</option>
                                <option value="Company" <?php echo (isset($_POST['section']) && $_POST['section'] == 'Company') ? 'selected' : ''; ?>>Company Section (Ages 12-15)</option>
                                <option value="Senior" <?php echo (isset($_POST['section']) && $_POST['section'] == 'Senior') ? 'selected' : ''; ?>>Senior Section (Ages 16-19)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="date_joined" class="required">Date Joined</label>
                            <input type="date" id="date_joined" name="date_joined" value="<?php echo isset($_POST['date_joined']) ? $_POST['date_joined'] : date('Y-m-d'); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="status" class="required">Status</label>
                            <select id="status" name="status" required>
                                <option value="">Select Status</option>
                                <option value="Active" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Active') ? 'selected' : ''; ?>>Active</option>
                                <option value="Inactive" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Address Information Section -->
                <div class="form-section">
                    <h3><i class="fas fa-home"></i> Address Information</h3>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="address">Home Address</label>
                            <input type="text" id="address" name="address" value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>" placeholder="Street address">
                        </div>
                    </div>
                </div>

                <!-- Parent/Guardian Information Section -->
                <div class="form-section">
                    <h3><i class="fas fa-users"></i> Parent/Guardian Information</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="parent_guardian" class="required">Parent/Guardian Name</label>
                            <input type="text" id="parent_guardian" name="parent_guardian" value="<?php echo isset($_POST['parent_guardian']) ? htmlspecialchars($_POST['parent_guardian']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="relationship">Relationship</label>
                            <select id="relationship" name="relationship">
                                <option value="">Select Relationship</option>
                                <option value="Father" <?php echo (isset($_POST['relationship']) && $_POST['relationship'] == 'Father') ? 'selected' : ''; ?>>Father</option>
                                <option value="Mother" <?php echo (isset($_POST['relationship']) && $_POST['relationship'] == 'Mother') ? 'selected' : ''; ?>>Mother</option>
                                <option value="Guardian" <?php echo (isset($_POST['relationship']) && $_POST['relationship'] == 'Guardian') ? 'selected' : ''; ?>>Guardian</option>
                                <option value="Grandfather" <?php echo (isset($_POST['relationship']) && $_POST['relationship'] == 'Grandfather') ? 'selected' : ''; ?>>Grandfather</option>
                                <option value="Grandmother" <?php echo (isset($_POST['relationship']) && $_POST['relationship'] == 'Grandmother') ? 'selected' : ''; ?>>Grandmother</option>
                                <option value="Uncle" <?php echo (isset($_POST['relationship']) && $_POST['relationship'] == 'Uncle') ? 'selected' : ''; ?>>Uncle</option>
                                <option value="Aunt" <?php echo (isset($_POST['relationship']) && $_POST['relationship'] == 'Aunt') ? 'selected' : ''; ?>>Aunt</option>
                                <option value="Other" <?php echo (isset($_POST['relationship']) && $_POST['relationship'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="contact_phone" class="required">Contact Phone</label>
                            <input type="tel" id="contact_phone" name="contact_phone" value="<?php echo isset($_POST['contact_phone']) ? htmlspecialchars($_POST['contact_phone']) : ''; ?>" placeholder="+260 97 123 4567" required>
                        </div>
                    </div>
                </div>

                <!-- Button Group -->
                <div class="button-group">
                    <a href="boys.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Add Boy
                    </button>
                </div>
            </form>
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

        // Auto-generate Boy ID based on current year
        document.addEventListener('DOMContentLoaded', function() {
            const boyIdInput = document.getElementById('boy_id');
            if (boyIdInput.value === '') {
                const currentYear = new Date().getFullYear();
                const randomNum = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
                boyIdInput.value = `BB-${currentYear}-${randomNum}`;
            }
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const requiredFields = document.querySelectorAll('input[required], select[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = '#ef4444';
                    isValid = false;
                } else {
                    field.style.borderColor = '#e5e7eb';
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    </script>
</body>
</html>

<?php
$conn->close();
?>