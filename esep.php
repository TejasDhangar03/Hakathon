<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
include 'db_connection.php';

// Collect selected batches
$batches = [];
if (isset($_POST['batch']) && is_array($_POST['batch'])) {
    $batches = $_POST['batch'];
}

// Function to redirect to batch PHP files based on selected batches
function redirectToBatchFiles($batches)
{
    foreach ($batches as $batch) {
        // Sanitize batch input to prevent directory traversal attacks
        $batch = preg_replace('/[^a-zA-Z0-9_]/', '', $batch);
        $file = "batch_" . strtolower($batch) . ".php";

        if (file_exists($file)) {
            include $file;
        } else {
            echo "File not found for batch: " . htmlspecialchars($batch);
        }
    }
}

// Display the list of students for each selected batch
redirectToBatchFiles($batches);

// Close the database connection if needed
$conn->close();
