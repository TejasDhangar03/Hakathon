<?php
session_start();
include 'db_connection.php'; // Include your database connection script


$subject_id = isset($_POST['subject_id']) ? $_POST['subject_id'] : null;
$theory_practical_id = isset($_POST['theory_practical_id']) ? $_POST['theory_practical_id'] : null;
$options = isset($_SESSION['selected_options']) ? $_SESSION['selected_options'] : [];


// Validate subject_id and theory_practical_id
if (!$subject_id || !$theory_practical_id) {
    die("Subject ID or Theory/Practical ID not set.");
}

// Validate options
if (count($options) !== 2) {
    die("Please select exactly 2 options.");
}


// Fetch students
$query = "SELECT id, prn_number, student_name FROM students";
$result = $conn->query($query);

if (!$result) {
    die("Error fetching student data: " . $conn->error);
}

// Create table for selected assessments
$table_name = "marks_subject_" . $subject_id . "_" . $theory_practical_id;
$columns = [];

if (in_array('ppt', $options)) {
    $columns[] = "ppt_content INT";
    $columns[] = "ppt_organization INT";
    $columns[] = "ppt_design INT";
    $columns[] = "ppt_delivery INT";
    $columns[] = "ppt_engagement INT";
    $columns[] = "ppt_qa INT";
}

if (in_array('group_discussion', $options)) {
    $columns[] = "group_disc_content_knowledge INT";
    $columns[] = "group_disc_communication_skills INT";
    $columns[] = "group_disc_participation INT";
    $columns[] = "group_disc_teamwork INT";
}

if (in_array('seminar', $options)) {
    $columns[] = "seminar_content INT";
    $columns[] = "seminar_organization INT";
    $columns[] = "seminar_presentation_skills INT";
    $columns[] = "seminar_visual_aids INT";
    $columns[] = "seminar_response_to_questions INT";
}

if (in_array('quiz', $options)) {
    $columns[] = "quiz_mcqs INT";
    $columns[] = "quiz_short_answers INT";
}

if (in_array('case_study', $options)) {
    $columns[] = "case_study_understanding INT";
    $columns[] = "case_study_analysis INT";
    $columns[] = "case_study_solution INT";
    $columns[] = "case_study_organization INT";
    $columns[] = "case_study_clarity INT";
    $columns[] = "case_study_references INT";
}

if (in_array('design_thinking', $options)) {
    $columns[] = "design_thinking_empathy INT";
    $columns[] = "design_thinking_ideation INT";
    $columns[] = "design_thinking_prototyping INT";
    $columns[] = "design_thinking_testing INT";
    $columns[] = "design_thinking_reflection INT";
}

if (in_array('innovation', $options)) {
    $columns[] = "innovation_originality INT";
    $columns[] = "innovation_relevance INT";
    $columns[] = "innovation_feasibility INT";
    $columns[] = "innovation_implementation INT";
    $columns[] = "innovation_creativity INT";
}

// Ensure columns are not empty
if (empty($columns)) {
    die("No valid options selected.");
}

// Create table query
$create_table_query = "CREATE TABLE IF NOT EXISTS $table_name (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prn_number VARCHAR(20),
    " . implode(', ', $columns) . ",
    total_marks INT
)";

if ($conn->query($create_table_query) === FALSE) {
    die("Error creating table: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <link rel="shortcut icon" href="https://icons.veryicon.com/png/o/education-technology/school-general-icon/student-information.png" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Select Students to Enter Marks</h1>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div>
                <span><?= htmlspecialchars($row['student_name']) ?> (PRN: <?= htmlspecialchars($row['prn_number']) ?>)</span>
                <form action="enter_marks.php" method="post" style="display:inline;">
                    <input type="hidden" name="prn_number" value="<?= htmlspecialchars($row['prn_number']) ?>">
                    <button type="submit">Insert Marks</button>
                </form>
            </div>
        <?php endwhile; ?>
    </div>
</body>

</html>