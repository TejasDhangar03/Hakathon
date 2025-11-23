<?php
session_start();

// Check if the user is logged in as an admin
// Your authentication code here

// Regenerate the session ID for security
session_regenerate_id(true);

// Include database connection
include 'db_connection.php';

// Get form data
$prn_number = isset($_POST['prn_number']) ? $_POST['prn_number'] : '';
$student_name = isset($_POST['student_name']) ? $_POST['student_name'] : '';
$batch = isset($_POST['batch']) ? $_POST['batch'] : '';

if ($prn_number === '' || $student_name === '' || $batch === '') {
    echo "Error: All fields are required.";
    exit();
}

// Update student details
$sql = "UPDATE students1 SET student_name = ?, batch = ? WHERE prn_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $student_name, $batch, $prn_number);

if ($stmt->execute()) {
    header("Location: manage_students.php?success=Student updated successfully");
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
