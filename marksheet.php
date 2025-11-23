<?php
session_start();
include 'db_connection.php';

// Check if PRN number is set
if (!isset($_GET['prn_number'])) {
    die("PRN number not set.");
}

$prn_number = $_GET['prn_number'];

// Retrieve all marks data for the student
$query = "SELECT * FROM marks WHERE prn_number = '$prn_number'";
$result = $conn->query($query);

if (!$result) {
    die("Error retrieving marks data: " . $conn->error);
}

// Display the marksheet
echo '<table class="table table-striped">';
echo '<thead>';
echo '<tr>';
echo '<th>Subject</th>';
echo '<th>Theory/Practical</th>';
echo '<th>Total Marks</th>';
echo '<th>ES Marks</th>';
echo '<th>MSE Marks</th>';
echo '</tr>';
echo '</thead>';
echo '<tbody>';

while ($row = $result->fetch_assoc()) {
    $subject_id = $row['subject_id'];
    $subject_type = $row['subject_type'];
    $total_marks = $row['total_marks'];
    $ese = $row['ese'];
    $mse = $row['mse'];

    echo '<tr>';
    echo '<td>' . get_subject_name($subject_id) . '</td>';
    echo '<td>' . $subject_type . '</td>';
    echo '<td>' . $total_marks . '</td>';
    echo '<td>' . $ese . '</td>';
    echo '<td>' . $mse . '</td>';
    echo '</tr>';
}

echo '</tbody>';
echo '</table>';

// Close the database connection
$conn->close();

// Function to retrieve subject name from subject ID
function get_subject_name($subject_id) {
    // Implement your logic to retrieve subject name from subject ID
    // For example:
    $subject_names = array(
        1 => 'Mathematics',
        2 => 'Physics',
        3 => 'Chemistry',
        // ...
    );
    return $subject_names[$subject_id];
}