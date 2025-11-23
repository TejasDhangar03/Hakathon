<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: index.html');
    exit;
}

$email = $_SESSION['email'];

// Database configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = '';
$db_name = 'student_management';

// Create a connection to the database
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare and execute queries
// Get teacher's profile information
$query = "SELECT username FROM users WHERE email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$profile = $result->fetch_assoc();

if ($profile) {
    $teacherName = $profile['username'];

    // Get subjects, years, and subject_id for the teacher
    $query = "SELECT subject, year, subject_id, theory, practical FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $classesResult = $stmt->get_result();

    $classes = [];
    while ($row = $classesResult->fetch_assoc()) {
        $classes[] = [
            'subject' => $row['subject'],
            'year' => $row['year'],
            'subject_id' => $row['subject_id'],  // Include subject_id
            'theory' => $row['theory'],
            'practical' => $row['practical']
        ];
    }

    // Return data as JSON
    echo json_encode([
        'name' => $teacherName,
        'classes' => $classes
    ]);
} else {
    echo json_encode(['error' => 'Profile not found']);
}

// Close the connection
$conn->close();
