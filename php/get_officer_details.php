<?php
require_once("db_connection.php");

if (isset($_GET['lt_id'])) {
    $officerId = $_GET['lt_id'];

    // Fetch officer details
    $officerSql = "SELECT * FROM lieutenants WHERE id = ?";
    $stmt = $conn->prepare($officerSql);
    $stmt->bind_param("i", $officerId);
    $stmt->execute();
    $officerResult = $stmt->get_result();
    $officer = $officerResult->fetch_assoc();

    // Fetch courses the officer is enrolled in
    $coursesSql = "SELECT c.course_name, c.course_code, e.date_enrolled FROM courses c 
                   JOIN enrollments e ON c.id = e.course_id 
                   WHERE e.lt_id = ?";
    $courseStmt = $conn->prepare($coursesSql);
    $courseStmt->bind_param("i", $officerId);
    $courseStmt->execute();
    $courseResult = $courseStmt->get_result();

    $courses = [];
    while ($course = $courseResult->fetch_assoc()) {
        $courses[] = $course;
    }

    // Combine officer details and courses into one array
    $officer['courses'] = $courses;

    // Send data as JSON
    echo json_encode($officer);
}
?>
