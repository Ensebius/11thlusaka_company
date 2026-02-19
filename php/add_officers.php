<?php
require_once("db_connection.php");
if (!isset($_SESSION['user_id'])) {
    header("Location: ../management.php");
    exit;
}

$successMessage = "";
$errorMessage = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect officer data
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $rank = $_POST['rank'];
    $date_of_joining = $_POST['date_of_joining'];
    $address = trim($_POST['address']);
    $section = $_POST['section'];
    $enrolled = $_POST['enrolled'];
    $year_enrolled = $_POST['year_enrolled'];

    // Basic validation
    if (empty($first_name) || empty($last_name) || empty($rank) || empty($date_of_joining) || empty($address) || empty($section) || empty($enrolled) || empty($year_enrolled)) {
        $errorMessage = "Please fill in all required fields.";
    } else {
        // Insert officer into database
        $stmt = $conn->prepare("INSERT INTO officers (first_name, last_name, rank, date_of_joining, address, section, enrolled, year_enrolled) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $first_name, $last_name, $rank, $date_of_joining, $address, $section, $enrolled, $year_enrolled);

        if ($stmt->execute()) {
            $officer_id = $stmt->insert_id;

            // Handle Image Upload
            if (!empty($_FILES['image']['name'])) {
                $target_dir = "uploads/";
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0755, true);
                }
                
                $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
                $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
                $new_filename = $target_dir . uniqid() . "." . $imageFileType;

                if (in_array($imageFileType, $allowed_types) && $_FILES["image"]["size"] < 2000000) {
                    if (move_uploaded_file($_FILES["image"]["tmp_name"], $new_filename)) {
                        // Store image path in database (assuming officer_pictures table exists)
                        $imageStmt = $conn->prepare("INSERT INTO officer_pictures (officer_id, image) VALUES (?, ?)");
                        $imageStmt->bind_param("is", $officer_id, $new_filename);
                        $imageStmt->execute();
                    } else {
                        $errorMessage = "Error uploading image.";
                    }
                } else {
                    $errorMessage = "Invalid image format or file size too large.";
                }
            }

            // Insert courses if selected
            if (!empty($_POST['courses'])) {
                foreach ($_POST['courses'] as $course) {
                    // Get custom date for each course
                    $custom_date = isset($_POST['course_dates'][$course]) ? $_POST['course_dates'][$course] : date('Y-m-d H:i:s');

                    // Clean the course name to prevent XSS attacks
                    $clean_course = htmlspecialchars($course, ENT_QUOTES, 'UTF-8');
                    
                    // Prepare SQL query to insert course enrollment with custom date
                    $courseStmt = $conn->prepare("INSERT INTO officer_courses (officer_id, course_name, date_enrolled) 
                                                  VALUES (?, ?, ?)");
                    $courseStmt->bind_param("iss", $officer_id, $clean_course, $custom_date);
                    
                    // Execute the statement
                    $courseStmt->execute();
                }
            }

            $successMessage = "Officer added successfully! Officer ID: " . $officer_id;
            // Clear form data after successful submission
            $_POST = array();
        } else {
            $errorMessage = "Error adding officer: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Officer - 11th Lusaka Boys' Brigade</title>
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
        .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 30px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="1" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="1" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .header h1::before {
            content: '\f0c0';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            margin-right: 15px;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Breadcrumb */
        .breadcrumb {
            background: #f8fafc;
            padding: 15px 0;
            border-bottom: 1px solid #e2e8f0;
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

        /* Container */
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Form Container */
        .form-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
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
            background: linear-gradient(90deg, #3b82f6, #10b981, #f59e0b);
        }

        /* Form Sections */
        .form-section {
            margin-bottom: 35px;
            padding-bottom: 25px;
            border-bottom: 2px solid #f1f5f9;
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .section-title {
            color: #1e40af;
            font-size: 1.4rem;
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
            border-radius: 12px;
            margin-bottom: 25px;
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .alert::before {
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            margin-right: 10px;
            font-size: 1.1rem;
        }

        .alert-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert-success::before {
            content: '\f00c';
            color: #10b981;
        }

        .alert-danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        .alert-danger::before {
            content: '\f071';
            color: #ef4444;
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            color: #1e40af;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group label .required {
            color: #ef4444;
            font-size: 1.2rem;
        }

        .form-control {
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: inherit;
            background: #fafbfc;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            background: white;
        }

        .form-control:hover {
            border-color: #9ca3af;
        }

        /* File Input Styling */
        .file-input-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-input-display {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border: 2px dashed #e5e7eb;
            border-radius: 10px;
            background: #fafbfc;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .file-input-display:hover {
            border-color: #3b82f6;
            background: #f0f9ff;
        }

        .file-input-display i {
            color: #3b82f6;
            margin-right: 10px;
            font-size: 1.2rem;
        }

        /* Select Styling */
        select.form-control {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 12px center;
            background-repeat: no-repeat;
            background-size: 16px;
            padding-right: 40px;
            cursor: pointer;
        }

        select[multiple].form-control {
            background-image: none;
            padding-right: 15px;
            min-height: 120px;
        }

        /* Course Selection */
        .course-section {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border-radius: 15px;
            padding: 25px;
            margin: 25px 0;
            border-left: 5px solid #0ea5e9;
        }

        .course-section h3 {
            color: #1e40af;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .course-section h3::before {
            content: '\f19d';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: #0ea5e9;
            margin-right: 10px;
        }

        .form-text {
            color: #6b7280;
            font-size: 0.9rem;
            margin-top: 5px;
            font-style: italic;
        }

        /* Custom Dates Section */
        #customDates {
            background: #f8fafc;
            border-radius: 12px;
            padding: 20px;
            margin-top: 20px;
            border: 1px solid #e5e7eb;
        }

        #customDates .form-group {
            margin-bottom: 15px;
        }

        #customDates label {
            color: #374151;
            font-size: 0.95rem;
        }

        /* Rank badges */
        .rank-option {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .rank-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .rank-lt { background: #dbeafe; color: #1e40af; }
        .rank-wo { background: #dcfce7; color: #166534; }
        .rank-po { background: #fef3c7; color: #92400e; }

        /* Buttons */
        .btn-container {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 140px;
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }

            .container {
                margin: 20px auto;
                padding: 0 15px;
            }

            .form-container {
                padding: 25px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .btn-container {
                flex-direction: column;
            }

            .btn {
                width: 100%;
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

        /* Form validation styles */
        .form-control:invalid {
            border-color: #ef4444;
        }

        .form-control:valid {
            border-color: #10b981;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="header-content">
            <h1>Add New Officer</h1>
            <p>Register a new officer to the 11th Lusaka Boys' Brigade Company</p>
        </div>
    </div>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="breadcrumb-content">
            <a href="../dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <span>/</span>
            <a href="../officers.php">Officers</a>
            <span>/</span>
            <span>Add Officer</span>
        </div>
    </div>

    <div class="container fade-in">
        <div class="form-container">
            <?php if (!empty($successMessage)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php elseif (!empty($errorMessage)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form action="add_officers.php" method="POST" enctype="multipart/form-data">
                <!-- Personal Information Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-user"></i>
                        Personal Information
                    </h3>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="first_name">
                                <i class="fas fa-user"></i>
                                First Name <span class="required">*</span>
                            </label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required 
                                   value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="last_name">
                                <i class="fas fa-user"></i>
                                Last Name <span class="required">*</span>
                            </label>
                            <input type="text" class="form-control" id="last_name" name="last_name" required 
                                   value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="rank">
                                <i class="fas fa-star"></i>
                                Rank <span class="required">*</span>
                            </label>
                            <select class="form-control" id="rank" name="rank" required>
                                <option value="">Select Rank</option>
                                <option value="Lt" <?php echo (isset($_POST['rank']) && $_POST['rank'] == 'Lt') ? 'selected' : ''; ?>>
                                    Lieutenant (Lt)
                                </option>
                                <option value="WO" <?php echo (isset($_POST['rank']) && $_POST['rank'] == 'WO') ? 'selected' : ''; ?>>
                                    Warrant Officer (WO)
                                </option>
                                <option value="PO" <?php echo (isset($_POST['rank']) && $_POST['rank'] == 'PO') ? 'selected' : ''; ?>>
                                    Potential Officer (PO)
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="section">
                                <i class="fas fa-users"></i>
                                Section <span class="required">*</span>
                            </label>
                            <select class="form-control" id="section" name="section" required>
                                <option value="">Select Section</option>
                                <option value="company" <?php echo (isset($_POST['section']) && $_POST['section'] == 'company') ? 'selected' : ''; ?>>
                                    Company Section
                                </option>
                                <option value="junior" <?php echo (isset($_POST['section']) && $_POST['section'] == 'junior') ? 'selected' : ''; ?>>
                                    Junior Section
                                </option>
                                <option value="anchor" <?php echo (isset($_POST['section']) && $_POST['section'] == 'anchor') ? 'selected' : ''; ?>>
                                    Anchor Section
                                </option>
                            </select>
                        </div>

                        <div class="form-group full-width">
                            <label for="address">
                                <i class="fas fa-map-marker-alt"></i>
                                Address <span class="required">*</span>
                            </label>
                            <input type="text" class="form-control" id="address" name="address" required 
                                   placeholder="Full residential address"
                                   value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>">
                        </div>
                    </div>
                </div>

                <!-- Service Information Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-calendar-alt"></i>
                        Service Information
                    </h3>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="date_of_joining">
                                <i class="fas fa-calendar-plus"></i>
                                Date of Joining <span class="required">*</span>
                            </label>
                            <input type="date" class="form-control" id="date_of_joining" name="date_of_joining" required 
                                   value="<?php echo isset($_POST['date_of_joining']) ? $_POST['date_of_joining'] : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="enrolled">
                                <i class="fas fa-check-circle"></i>
                                Enrollment Status <span class="required">*</span>
                            </label>
                            <select class="form-control" id="enrolled" name="enrolled" required>
                                <option value="">Select Status</option>
                                <option value="YES" <?php echo (isset($_POST['enrolled']) && $_POST['enrolled'] == 'YES') ? 'selected' : ''; ?>>
                                    YES - Enrolled
                                </option>
                                <option value="NO" <?php echo (isset($_POST['enrolled']) && $_POST['enrolled'] == 'NO') ? 'selected' : ''; ?>>
                                    NO - Not Enrolled
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="year_enrolled">
                                <i class="fas fa-calendar-check"></i>
                                Year Enrolled <span class="required">*</span>
                            </label>
                            <input type="date" class="form-control" id="year_enrolled" name="year_enrolled" required 
                                   value="<?php echo isset($_POST['year_enrolled']) ? $_POST['year_enrolled'] : ''; ?>">
                        </div>
                    </div>
                </div>

                <!-- Photo Upload Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-camera"></i>
                        Officer Photo
                    </h3>
                    
                    <div class="form-group">
                        <label for="image">
                            <i class="fas fa-image"></i>
                            Upload Photo
                        </label>
                        <div class="file-input-wrapper">
                            <input type="file" class="file-input" id="image" name="image" accept="image/*">
                            <div class="file-input-display">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Choose photo or drag and drop</span>
                            </div>
                        </div>
                        <div class="form-text">Accepted formats: JPG, JPEG, PNG, GIF. Max size: 2MB</div>
                    </div>
                </div>

                <!-- Training Courses Section -->
                <div class="course-section">
                    <h3>Training Courses</h3>
                    <div class="form-group">
                        <label for="courses">
                            <i class="fas fa-graduation-cap"></i>
                            Courses Completed
                        </label>
                        <select name="courses[]" class="form-control" id="courses" multiple onchange="updateCustomDates()">
                            <option value="Basic I">Basic I</option>
                            <option value="Basic II Company section">Basic II Company section</option>
                            <option value="Basic II junior section">Basic II junior section</option>
                            <option value="Basic III Company section">Basic III Company section</option>
                            <option value="Basic III junior section">Basic III junior section</option>
                            <option value="Captain's Course">Captain's Course</option>
                            <option value="Leadership Course">Leadership Course</option>
                            <option value="Badgework Course">Badgework Course</option>
                            <option value="Company Drill">Company Drill</option>
                            <option value="Figure Marching">Figure Marching</option>
                        </select>
                        <div class="form-text">Hold Ctrl (Windows) / Cmd (Mac) to select multiple courses.</div>
                    </div>

                    <div id="customDates"></div>
                </div>

                <div class="btn-container">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i>
                        Add Officer
                    </button>
                    <a href="../officers.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Back to Officers
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // JavaScript to dynamically add custom date inputs based on selected courses
        function updateCustomDates() {
            var courses = document.getElementById('courses');
            var selectedCourses = Array.from(courses.selectedOptions);
            var customDatesDiv = document.getElementById('customDates');
            
            // Clear previous custom date fields
            customDatesDiv.innerHTML = '';

            if (selectedCourses.length > 0) {
                var header = document.createElement('h4');
                header.style.color = '#1e40af';
                header.style.marginBottom = '15px';
                header.style.fontSize = '1.1rem';
                header.innerHTML = '<i class="fas fa-calendar-alt" style="margin-right: 8px; color: #3b82f6;"></i>Course Completion Dates';
                customDatesDiv.appendChild(header);

                selectedCourses.forEach(function(course) {
                    // Create a form group for the custom date of the selected course
                    var div = document.createElement('div');
                    div.classList.add('form-group');

                    var label = document.createElement('label');
                    label.setAttribute('for', course.value);
                    label.innerText = 'Completion Date for ' + course.text;

                    var input = document.createElement('input');
                    input.type = 'date';
                    input.classList.add('form-control');
                    input.name = 'course_dates[' + course.value + ']';
                    input.id = course.value;

                    div.appendChild(label);
                    div.appendChild(input);
                    customDatesDiv.appendChild(div);
                });
            }
        }

        // File input display update
        document.getElementById('image').addEventListener('change', function(e) {
            const display = document.querySelector('.file-input-display span');
            if (e.target.files.length > 0) {
                display.textContent = e.target.files[0].name;
            } else {
                display.textContent = 'Choose photo or drag and drop';
            }
        });

        // Form submission loading state
        document.querySelector('form').addEventListener('submit', function() {
            const submitBtn = document.querySelector('.btn-primary');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding Officer...';
            submitBtn.disabled = true;
        });

        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const inputs = form.querySelectorAll('input[required], select[required]');
            
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.value.trim() === '') {
                        this.style.borderColor = '#ef4444';
                    } else {
                        this.style.borderColor = '#10b981';
                    }
                });
            });

            // Set maximum date for joining and enrollment to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('date_of_joining').setAttribute('max', today);
            document.getElementById('year_enrolled').setAttribute('max', today);
        });
    </script>
</body>
</html>

<?php
$conn->close();
?>