<?php
session_start();
include 'db_connection.php'; // Include your database connection script

if (!isset($_SESSION['subject_id']) || !isset($_SESSION['subject_type']) || !isset($_SESSION['selected_options'])) {
    die("No subject selected.");
}

$prn_number = $_POST['prn_number'];
$options = $_SESSION['selected_options'];
// $theory_practical_id = $_SESSION['theory_practical_id'];
$subject_type = $_SESSION['subject_type'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Marks</title>
    <link rel="shortcut icon" href="https://icons.veryicon.com/png/o/education-technology/school-general-icon/student-information.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-2 ">
        <h1 class="display-4 ms-5 ps-5 text-center"><b>Enter Marks for PRN: <?= htmlspecialchars($prn_number) ?></b></h1>
        <form action="save_marks.php" method="post" class="mx-auto fs-5" style="max-width: 700px;">
            <input type="hidden" name="prn_number" value="<?= htmlspecialchars($prn_number) ?>">
            <input type="hidden" name="subject_id" value="<?= htmlspecialchars($_SESSION['subject_id']) ?>">
            <!-- <input type="hidden" name="theory_practical_id" value="<?= htmlspecialchars($_SESSION['theory_practical_id']) ?>"> -->
            <input type="hidden" name="subject_type" value="<?= htmlspecialchars($_SESSION['subject_type']) ?>">

            <?php if (in_array('ppt', $options)): ?>
                <h2>PowerPoint Presentation</h2>
                <div class="row">
                    <div class="col-5">
                        <label for="ppt_content" class="mt-1">Content (4 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="ppt_content" class="mt-1" id="ppt_content" max="4" required><br>
                    </div>
                    <div class="col-5">
                        <label for="ppt_organization" class="mt-1">Organization (4 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="ppt_organization" class="mt-1" id="ppt_organization" max="4" required><br>
                    </div>
                    <div class="col-5">
                        <label for="ppt_design" class="mt-1">Design (4 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="ppt_design" class="mt-1" id="ppt_design" max="4" required><br>
                    </div>
                    <div class="col-5">
                        <label for="ppt_delivery" class="mt-1">Delivery (4 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="ppt_delivery" class="mt-1" id="ppt_delivery" max="4" required><br>
                    </div>
                    <div class="col-5">
                        <label for="ppt_engagement" class="mt-1">Audience Engagement (2 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="ppt_engagement" class="mt-1" id="ppt_engagement" max="2" required><br>
                    </div>
                    <div class="col-5">
                        <label for="ppt_qa" class="mt-1">Q&A Handling (2 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="ppt_qa" class="mt-1" id="ppt_qa" max="2" required><br>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (in_array('group_discussion', $options)): ?>
                <h2>Group Discussion</h2>
                <div class="row">
                    <div class="col-5">
                        <label for="group_disc_content_knowledge" class="mt-1">Content Knowledge (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="group_disc_content_knowledge" class="mt-1" id="group_disc_content_knowledge" max="5" required><br>
                    </div>
                    <div class="col-5">
                        <label for="group_disc_communication_skills" class="mt-1">Communication Skills (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="group_disc_communication_skills" class="mt-1" id="group_disc_communication_skills" max="5" required><br>
                    </div>
                    <div class="col-5">
                        <label for="group_disc_participation" class="mt-1">Participation and Contribution (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="group_disc_participation" class="mt-1" id="group_disc_participation" max="5" required><br>
                    </div>
                    <div class="col-5">
                        <label for="group_disc_teamwork" class="mt-1">Collaboration and Teamwork (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="group_disc_teamwork" class="mt-1" id="group_disc_teamwork" max="5" required><br>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (in_array('seminar', $options)): ?>
                <h2>Seminar Presentation</h2>
                <div class="row">
                    <div class="col-5">
                        <label for="seminar_content" class="mt-1">Content (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="seminar_content" class="mt-1" id="seminar_content" max="5" required><br>
                    </div>
                    <div class="col-5">
                        <label for="seminar_organization" class="mt-1">Organization (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="seminar_organization" class="mt-1" id="seminar_organization" max="5" required><br>
                    </div>
                    <div class="col-5">
                        <label for="seminar_presentation_skills" class="mt-1">Presentation Skills (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="seminar_presentation_skills" class="mt-1" id="seminar_presentation_skills" max="5" required><br>
                    </div>
                    <div class="col-5">
                        <label for="seminar_visual_aids" class="mt-1">Visual Aids (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="seminar_visual_aids" class="mt-1" id="seminar_visual_aids" max="5" required><br>
                    </div>
                    <div class="col-5">
                        <label for="seminar_response_to_questions" class="mt-1">Response to questions (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="seminar_response_to_questions" class="mt-1" id="seminar_response_to_questions" max="5" required><br>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (in_array('quiz', $options)): ?>
                <h2>Quiz</h2>
                <div class="row">
                    <div class="col-5">
                        <label for="quiz_mcqs" class="mt-1">MCQs (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="quiz_mcqs" class="mt-1" id="quiz_mcqs" max="5" required><br>
                    </div>
                    <div class="col-5">
                        <label for="quiz_short_answers" class="mt-1">Short Answers (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="quiz_short_answers" class="mt-1" id="quiz_short_answers" max="5" required><br>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (in_array('case_study', $options)): ?>
                <h2>Case Study</h2>
                <div class="row">
                    <div class="col-5">
                        <label for="case_study_understanding" class="mt-1">Understanding (4 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="case_study_understanding" class="mt-1" id="case_study_understanding" max="4" required><br>
                    </div>
                    <div class="col-5">
                        <label for="case_study_analysis" class="mt-1">Analysis and Application (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="case_study_analysis" class="mt-1" id="case_study_analysis" max="5" required><br>
                    </div>
                    <div class="col-5">
                        <label for="case_study_conclusions" class="mt-1">Conclusions and Recommendations (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="case_study_conclusions" class="mt-1" id="case_study_conclusions" max="5" required><br>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (in_array('design_thinking', $options)): ?>
                <h2>Design Thinking</h2>
                <div class="row">
                    <div class="col-5">
                        <label for="design_thinking_ideation" class="mt-1">Ideation (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="design_thinking_ideation" class="mt-1" id="design_thinking_ideation" max="5" required><br>
                    </div>
                    <div class="col-5">
                        <label for="design_thinking_prototyping" class="mt-1">Prototyping (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="design_thinking_prototyping" class="mt-1" id="design_thinking_prototyping" max="5" required><br>
                    </div>
                    <div class="col-5">
                        <label for="design_thinking_testing" class="mt-1">Testing and Feedback (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="design_thinking_testing" class="mt-1" id="design_thinking_testing" max="5" required><br>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (in_array('innovation', $options)): ?>
                <h2>Innovation</h2>
                <div class="row">
                    <div class="col-5">
                        <label for="innovation_creativity" class="mt-1">Creativity (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="innovation_creativity" class="mt-1" id="innovation_creativity" max="5" required><br>
                    </div>
                    <div class="col-5">
                        <label for="innovation_feasibility" class="mt-1">Feasibility (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="innovation_feasibility" class="mt-1" id="innovation_feasibility" max="5" required><br>
                    </div>
                    <div class="col-5">
                        <label for="innovation_impact" class="mt-1">Impact (5 marks):</label>
                    </div>
                    <div class="col-6">
                        <input type="number" name="innovation_impact" class="mt-1" id="innovation_impact" max="5" required><br>
                    </div>
                </div>
            <?php endif; ?>

            <div class="row mt-1">
                <div class="col-5 ">
                    <label for="attendance">Attendance (5 marks):</label>
                </div>
                <div class="col-6">
                    <input class="mt-1" type="number" name="attendance" max="5" required><br>
                </div>
            </div>
            <div class="row mt-1">
                <div class="col-5 ">
                    <label for="attendance">MSE (20 marks):</label>
                </div>
                <div class="col-6">
                    <input class="mt-1" type="number" name="mse" max="20" required><br>
                </div>
            </div>
            <div class="row mt-1">
                <div class="col-5 ">
                    <label for="attendance">ESE (100 marks):</label>
                </div>
                <div class="col-6">
                    <input class="mt-1" type="number" name="ese" max="100" required><br>
                </div>
            </div>
            <button class="btn btn-primary mt-2 mb-2" type="submit">Submit Marks</button>
        </form>
    </div>
</body>

</html>