<?php
// Database connection
require_once("db_connection.php");

// Initialize filter variables
$filterType = isset($_GET['type']) ? $_GET['type'] : '';
$filterSection = isset($_GET['section']) ? $_GET['section'] : '';
$filterMonth = isset($_GET['month']) ? $_GET['month'] : '';
$filterYear = isset($_GET['year']) ? $_GET['year'] : '';

// Base query
$sql = "SELECT * FROM events WHERE 1=1";

// Apply filters
if (!empty($filterType)) {
    $sql .= " AND event_type = '" . $conn->real_escape_string($filterType) . "'";
}
if (!empty($filterSection)) {
    $sql .= " AND section = '" . $conn->real_escape_string($filterSection) . "'";
}
if (!empty($filterMonth) && !empty($filterYear)) {
    $sql .= " AND MONTH(event_date) = '" . $conn->real_escape_string($filterMonth) . "'";
    $sql .= " AND YEAR(event_date) = '" . $conn->real_escape_string($filterYear) . "'";
}

// Order by date
$sql .= " ORDER BY event_date ASC, start_time ASC";

// Execute query
$result = $conn->query($sql);

// Get event types for filter
$eventTypesQuery = "SELECT DISTINCT event_type FROM events ORDER BY event_type";
$eventTypesResult = $conn->query($eventTypesQuery);
$eventTypes = [];
if ($eventTypesResult && $eventTypesResult->num_rows > 0) {
    while ($row = $eventTypesResult->fetch_assoc()) {
        $eventTypes[] = $row['event_type'];
    }
}

// Get sections for filter
$sectionsQuery = "SELECT DISTINCT section FROM events ORDER BY section";
$sectionsResult = $conn->query($sectionsQuery);
$sections = [];
if ($sectionsResult && $sectionsResult->num_rows > 0) {
    while ($row = $sectionsResult->fetch_assoc()) {
        $sections[] = $row['section'];
    }
}

// Get years for filter
$yearsQuery = "SELECT DISTINCT YEAR(event_date) as year FROM events ORDER BY year DESC";
$yearsResult = $conn->query($yearsQuery);
$years = [];
if ($yearsResult && $yearsResult->num_rows > 0) {
    while ($row = $yearsResult->fetch_assoc()) {
        $years[] = $row['year'];
    }
}

// Group events by month and year for display
$groupedEvents = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $date = new DateTime($row['event_date']);
        $monthYear = $date->format('F Y');
        
        if (!isset($groupedEvents[$monthYear])) {
            $groupedEvents[$monthYear] = [];
        }
        
        $groupedEvents[$monthYear][] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - 11th Lusaka Boys' Brigade</title>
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

        /* Container */
        div#pagecont {
            max-width: 1200px;
            margin: 20px auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        /* Header Navigation */
        .topnav {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            padding: 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .topnav a {
            color: white;
            padding: 18px 25px;
            text-decoration: none;
            display: inline-block;
            font-weight: 500;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
        }

        .topnav a:hover {
            background: rgba(255, 255, 255, 0.1);
            border-bottom: 3px solid #60a5fa;
            transform: translateY(-2px);
        }

        .topnav a.active {
            background: rgba(255, 255, 255, 0.2);
            border-bottom: 3px solid #60a5fa;
        }

        /* Mobile Navigation Toggle */
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            padding: 15px 20px;
            cursor: pointer;
            float: right;
        }

        /* Secondary Navigation */
        #myTopnav {
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Dropdown Styles */
        .dropdown {
            display: inline-block;
            position: relative;
        }

        .dropbtn {
            background: none;
            border: none;
            color: white;
            padding: 18px 25px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
        }

        .dropbtn:hover {
            background: rgba(255, 255, 255, 0.1);
            border-bottom: 3px solid #60a5fa;
        }

        .dropbtn::after {
            content: '\f107';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            margin-left: 8px;
            transition: transform 0.3s ease;
        }

        .dropdown:hover .dropbtn::after {
            transform: rotate(180deg);
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background: white;
            min-width: 220px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            border-radius: 8px;
            overflow: hidden;
            top: 100%;
            left: 0;
        }

        .dropdown:hover .dropdown-content {
            display: block;
            animation: fadeInDown 0.3s ease;
        }

        .dropdown-content a {
            color: #1e40af;
            padding: 15px 20px;
            text-decoration: none;
            display: block;
            transition: all 0.3s ease;
            border-bottom: 1px solid #f1f5f9;
        }

        .dropdown-content a:hover {
            background: #f8fafc;
            color: #1e3a8a;
            padding-left: 25px;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header Image */
        picture img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 5px solid #1e40af;
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            padding: 40px;
            text-align: center;
            position: relative;
        }

        .page-header h1 {
            color: #1e40af;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }

        .page-header h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
            border-radius: 2px;
        }

        .page-header p {
            font-size: 1.1rem;
            color: #4b5563;
            max-width: 800px;
            margin: 0 auto;
        }

        /* Filter Section */
        .filter-section {
            background: white;
            padding: 20px 40px;
            border-bottom: 1px solid #e5e7eb;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
            justify-content: center;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            min-width: 200px;
        }

        .filter-group label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #4b5563;
            margin-bottom: 5px;
        }

        .filter-group select {
            padding: 10px 15px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #f9fafb;
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            color: #1f2937;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-group select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        .filter-button {
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
        }

        .filter-reset {
            background: #f3f4f6;
            color: #4b5563;
            border: 1px solid #d1d5db;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-reset:hover {
            background: #e5e7eb;
            color: #1f2937;
        }

        /* Events Container */
        .events-container {
            padding: 40px;
        }

        .month-section {
            margin-bottom: 40px;
        }

        .month-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            position: relative;
        }

        .month-header h2 {
            color: #1e40af;
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
        }

        .month-header h2::before {
            content: '\f073';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            margin-right: 15px;
            color: #3b82f6;
            font-size: 1.5rem;
        }

        .month-header::after {
            content: '';
            flex-grow: 1;
            height: 2px;
            background: linear-gradient(90deg, #e5e7eb 0%, transparent 100%);
            margin-left: 20px;
        }

        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }

        .event-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .event-header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 15px 20px;
            position: relative;
        }

        .event-date {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .event-date i {
            font-size: 1rem;
        }

        .event-time {
            font-size: 0.9rem;
            opacity: 0.9;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .event-time i {
            font-size: 0.8rem;
        }

        .event-type {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .event-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .event-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 10px;
        }

        .event-description {
            color: #4b5563;
            font-size: 0.95rem;
            margin-bottom: 15px;
            flex-grow: 1;
        }

        .event-meta {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: auto;
        }

        .event-location, .event-section {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #6b7280;
            font-size: 0.9rem;
        }

        .event-location i, .event-section i {
            color: #3b82f6;
            font-size: 1rem;
            width: 16px;
            text-align: center;
        }

        .event-footer {
            padding: 15px 20px;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .event-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-upcoming {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-ongoing {
            background: #dcfce7;
            color: #166534;
        }

        .status-completed {
            background: #f3f4f6;
            color: #4b5563;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-postponed {
            background: #fef3c7;
            color: #92400e;
        }

        .event-details-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .event-details-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
        }

        /* No Events Message */
        .no-events {
            text-align: center;
            padding: 60px 20px;
            background: #f9fafb;
            border-radius: 15px;
            border: 2px dashed #d1d5db;
        }

        .no-events i {
            font-size: 3rem;
            color: #9ca3af;
            margin-bottom: 20px;
        }

        .no-events h3 {
            color: #4b5563;
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .no-events p {
            color: #6b7280;
            max-width: 500px;
            margin: 0 auto;
        }

        /* Footer */
        #footer {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            font-weight: 500;
            position: relative;
        }

        #footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, #60a5fa, #93c5fd);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .mobile-toggle {
                display: block;
            }

            .topnav a:not(.mobile-toggle) {
                display: none;
            }

            .topnav.responsive a {
                display: block;
                width: 100%;
                text-align: left;
            }

            #myTopnav a,
            #myTopnav .dropdown {
                display: block;
                width: 100%;
            }

            .dropdown-content {
                position: static;
                display: none;
                box-shadow: none;
                background: rgba(255, 255, 255, 0.1);
            }

            .dropdown:hover .dropdown-content {
                display: block;
            }

            div#pagecont {
                margin: 10px;
                border-radius: 10px;
            }

            .page-header {
                padding: 30px 20px;
            }

            .page-header h1 {
                font-size: 2rem;
            }

            .filter-section {
                padding: 20px;
            }

            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-group {
                width: 100%;
            }

            .events-container {
                padding: 20px;
            }

            .events-grid {
                grid-template-columns: 1fr;
            }

            .month-header h2 {
                font-size: 1.5rem;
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
    <div id="pagecont" class="fade-in">
        <!-- Main Navigation -->
        <div class="topnav" id="mainNav">
            <a href="../index.php">Home</a>
            <a href="about.html">About</a>
            <a href="contact.html">Contact</a>
            <a href="../management.php">Login</a>
            <button class="mobile-toggle" onclick="toggleMobileNav()">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- Responsive Header Image -->
        <picture>
            <source media="(min-width: 1009px)" srcset="../pic/header_1200.png" />
            <source media="(min-width: 769px)" srcset="../pic/header_1008.png" />
            <source media="(min-width: 601px)" srcset="../pic/header_768.png" />
            <img src="../pic/header_600.png" alt="11th Lusaka Boys' Brigade" />
        </picture>

        <!-- Secondary Navigation -->
        <div class="topnav" id="myTopnav">
            <a href="news.html">News</a>
            <div class="dropdown">
                <button class="dropbtn">Activities & Events</button>
                <div class="dropdown-content">
                    <a href="events.php" class="active"><i class="fas fa-calendar-alt"></i> Calendar of Events</a>
                    <a href="resources.html"><i class="fas fa-book"></i> Resources</a>
                    <a href="training.html"><i class="fas fa-graduation-cap"></i> Training Courses</a>
                </div>
            </div>
            <a href="history.html">History</a>
            <div class="dropdown">
                <button class="dropbtn">Join</button>
                <div class="dropdown-content">
                    <a href="join_info.html"><i class="fas fa-info-circle"></i> Information</a>
                    <a href="join_youth.html"><i class="fas fa-users"></i> Youth Programs</a>
                    <a href="join_adults.html"><i class="fas fa-user-tie"></i> Adult Volunteers</a>
                </div>
            </div>
        </div>

        <!-- Page Header -->
        <div class="page-header">
            <h1>Events Calendar</h1>
            <p>Stay up to date with all the activities and events happening at the 11th Lusaka Boys' Brigade Company.</p>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <form class="filter-form" method="GET" action="events.php">
                <div class="filter-group">
                    <label for="type">Event Type</label>
                    <select name="type" id="type">
                        <option value="">All Types</option>
                        <?php foreach ($eventTypes as $type): ?>
                            <option value="<?php echo htmlspecialchars($type); ?>" <?php echo ($filterType == $type) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($type); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="section">Section</label>
                    <select name="section" id="section">
                        <option value="">All Sections</option>
                        <?php foreach ($sections as $section): ?>
                            <option value="<?php echo htmlspecialchars($section); ?>" <?php echo ($filterSection == $section) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($section); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="month">Month</label>
                    <select name="month" id="month">
                        <option value="">All Months</option>
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo ($filterMonth == $i) ? 'selected' : ''; ?>>
                                <?php echo date('F', mktime(0, 0, 0, $i, 1)); ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="year">Year</label>
                    <select name="year" id="year">
                        <option value="">All Years</option>
                        <?php foreach ($years as $year): ?>
                            <option value="<?php echo $year; ?>" <?php echo ($filterYear == $year) ? 'selected' : ''; ?>>
                                <?php echo $year; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <button type="submit" class="filter-button">
                        <i class="fas fa-filter"></i> Apply Filters
                    </button>
                    <a href="events.php" class="filter-reset">
                        <i class="fas fa-undo"></i> Reset Filters
                    </a>
                </div>
            </form>
        </div>

        <!-- Events Container -->
        <div class="events-container">
            <?php if (empty($groupedEvents)): ?>
                <div class="no-events">
                    <i class="fas fa-calendar-times"></i>
                    <h3>No Events Found</h3>
                    <p>There are no events matching your current filters. Please try different filter options or check back later for new events.</p>
                </div>
            <?php else: ?>
                <?php foreach ($groupedEvents as $monthYear => $events): ?>
                    <div class="month-section">
                        <div class="month-header">
                            <h2><?php echo $monthYear; ?></h2>
                        </div>
                        <div class="events-grid">
                            <?php foreach ($events as $event): ?>
                                <div class="event-card">
                                    <div class="event-header">
                                        <div class="event-date">
                                            <i class="fas fa-calendar-day"></i>
                                            <?php 
                                            $eventDate = new DateTime($event['event_date']);
                                            echo $eventDate->format('l, F j, Y'); 
                                            ?>
                                        </div>
                                        <?php if (!empty($event['start_time'])): ?>
                                            <div class="event-time">
                                                <i class="fas fa-clock"></i>
                                                <?php 
                                                $startTime = new DateTime($event['start_time']);
                                                echo $startTime->format('g:i A');
                                                if (!empty($event['end_time'])) {
                                                    $endTime = new DateTime($event['end_time']);
                                                    echo ' - ' . $endTime->format('g:i A');
                                                }
                                                ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="event-type">
                                            <?php echo htmlspecialchars($event['event_type']); ?>
                                        </div>
                                    </div>
                                    <div class="event-body">
                                        <div class="event-title">
                                            <?php echo htmlspecialchars($event['title']); ?>
                                        </div>
                                        <div class="event-description">
                                            <?php 
                                            if (!empty($event['description'])) {
                                                $desc = htmlspecialchars($event['description']);
                                                echo (strlen($desc) > 150) ? substr($desc, 0, 150) . '...' : $desc;
                                            } else {
                                                echo '<em>No description available</em>';
                                            }
                                            ?>
                                        </div>
                                        <div class="event-meta">
                                            <div class="event-location">
                                                <i class="fas fa-map-marker-alt"></i>
                                                <?php echo htmlspecialchars($event['location']); ?>
                                            </div>
                                            <?php if (!empty($event['section']) && $event['section'] != 'All'): ?>
                                                <div class="event-section">
                                                    <i class="fas fa-users"></i>
                                                    <?php echo htmlspecialchars($event['section']); ?> Section
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="event-footer">
                                        <div class="event-status status-<?php echo strtolower($event['status']); ?>">
                                            <?php echo htmlspecialchars($event['status']); ?>
                                        </div>
                                        <a href="event_details.php?id=<?php echo $event['event_id']; ?>" class="event-details-btn">
                                            <i class="fas fa-info-circle"></i> Details
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Footer -->
        <div id="footer">
            <p>&copy; 2025 11th Lusaka Boys' Brigade Company | Sure & Steadfast</p>
            <p style="margin-top: 10px; font-size: 0.9rem; opacity: 0.8;">
                Building Christian character in young men since our founding
            </p>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        function toggleMobileNav() {
            var nav = document.getElementById("mainNav");
            if (nav.className === "topnav") {
                nav.className += " responsive";
            } else {
                nav.className = "topnav";
            }
        }

        // Add loading animation to elements
        window.addEventListener('load', function() {
            const elements = document.querySelectorAll('.month-section');
            elements.forEach((el, index) => {
                setTimeout(() => {
                    el.classList.add('fade-in');
                }, index * 200);
            });
        });
    </script>
</body>
</html>

<?php
$conn->close();
?>