<?php
// Database connection
require_once("php/db_connection.php");

// Fetch upcoming events from database
$upcomingEvents = [];
$eventsSql = "SELECT * FROM events WHERE event_date >= CURDATE() AND status = 'Upcoming' ORDER BY event_date ASC, start_time ASC LIMIT 5";
$eventsResult = $conn->query($eventsSql);

if ($eventsResult && $eventsResult->num_rows > 0) {
    while ($eventRow = $eventsResult->fetch_assoc()) {
        $upcomingEvents[] = $eventRow;
    }
}

// Get all images from gallery folder
$galleryFolder = 'gallery/';
$supportedFormats = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
$galleryImages = [];

// Check if gallery folder exists
if (is_dir($galleryFolder)) {
    // Scan directory for image files
    $files = scandir($galleryFolder);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($extension, $supportedFormats)) {
                $galleryImages[] = $galleryFolder . $file;
            }
        }
    }
}

// If no images found, use default images
if (empty($galleryImages)) {
    $defaultImages = ['pic/event1.png', 'pic/event2.png', 'pic/event3.png'];
    foreach ($defaultImages as $defaultImage) {
        if (file_exists($defaultImage)) {
            $galleryImages[] = $defaultImage;
        }
    }
}

// Create slides - always show exactly 3 images per slide
$totalImages = count($galleryImages);
$slides = [];

if ($totalImages > 0) {
    if ($totalImages >= 3) {
        // If we have 3 or more images, create regular slides
        for ($i = 0; $i < $totalImages; $i += 3) {
            $slide = [];
            for ($j = 0; $j < 3; $j++) {
                if ($i + $j < $totalImages) {
                    $slide[] = $galleryImages[$i + $j];
                } else {
                    // If we don't have enough images to complete the slide,
                    // loop back to the beginning
                    $slide[] = $galleryImages[($i + $j) % $totalImages];
                }
            }
            $slides[] = $slide;
        }
    } else {
        // If we have less than 3 images, create one slide and duplicate images
        $slide = [];
        for ($i = 0; $i < 3; $i++) {
            $slide[] = $galleryImages[$i % $totalImages];
        }
        $slides = [$slide];
    }
}

$totalSlides = count($slides);

// Close database connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>11th Lusaka Boys' Brigade Company</title>
  <meta name="description" content="Welcome to the 11th Lusaka Boys' Brigade Company Website" />
  <meta name="keywords" content="boys, brigade, youth, christian, uniformed, organization, lusaka" />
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
      height: 250px;
      object-fit: cover;
      border-bottom: 5px solid #1e40af;
    }

    /* Main Content */
    #pgcontent {
      padding: 40px;
      position: relative;
    }

    h3 {
      color: #1e40af;
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 20px;
      position: relative;
    }

    h3::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 0;
      width: 80px;
      height: 4px;
      background: linear-gradient(90deg, #3b82f6, #60a5fa);
      border-radius: 2px;
    }

    p {
      font-size: 1.1rem;
      line-height: 1.8;
      margin-bottom: 20px;
      color: #4b5563;
    }

    /* Logo Image */
    #pgcontent img {
      float: right;
      margin: 0 0 20px 30px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      border: 3px solid #e5e7eb;
      transition: transform 0.3s ease;
    }

    #pgcontent img:hover {
      transform: scale(1.05);
    }

    /* Events Section */
    #events {
      margin: 40px;
      padding: 30px;
      background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
      border-radius: 15px;
      border-left: 5px solid #3b82f6;
    }

    #events h3 {
      font-size: 2rem;
      margin-bottom: 25px;
      display: flex;
      align-items: center;
    }

    #events h3::before {
      content: '\f073';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      margin-right: 15px;
      color: #3b82f6;
    }

    #events ul {
      list-style: none;
    }

    #events li {
      background: white;
      margin-bottom: 15px;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      border-left: 4px solid #3b82f6;
      transition: transform 0.3s ease;
      position: relative;
    }

    #events li:hover {
      transform: translateX(10px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    #events strong {
      color: #1e40af;
      font-weight: 600;
    }

    .event-date {
      background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
      color: white;
      padding: 6px 12px;
      border-radius: 15px;
      font-size: 0.85rem;
      font-weight: 600;
      display: inline-block;
      margin-bottom: 8px;
    }

    .event-meta {
      display: flex;
      gap: 15px;
      margin-top: 8px;
      font-size: 0.9rem;
      color: #6b7280;
    }

    .event-meta span {
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .event-type {
      background: rgba(59, 130, 246, 0.1);
      color: #1e40af;
      padding: 4px 8px;
      border-radius: 8px;
      font-size: 0.8rem;
      font-weight: 600;
      position: absolute;
      top: 15px;
      right: 15px;
    }

    .no-events {
      text-align: center;
      color: #6b7280;
      font-style: italic;
      padding: 30px;
      background: white;
      border-radius: 10px;
      border: 2px dashed #d1d5db;
    }

    .no-events i {
      font-size: 2rem;
      margin-bottom: 10px;
      display: block;
      color: #9ca3af;
    }

    .view-all-events {
      text-align: center;
      margin-top: 20px;
    }

    .view-all-events a {
      display: inline-flex;
      align-items: center;
      background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
      color: white;
      text-decoration: none;
      padding: 12px 25px;
      border-radius: 20px;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
    }

    .view-all-events a:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
      color: white;
      text-decoration: none;
    }

    .view-all-events a i {
      margin-right: 8px;
    }

    /* Gallery Section */
    #gallery {
      margin: 40px;
      padding: 30px;
      background: linear-gradient(135deg, #fefefe 0%, #f3f4f6 100%);
      border-radius: 15px;
      border-left: 5px solid #10b981;
      position: relative;
      overflow: hidden;
    }

    #gallery h3 {
      font-size: 2rem;
      margin-bottom: 25px;
      display: flex;
      align-items: center;
    }

    #gallery h3::before {
      content: '\f03e';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      margin-right: 15px;
      color: #10b981;
    }

    .gallery-container {
      position: relative;
      width: 100%;
      overflow: hidden;
    }

    .gallery-slideshow {
      display: flex;
      transition: transform 0.5s ease-in-out;
      min-height: 250px;
    }

    .gallery-slide {
      flex: 0 0 100%;
      display: flex;
      gap: 15px;
      padding: 10px;
      box-sizing: border-box;
    }

    .gallery-slide img {
      flex: 1;
      width: calc(33.333% - 10px);
      height: 200px;
      object-fit: cover;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .gallery-slide img:hover {
      transform: scale(1.05);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }

    .image-counter {
      text-align: center;
      margin-top: 15px;
      color: #6b7280;
      font-size: 0.9rem;
      font-weight: 500;
    }

    /* Gallery Controls */
    .gallery-controls {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 20px;
      margin-top: 25px;
    }

    .gallery-btn {
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      color: white;
      border: none;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
      box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
      font-size: 1.2rem;
    }

    .gallery-btn:hover {
      transform: scale(1.1);
      box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
    }

    .gallery-btn:disabled {
      background: #9ca3af;
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
    }

    .gallery-dots {
      display: flex;
      gap: 10px;
      margin: 0 20px;
    }

    .gallery-dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: #d1d5db;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .gallery-dot.active {
      background: #10b981;
      transform: scale(1.2);
    }

    .gallery-dot:hover {
      background: #10b981;
    }

    /* Fullscreen Image Viewer */
    .image-viewer {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.95);
      z-index: 2000;
      align-items: center;
      justify-content: center;
      flex-direction: column;
    }

    .image-viewer.active {
      display: flex;
    }

    .viewer-image {
      max-width: 90%;
      max-height: 80vh;
      object-fit: contain;
      border-radius: 10px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
    }

    .viewer-caption {
      color: white;
      margin-top: 20px;
      font-size: 1.2rem;
      text-align: center;
    }

    .viewer-close {
      position: absolute;
      top: 20px;
      right: 20px;
      background: none;
      border: none;
      color: white;
      font-size: 2rem;
      cursor: pointer;
      transition: color 0.3s ease;
    }

    .viewer-close:hover {
      color: #10b981;
    }

    .viewer-nav {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      background: rgba(255, 255, 255, 0.1);
      border: none;
      color: white;
      width: 60px;
      height: 60px;
      border-radius: 50%;
      cursor: pointer;
      font-size: 1.5rem;
      transition: all 0.3s ease;
    }

    .viewer-nav:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: translateY(-50%) scale(1.1);
    }

    .viewer-nav.prev {
      left: 20px;
    }

    .viewer-nav.next {
      right: 20px;
    }

    /* Contact Section */
    .contact-section {
      margin: 40px;
      padding: 30px;
      background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
      border-radius: 15px;
      border-left: 5px solid #f59e0b;
    }

    .contact-section h3 {
      font-size: 2rem;
      margin-bottom: 25px;
      display: flex;
      align-items: center;
    }

    .contact-section h3::before {
      content: '\f095';
      font-family: 'Font Awesome 6 Free';
      font-weight: 900;
      margin-right: 15px;
      color: #f59e0b;
    }

    .contact-info {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .contact-item {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      display: flex;
      align-items: center;
    }

    .contact-item i {
      font-size: 1.5rem;
      color: #f59e0b;
      margin-right: 15px;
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

      #pgcontent {
        padding: 20px;
      }

      #pgcontent img {
        float: none;
        display: block;
        margin: 20px auto;
        max-width: 100%;
      }

      h3 {
        font-size: 2rem;
      }

      #events,
      #gallery,
      .contact-section {
        margin: 20px;
        padding: 20px;
      }

      .gallery-slide {
        flex-direction: column;
        gap: 10px;
      }

      .gallery-slide img {
        width: 100%;
        height: 150px;
      }

      .event-meta {
        flex-direction: column;
        gap: 5px;
      }

      .event-type {
        position: static;
        margin-top: 10px;
        display: inline-block;
      }
      
      .viewer-nav {
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
      }
    }

    /* Smooth scrolling */
    html {
      scroll-behavior: smooth;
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
      <a href="#home">Home</a>
      <a href="php/about.html">About</a>
      <a href="php/contact.html">Contact</a>
      <a href="management.php">Login</a>
      <button class="mobile-toggle" onclick="toggleMobileNav()">
        <i class="fas fa-bars"></i>
      </button>
    </div>

    <!-- Responsive Header Image -->
    <picture>
      <source media="(min-width: 1009px)" srcset="pic/header_1200.png" />
      <source media="(min-width: 769px)" srcset="pic/header_1008.png" />
      <source media="(min-width: 601px)" srcset="pic/header_768.png" />
      <img src="pic/header_600.png" alt="11th Lusaka Boys' Brigade" />
    </picture>

    <!-- Secondary Navigation -->
    <div class="topnav" id="myTopnav">
      <a href="news.html">News</a>
      <div class="dropdown">
        <button class="dropbtn">Activities & Events</button>
        <div class="dropdown-content">
          <a href="events.html"><i class="fas fa-calendar-alt"></i> Calendar of Events</a>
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

    <!-- Page Content -->
    <div id="pgcontent">
      <h3>Welcome to the 11th Lusaka Boys' Brigade Company</h3>
      <img src="pic/logo.png" alt="Company Logo" width="240" height="200" />
      <p>
        The 11th Lusaka Boys' Brigade Company is committed to the development of young boys into responsible Christian men through discipline, leadership, and community service. Join us as we stay <strong>Sure & Steadfast</strong>.
      </p>
      <p>
        The company is situated at Jordan Congregation in Matero Consistory. The company upholds the legacy of the Boys' Brigade movement through spiritual and physical training programs that build character, develop leadership skills, and strengthen faith.
      </p>
    </div>

    <!-- Events Section -->
    <div id="events">
      <h3>Upcoming Events</h3>
      <?php if (!empty($upcomingEvents)): ?>
        <ul>
          <?php foreach ($upcomingEvents as $event): ?>
            <li>
              <div class="event-type"><?php echo htmlspecialchars($event['event_type']); ?></div>
              <div class="event-date">
                <?php 
                $eventDate = new DateTime($event['event_date']);
                echo $eventDate->format('M j, Y'); 
                ?>
              </div>
              <strong><?php echo htmlspecialchars($event['title']); ?></strong>
              <?php if (!empty($event['description'])): ?>
                <br><small style="color: #6b7280;"><?php echo htmlspecialchars($event['description']); ?></small>
              <?php endif; ?>
              
              <div class="event-meta">
                <?php if (!empty($event['start_time'])): ?>
                  <span>
                    <i class="fas fa-clock"></i>
                    <?php 
                    $startTime = new DateTime($event['start_time']);
                    echo $startTime->format('g:i A');
                    if (!empty($event['end_time'])) {
                        $endTime = new DateTime($event['end_time']);
                        echo ' - ' . $endTime->format('g:i A');
                    }
                    ?>
                  </span>
                <?php endif; ?>
                
                <span>
                  <i class="fas fa-map-marker-alt"></i>
                  <?php echo htmlspecialchars($event['location']); ?>
                </span>
                
                <?php if (!empty($event['section']) && $event['section'] != 'All'): ?>
                  <span>
                    <i class="fas fa-users"></i>
                    <?php echo htmlspecialchars($event['section']); ?> Section
                  </span>
                <?php endif; ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
        
        <div class="view-all-events">
          <a href="php/events.php">
            <i class="fas fa-calendar-alt"></i> View All Events
          </a>
        </div>
      <?php else: ?>
        <div class="no-events">
          <i class="fas fa-calendar-times"></i>
          <p>No upcoming events scheduled at the moment.</p>
          <small>Check back soon for new events and activities!</small>
        </div>
      <?php endif; ?>
    </div>

    <!-- Gallery Section -->
    <div id="gallery">
      <h3>Gallery</h3>
      <div class="gallery-container">
        <div class="gallery-slideshow" id="gallerySlideshow">
          <?php if (!empty($slides)): ?>
            <?php foreach ($slides as $slideIndex => $slide): ?>
              <div class="gallery-slide" data-slide="<?php echo $slideIndex; ?>">
                <?php foreach ($slide as $imageIndex => $imagePath): ?>
                  <?php
                  // Find the original image index
                  $originalIndex = array_search($imagePath, $galleryImages);
                  if ($originalIndex === false) {
                      $originalIndex = 0; // Default to first image if not found
                  }
                  ?>
                  <img 
                    src="<?php echo htmlspecialchars($imagePath); ?>" 
                    alt="Gallery Image <?php echo $originalIndex + 1; ?>" 
                    data-original-index="<?php echo $originalIndex; ?>"
                    onclick="openImageViewer(<?php echo $originalIndex; ?>)"
                  />
                <?php endforeach; ?>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="gallery-slide">
              <p style="text-align: center; color: #6b7280; font-style: italic; width: 100%;">
                No images found in gallery folder
              </p>
            </div>
          <?php endif; ?>
        </div>
        
        <?php if (!empty($slides) && $totalSlides > 1): ?>
          <div class="gallery-controls">
            <button class="gallery-btn" onclick="prevSlide()" id="prevBtn">
              <i class="fas fa-chevron-left"></i>
            </button>
            
            <div class="gallery-dots" id="galleryDots">
              <?php for ($i = 0; $i < $totalSlides; $i++): ?>
                <div class="gallery-dot <?php echo $i === 0 ? 'active' : ''; ?>" 
                     onclick="goToSlide(<?php echo $i; ?>)"></div>
              <?php endfor; ?>
            </div>
            
            <button class="gallery-btn" onclick="nextSlide()" id="nextBtn">
              <i class="fas fa-chevron-right"></i>
            </button>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Image Viewer Modal -->
    <div class="image-viewer" id="imageViewer">
      <button class="viewer-close" onclick="closeImageViewer()">
        <i class="fas fa-times"></i>
      </button>
      <img class="viewer-image" id="viewerImage" alt="Fullscreen Image">
      <p class="viewer-caption" id="viewerCaption"></p>
      <button class="viewer-nav prev" onclick="viewerPrevImage()">
        <i class="fas fa-chevron-left"></i>
      </button>
      <button class="viewer-nav next" onclick="viewerNextImage()">
        <i class="fas fa-chevron-right"></i>
      </button>
    </div>

    <!-- Contact Section -->
    <div class="contact-section">
      <h3>Get In Touch</h3>
      <div class="contact-info">
        <div class="contact-item">
          <i class="fas fa-map-marker-alt"></i>
          <div>
            <strong>Location</strong><br>
            Jordan Congregation, Matero Consistory<br>
            Lusaka, Zambia
          </div>
        </div>
        <div class="contact-item">
          <i class="fas fa-phone"></i>
          <div>
            <strong>Phone</strong><br>
            +260 XXX XXX XXX<br>
            Contact us for details
          </div>
        </div>
        <div class="contact-item">
          <i class="fas fa-envelope"></i>
          <div>
            <strong>Email</strong><br>
            info@11thlbb.org<br>
            We'd love to hear from you
          </div>
        </div>
      </div>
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
    // Gallery variables
    let currentSlide = 0;
    let totalSlides = <?php echo $totalSlides ?? 0; ?>;
    let galleryImages = <?php echo json_encode($galleryImages ?? []); ?>;
    let currentViewerIndex = 0;
    let autoSlideInterval;

    function toggleMobileNav() {
      var nav = document.getElementById("mainNav");
      if (nav.className === "topnav") {
        nav.className += " responsive";
      } else {
        nav.className = "topnav";
      }
    }

    // Gallery Functions
    function updateSlide() {
      const slideshow = document.getElementById('gallerySlideshow');
      const translateX = -(currentSlide * 100);
      slideshow.style.transform = `translateX(${translateX}%)`;
      
      // Update active dot
      const dots = document.querySelectorAll('.gallery-dot');
      dots.forEach((dot, index) => {
        dot.classList.toggle('active', index === currentSlide);
      });
      
      // Update button states
      document.getElementById('prevBtn').disabled = currentSlide === 0;
      document.getElementById('nextBtn').disabled = currentSlide === totalSlides - 1;
    }

    function nextSlide() {
      if (currentSlide < totalSlides - 1) {
        currentSlide++;
      } else {
        // Loop back to first slide
        currentSlide = 0;
      }
      updateSlide();
    }

    function prevSlide() {
      if (currentSlide > 0) {
        currentSlide--;
      } else {
        // Loop to last slide
        currentSlide = totalSlides - 1;
      }
      updateSlide();
    }

    function goToSlide(slideIndex) {
      currentSlide = slideIndex;
      updateSlide();
    }

    // Image Viewer Functions
    function openImageViewer(imageIndex) {
      if (galleryImages.length === 0) return;
      
      currentViewerIndex = imageIndex;
      const viewer = document.getElementById('imageViewer');
      const viewerImage = document.getElementById('viewerImage');
      const viewerCaption = document.getElementById('viewerCaption');
      
      viewerImage.src = galleryImages[currentViewerIndex];
      viewerCaption.textContent = `Image ${currentViewerIndex + 1} of ${galleryImages.length}`;
      viewer.classList.add('active');
      
      // Pause auto-slide when viewing images
      if (autoSlideInterval) {
        clearInterval(autoSlideInterval);
      }
      
      // Prevent scrolling when viewer is open
      document.body.style.overflow = 'hidden';
    }

    function closeImageViewer() {
      document.getElementById('imageViewer').classList.remove('active');
      document.body.style.overflow = '';
      
      // Restart auto-slide
      startAutoSlide();
    }

    function viewerNextImage() {
      currentViewerIndex = (currentViewerIndex + 1) % galleryImages.length;
      const viewerImage = document.getElementById('viewerImage');
      const viewerCaption = document.getElementById('viewerCaption');
      
      viewerImage.src = galleryImages[currentViewerIndex];
      viewerCaption.textContent = `Image ${currentViewerIndex + 1} of ${galleryImages.length}`;
    }

    function viewerPrevImage() {
      currentViewerIndex = (currentViewerIndex - 1 + galleryImages.length) % galleryImages.length;
      const viewerImage = document.getElementById('viewerImage');
      const viewerCaption = document.getElementById('viewerCaption');
      
      viewerImage.src = galleryImages[currentViewerIndex];
      viewerCaption.textContent = `Image ${currentViewerIndex + 1} of ${galleryImages.length}`;
    }

    // Auto slide functionality
    function startAutoSlide() {
      if (totalSlides > 1) {
        autoSlideInterval = setInterval(nextSlide, 3000); // Change slide every 3 seconds
      }
    }

    function stopAutoSlide() {
      if (autoSlideInterval) {
        clearInterval(autoSlideInterval);
      }
    }

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
      const viewer = document.getElementById('imageViewer');
      
      if (viewer.classList.contains('active')) {
        // In image viewer
        switch(e.key) {
          case 'ArrowLeft':
            viewerPrevImage();
            break;
          case 'ArrowRight':
            viewerNextImage();
            break;
          case 'Escape':
            closeImageViewer();
            break;
        }
      } else {
        // In gallery slideshow
        switch(e.key) {
          case 'ArrowLeft':
            prevSlide();
            break;
          case 'ArrowRight':
            nextSlide();
            break;
        }
      }
    });

    // Touch/swipe support for mobile
    let touchStartX = 0;
    let touchEndX = 0;
    
    const galleryContainer = document.querySelector('.gallery-container');
    if (galleryContainer) {
      galleryContainer.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
      }, false);
      
      galleryContainer.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
      }, false);
    }

    function handleSwipe() {
      const swipeThreshold = 50;
      
      if (touchEndX < touchStartX - swipeThreshold) {
        // Swipe left - next slide
        nextSlide();
      }
      
      if (touchEndX > touchStartX + swipeThreshold) {
        // Swipe right - previous slide
        prevSlide();
      }
    }

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });

    // Add loading animation to elements
    window.addEventListener('load', function() {
      const elements = document.querySelectorAll('#events, #gallery, .contact-section');
      elements.forEach((el, index) => {
        setTimeout(() => {
          el.classList.add('fade-in');
        }, index * 200);
      });
      
      // Start auto-slide
      startAutoSlide();
      
      // Pause auto-slide on hover
      const gallery = document.getElementById('gallery');
      if (gallery) {
        gallery.addEventListener('mouseenter', stopAutoSlide);
        gallery.addEventListener('mouseleave', startAutoSlide);
      }
    });

    // Handle window resize
    window.addEventListener('resize', updateSlide);
  </script>
</body>
</html>