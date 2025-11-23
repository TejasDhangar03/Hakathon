<?php
session_start();
include 'db_connection.php';

// Check if session variables are set
if (!isset($_SESSION['subject_id']) || !isset($_SESSION['subject_type'])) {
    die("Subject ID or Theory/Practical ID not set in session.");
}

$prn_number = $_POST['prn_number'];
$ese = $_POST['ese'];
$mse = $_POST['mse'];
$subject_id = $_SESSION['subject_id'];
$subject_type = $_SESSION['subject_type'];
$options = isset($_SESSION['selected_options']) ? $_SESSION['selected_options'] : [];

// Generate a more specific table name
$table_name = "marks_" . $subject_id . "_" . $subject_type;
echo "<script>console.log('Table name: " . addslashes($table_name) . "');</script>";

// Collect and validate marks
$columns = [];
$values = [];
$total_marks = 0;

if (in_array('ppt', $options)) {
    $ppt_total = intval($_POST['ppt_content']) + intval($_POST['ppt_organization']) + intval($_POST['ppt_design']) + intval($_POST['ppt_delivery']) + intval($_POST['ppt_engagement']) + intval($_POST['ppt_qa']);
    $total_marks += $ppt_total;
    $columns[] = "ppt_total";
    $values[] = $ppt_total;
}

if (in_array('group_discussion', $options)) {
    $group_discussion_total = intval($_POST['group_disc_content_knowledge']) + intval($_POST['group_disc_communication_skills']) + intval($_POST['group_disc_participation']) + intval($_POST['group_disc_teamwork']);
    $total_marks += $group_discussion_total;
    $columns[] = "group_discussion_total";
    $values[] = $group_discussion_total;
}

if (in_array('seminar', $options)) {
    $seminar_total = intval($_POST['seminar_content']) + intval($_POST['seminar_organization']) + intval($_POST['seminar_presentation_skills']) + intval($_POST['seminar_visual_aids']) + intval($_POST['seminar_response_to_questions']);
    $total_marks += $seminar_total;
    $columns[] = "seminar_total";
    $values[] = $seminar_total;
}

if (in_array('quiz', $options)) {
    $quiz_total = intval($_POST['quiz_mcqs']) + intval($_POST['quiz_short_answers']);
    $total_marks += $quiz_total;
    $columns[] = "quiz_total";
    $values[] = $quiz_total;
}

if (in_array('case_study', $options)) {
    $case_study_total = intval($_POST['case_study_understanding']) + intval($_POST['case_study_analysis']) + intval($_POST['case_study_solution']) + intval($_POST['case_study_organization']) + intval($_POST['case_study_clarity']) + intval($_POST['case_study_references']);
    $total_marks += $case_study_total;
    $columns[] = "case_study_total";
    $values[] = $case_study_total;
}

if (in_array('design_thinking', $options)) {
    $design_thinking_total = intval($_POST['design_thinking_empathy']) + intval($_POST['design_thinking_ideation']) + intval($_POST['design_thinking_prototyping']) + intval($_POST['design_thinking_testing']) + intval($_POST['design_thinking_reflection']);
    $total_marks += $design_thinking_total;
    $columns[] = "design_thinking_total";
    $values[] = $design_thinking_total;
}

if (in_array('innovation', $options)) {
    $innovation_total = intval($_POST['innovation_originality']) + intval($_POST['innovation_relevance']) + intval($_POST['innovation_feasibility']) + intval($_POST['innovation_implementation']) + intval($_POST['innovation_creativity']);
    $total_marks += $innovation_total;
    $columns[] = "innovation_total";
    $values[] = $innovation_total;
}

$max_total_marks = 20;
$scaled_down_marks = ($total_marks / 40) * 20;
$scaled_down_marks = min($scaled_down_marks, $max_total_marks);

// Add total marks to columns and values
$columns[] = "total_marks";
$values[] = $scaled_down_marks;

$table_exists = $conn->query("SHOW TABLES LIKE '$table_name'")->num_rows > 0;

if (!$table_exists) {
    $create_table_query = "CREATE TABLE $table_name ( 
            ID INT AUTO_INCREMENT PRIMARY KEY, 
            prn_number VARCHAR(20), 
            subject_id VARCHAR(20), 
            " . implode(', ', array_map(function ($column) {
        return "$column INT";
    }, $columns)) . ", 
            ese INT, 
            mse INT, 
            scaled_down_marks INT 
        )";
    echo "<script>console.log('Create Table Query: " . addslashes($create_table_query) . "');</script>";

    if ($conn->query($create_table_query) === FALSE) {
        die("Error creating table: " . $conn->error);
    }
}

$columns[] = "ese";
$values[] = ($ese / 100) * 60;

$columns[] = "mse";
$values[] = $mse;

$placeholders = implode(',', array_fill(0, count($columns), '?'));
$insert_query = "INSERT INTO $table_name (prn_number, subject_id, " . implode(',', $columns) . ", scaled_down_marks) VALUES (?, ?, " . $placeholders . ", ?)";

// Prepare the statement
$stmt = $conn->prepare($insert_query);

// Bind parameters and execute
$params = array_merge([$prn_number, $subject_id], $values, [$scaled_down_marks]);

$types = 's' . 's' . str_repeat('i', count($values)) . 'i';

$stmt->bind_param($types, ...$params);

if ($stmt->execute() === FALSE) {
    die("Error executing statement: " . $stmt->error);
} else {
    echo '<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <link rel="shortcut icon" href="https://icons.veryicon.com/png/o/education-technology/school-general-icon/student-information.png" type="image/x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Save Marks</title> 
</head> 
<body> 
    <div class="container text-center"> 
        <h1 class="display-1 mt-2">Marks entered successfully.</h1> 
        <a class="btn btn-primary" href="students.php">Add more Marks?</a> 
        <a class="btn btn-primary" href="profile.php">Go to Profile</a> 
    </div> 
</body> 
</html>';
}
