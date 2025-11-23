<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['subject_id']) && isset($_POST['subject_type'])) {
        // Store the subject_id and type in the session
        $_SESSION['subject_id'] = $_POST['subject_id'];
        $_SESSION['subject_type'] = $_POST['subject_type'];
    } else {
        // Handle missing subject_id or type
        $_SESSION['subject_id'] = 'Unknown';
        $_SESSION['subject_type'] = 'Unknown';
    }

    // Redirect based on subject type
    if ($_SESSION['subject_type'] === 'theory') {
        header("Location: assessment_selection.php");
    } else if ($_SESSION['subject_type'] === 'practical') {
        header("Location: assessment_selection.php");
    } else {
        header("Location: error_page.php"); // or some default page
    }
    exit();
}
?>
