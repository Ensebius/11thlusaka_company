<?php
require_once("db_connection.php");

// Check if the user is logged in (you may want to add admin role check)
session_start();
if (!isset($_SESSION['user_id'])) {
    header("location: ../management.php");
    exit;
}

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input data
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $event_date = $_POST['event_date'];
    $start_time = !empty($_POST['start_time']) ? $_POST['start_time'] : null;
    $end_time = !empty($_POST['end_time']) ? $_POST['end_time'] : null;
    $location = trim($_POST['location']);
    $event_type = $_POST['event_type'];
    $section = $_POST['section'];
    $organizer = trim($_POST['organizer']);
    $contact_person = trim($_POST['contact_person']);
    $contact_phone = trim($_POST['contact_phone']);
    $contact_email = trim($_POST['contact_email']);
    $max_participants = !empty($_POST['max_participants']) ? intval($_POST['max_participants']) : null;
    $registration_required = isset($_POST['registration_required']) ? 1 : 0;
    $registration_deadline = !empty($_POST['registration_deadline']) ? $_POST['registration_deadline'] : null;
    $cost = !empty($_POST['cost']) ? floatval($_POST['cost']) : 0.00;
    $payment_details = trim($_POST['payment_details']);
    $items_to_bring = trim($_POST['items_to_bring']);
    $status = $_POST['status'];
    $featured = isset($_POST['featured']) ? 1 : 0;
    $created_by = $_SESSION['user_id'];

    // Basic validation
    if (empty($title) || empty($event_date) || empty($location) || empty($event_type) || empty($section)) {
        $error_message = "Please fill in all required fields.";
    } else {
        // Prepare SQL statement
        $sql = "INSERT INTO events (title, description, event_date, start_time, end_time, location, event_type, section, organizer, contact_person, contact_phone, contact_email, max_participants, registration_required, registration_deadline, cost, payment_details, items_to_bring, status, featured, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssssissdsssii", $title, $description, $event_date, $start_time, $end_time, $location, $event_type, $section, $organizer, $contact_person, $contact_phone, $contact_email, $max_participants, $registration_required, $registration_deadline, $cost, $payment_details, $items_to_bring, $status, $featured, $created_by);
        
        if ($stmt->execute()) {
            $success_message = "Event added successfully!";
            // Clear form data after successful submission
            $_POST = array();
        } else {
            $error_message = "Error adding event: " . $conn->error;
        }
        
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Event - 11th Lusaka Boys' Brigade</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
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
            content: '\f067';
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

        /* Form Container */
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

        /* Form Styles */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            font-weight: 600;
            color: #1e40af;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group label .required {
            color: #ef4444;
            font-size: 1.2rem;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f9fafb;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3b82f6;
            background: white;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-group input[type="checkbox"] {
            width: auto;
            margin-right: 10px;
            transform: scale(1.2);
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            margin-top: 10px;
        }

        .checkbox-group label {
            margin-bottom: 0;
            font-weight: 500;
            color: #4b5563;
        }

        /* Form Sections */
        .form-section {
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 2px solid #f1f5f9;
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .section-title {
            color: #1e40af;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: #3b82f6;
        }

        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
            border: 2px solid #10b981;
        }

        .alert-error {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border: 2px solid #ef4444;
        }

        /* Submit Button */
        .submit-container {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px solid #f1f5f9;
        }

        .btn-submit {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(59, 130, 246, 0.4);
        }

        .btn-cancel {
            background: #f3f4f6;
            color: #4b5563;
            border: 2px solid #d1d5db;
            padding: 15px 30px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-cancel:hover {
            background: #e5e7eb;
            color: #1f2937;
            text-decoration: none;
            transform: translateY(-2px);
        }

        /* Help Text */
        .help-text {
            font-size: 0.9rem;
            color: #6b7280;
            margin-top: 5px;
            font-style: italic;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                margin: 20px auto;
                padding: 0 15px;
            }

            .page-header,
            .form-container {
                padding: 25px;
            }

            .page-header h2 {
                font-size: 2rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .submit-container {
                flex-direction: column;
            }

            .header-content {
                flex-direction: column;
                gap: 15px;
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
        <div class="header-content">
            <div class="logo-section">
                <i class="fas fa-shield-alt" style="font-size: 2rem;"></i>
                <h1>11th Lusaka Boys' Brigade</h1>
            </div>
            <div class="user-info">
                <span>Welcome, <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'User'; ?></span>
                <a href="../logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </header>

    <nav>
        <div class="nav-container">
            <ul class="nav-links">
                <li><a href="../dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="events.php"><i class="fas fa-calendar"></i> Events</a></li>
                <li><a href="add_event.php" class="active"><i class="fas fa-plus"></i> Add Event</a></li>
                <li><a href="../officers.php"><i class="fas fa-user-tie"></i> Officers</a></li>
                <li><a href="../boys.php"><i class="fas fa-users"></i> Boys</a></li>
            </ul>
        </div>
    </nav>

    <div class="container fade-in">
        <!-- Page Header -->
        <div class="page-header">
            <h2>Add New Event</h2>
            <p>Create a new event for the 11th Lusaka Boys' Brigade Company. Fill in all the required information below.</p>
        </div>

        <!-- Form Container -->
        <div class="form-container">
            <!-- Alert Messages -->
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="add_event.php">
                <!-- Basic Information Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-info-circle"></i>
                        Basic Information
                    </h3>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="title">
                                Event Title <span class="required">*</span>
                            </label>
                            <input type="text" id="title" name="title" required 
                                   value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="event_type">
                                Event Type <span class="required">*</span>
                            </label>
                            <select id="event_type" name="event_type" required>
                                <option value="">Select Event Type</option>
                                <option value="Meeting" <?php echo (isset($_POST['event_type']) && $_POST['event_type'] == 'Meeting') ? 'selected' : ''; ?>>Meeting</option>
                                <option value="Camp" <?php echo (isset($_POST['event_type']) && $_POST['event_type'] == 'Camp') ? 'selected' : ''; ?>>Camp</option>
                                <option value="Competition" <?php echo (isset($_POST['event_type']) && $_POST['event_type'] == 'Competition') ? 'selected' : ''; ?>>Competition</option>
                                <option value="Service" <?php echo (isset($_POST['event_type']) && $_POST['event_type'] == 'Service') ? 'selected' : ''; ?>>Service</option>
                                <option value="Parade" <?php echo (isset($_POST['event_type']) && $_POST['event_type'] == 'Parade') ? 'selected' : ''; ?>>Parade</option>
                                <option value="Training" <?php echo (isset($_POST['event_type']) && $_POST['event_type'] == 'Training') ? 'selected' : ''; ?>>Training</option>
                                <option value="Social" <?php echo (isset($_POST['event_type']) && $_POST['event_type'] == 'Social') ? 'selected' : ''; ?>>Social</option>
                                <option value="Other" <?php echo (isset($_POST['event_type']) && $_POST['event_type'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="section">
                                Target Section <span class="required">*</span>
                            </label>
                            <select id="section" name="section" required>
                                <option value="">Select Section</option>
                                <option value="All" <?php echo (isset($_POST['section']) && $_POST['section'] == 'All') ? 'selected' : ''; ?>>All Sections</option>
                                <option value="Anchor" <?php echo (isset($_POST['section']) && $_POST['section'] == 'Anchor') ? 'selected' : ''; ?>>Anchor</option>
                                <option value="Junior" <?php echo (isset($_POST['section']) && $_POST['section'] == 'Junior') ? 'selected' : ''; ?>>Junior</option>
                                <option value="Company" <?php echo (isset($_POST['section']) && $_POST['section'] == 'Company') ? 'selected' : ''; ?>>Company</option>
                                <option value="Senior" <?php echo (isset($_POST['section']) && $_POST['section'] == 'Senior') ? 'selected' : ''; ?>>Senior</option>
                                <option value="Officers" <?php echo (isset($_POST['section']) && $_POST['section'] == 'Officers') ? 'selected' : ''; ?>>Officers</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="status">
                                Event Status <span class="required">*</span>
                            </label>
                            <select id="status" name="status" required>
                                <option value="Upcoming" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Upcoming') ? 'selected' : ''; ?>>Upcoming</option>
                                <option value="Ongoing" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Ongoing') ? 'selected' : ''; ?>>Ongoing</option>
                                <option value="Completed" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                                <option value="Cancelled" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                <option value="Postponed" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Postponed') ? 'selected' : ''; ?>>Postponed</option>
                            </select>
                        </div>

                        <div class="form-group full-width">
                            <label for="description">
                                Event Description
                            </label>
                            <textarea id="description" name="description" rows="4" 
                                      placeholder="Provide a detailed description of the event..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                            <div class="help-text">Describe what the event is about, what participants can expect, and any special instructions.</div>
                        </div>
                    </div>
                </div>

                <!-- Date & Time Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-calendar-alt"></i>
                        Date & Time
                    </h3>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="event_date">
                                Event Date <span class="required">*</span>
                            </label>
                            <input type="date" id="event_date" name="event_date" required 
                                   value="<?php echo isset($_POST['event_date']) ? $_POST['event_date'] : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="start_time">
                                Start Time
                            </label>
                            <input type="time" id="start_time" name="start_time" 
                                   value="<?php echo isset($_POST['start_time']) ? $_POST['start_time'] : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="end_time">
                                End Time
                            </label>
                            <input type="time" id="end_time" name="end_time" 
                                   value="<?php echo isset($_POST['end_time']) ? $_POST['end_time'] : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="location">
                                Location <span class="required">*</span>
                            </label>
                            <input type="text" id="location" name="location" required 
                                   placeholder="e.g., Jordan Congregation, Matero"
                                   value="<?php echo isset($_POST['location']) ? htmlspecialchars($_POST['location']) : ''; ?>">
                        </div>
                    </div>
                </div>

                <!-- Contact Information Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-address-book"></i>
                        Contact Information
                    </h3>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="organizer">
                                Organizer
                            </label>
                            <input type="text" id="organizer" name="organizer" 
                                   placeholder="Name of organizing person/committee"
                                   value="<?php echo isset($_POST['organizer']) ? htmlspecialchars($_POST['organizer']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="contact_person">
                                Contact Person
                            </label>
                            <input type="text" id="contact_person" name="contact_person" 
                                   placeholder="Primary contact for inquiries"
                                   value="<?php echo isset($_POST['contact_person']) ? htmlspecialchars($_POST['contact_person']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="contact_phone">
                                Contact Phone
                            </label>
                            <input type="tel" id="contact_phone" name="contact_phone" 
                                   placeholder="+260 XXX XXX XXX"
                                   value="<?php echo isset($_POST['contact_phone']) ? htmlspecialchars($_POST['contact_phone']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="contact_email">
                                Contact Email
                            </label>
                            <input type="email" id="contact_email" name="contact_email" 
                                   placeholder="contact@example.com"
                                   value="<?php echo isset($_POST['contact_email']) ? htmlspecialchars($_POST['contact_email']) : ''; ?>">
                        </div>
                    </div>
                </div>

                <!-- Registration & Cost Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-ticket-alt"></i>
                        Registration & Cost
                    </h3>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="max_participants">
                                Maximum Participants
                            </label>
                            <input type="number" id="max_participants" name="max_participants" min="1" 
                                   placeholder="Leave empty for unlimited"
                                   value="<?php echo isset($_POST['max_participants']) ? $_POST['max_participants'] : ''; ?>">
                            <div class="help-text">Leave empty if there's no participant limit.</div>
                        </div>

                        <div class="form-group">
                            <label for="registration_deadline">
                                Registration Deadline
                            </label>
                            <input type="date" id="registration_deadline" name="registration_deadline" 
                                   value="<?php echo isset($_POST['registration_deadline']) ? $_POST['registration_deadline'] : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="cost">
                                Event Cost (ZMW)
                            </label>
                            <input type="number" id="cost" name="cost" min="0" step="0.01" 
                                   placeholder="0.00"
                                   value="<?php echo isset($_POST['cost']) ? $_POST['cost'] : ''; ?>">
                        </div>

                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" id="registration_required" name="registration_required" 
                                       <?php echo (isset($_POST['registration_required'])) ? 'checked' : ''; ?>>
                                <label for="registration_required">Registration Required</label>
                            </div>
                        </div>

                        <div class="form-group full-width">
                            <label for="payment_details">
                                Payment Details
                            </label>
                            <textarea id="payment_details" name="payment_details" rows="3" 
                                      placeholder="Payment instructions, bank details, mobile money numbers, etc."><?php echo isset($_POST['payment_details']) ? htmlspecialchars($_POST['payment_details']) : ''; ?></textarea>
                        </div>

                        <div class="form-group full-width">
                            <label for="items_to_bring">
                                Items to Bring
                            </label>
                            <textarea id="items_to_bring" name="items_to_bring" rows="3" 
                                      placeholder="List any items participants should bring (e.g., uniform, water bottle, notebook)"><?php echo isset($_POST['items_to_bring']) ? htmlspecialchars($_POST['items_to_bring']) : ''; ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Additional Options Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-cog"></i>
                        Additional Options
                    </h3>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" id="featured" name="featured" 
                                       <?php echo (isset($_POST['featured'])) ? 'checked' : ''; ?>>
                                <label for="featured">Featured Event</label>
                            </div>
                            <div class="help-text">Featured events will be highlighted on the homepage and events page.</div>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="submit-container">
                    <a href="events.php" class="btn-cancel">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Add Event
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Form validation and enhancements
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const startTimeInput = document.getElementById('start_time');
            const endTimeInput = document.getElementById('end_time');
            const eventDateInput = document.getElementById('event_date');
            const registrationDeadlineInput = document.getElementById('registration_deadline');

            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            eventDateInput.setAttribute('min', today);

            // Validate end time is after start time
            function validateTimes() {
                if (startTimeInput.value && endTimeInput.value) {
                    if (endTimeInput.value <= startTimeInput.value) {
                        endTimeInput.setCustomValidity('End time must be after start time');
                    } else {
                        endTimeInput.setCustomValidity('');
                    }
                }
            }

            startTimeInput.addEventListener('change', validateTimes);
            endTimeInput.addEventListener('change', validateTimes);

            // Update registration deadline max date when event date changes
            eventDateInput.addEventListener('change', function() {
                if (this.value) {
                    registrationDeadlineInput.setAttribute('max', this.value);
                }
            });

            // Form submission confirmation
            form.addEventListener('submit', function(e) {
                const title = document.getElementById('title').value;
                if (!confirm(`Are you sure you want to add the event "${title}"?`)) {
                    e.preventDefault();
                }
            });

            // Auto-hide success messages after 5 seconds
            const successAlert = document.querySelector('.alert-success');
            if (successAlert) {
                setTimeout(() => {
                    successAlert.style.opacity = '0';
                    setTimeout(() => {
                        successAlert.remove();
                    }, 300);
                }, 5000);
            }
        });
    </script>
</body>
</html>

<?php
$conn->close();
?>