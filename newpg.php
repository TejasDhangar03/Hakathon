<?php
session_start();

$subject_id = $_POST['subject_id'] ?? null;
$theory_practical_id = $_POST['theory_practical_id'] ?? null;
$assessment_type = $_POST['assessment_type'] ?? null;

$_SESSION['subject_id'] = $subject_id;
$_SESSION['theory_practical_id'] = $theory_practical_id;
$_SESSION['assessment_type'] = $assessment_type;

// if (!$subject_id || !$theory_practical_id || !$assessment_type) {
//     echo "Invalid selection. Please go back and try again.";
//     exit();
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Assessment Options</title>
    <link rel="stylesheet" href="style.css">
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('input[type="checkbox"]');

            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const checkedCount = document.querySelectorAll('input[type="checkbox"]:checked').length;

                    if (checkedCount > 2) {
                        alert('You can only select up to 2 options.');
                        this.checked = false; // Uncheck the current checkbox
                    }
                });
            });
        });
    </script>
</head>
<body>
    <h1>Select Assessment Options</h1>
    <form action="student_list.php" method="post">
        <input type="hidden" name="subject_id" value="<?= htmlspecialchars($subject_id) ?>">
        <input type="hidden" name="theory_practical_id" value="<?= htmlspecialchars($theory_practical_id) ?>">
        <input type="hidden" name="assessment_type" value="<?= htmlspecialchars($assessment_type) ?>">
        
        <label>Select up to 2 options:</label><br>
        <input type="checkbox" name="options[]" value="ppt"> PowerPoint Presentation (20 marks)<br>
        <input type="checkbox" name="options[]" value="group_discussion"> Group Discussion (20 marks)<br>
        <input type="checkbox" name="options[]" value="seminar"> Seminar Presentation (20 marks)<br>
        <input type="checkbox" name="options[]" value="quiz"> Quiz (20 marks)<br>
        <input type="checkbox" name="options[]" value="case_study"> Case Study (20 marks)<br>
        <input type="checkbox" name="options[]" value="design_thinking"> Design Thinking (20 marks)<br>
        <input type="checkbox" name="options[]" value="innovation"> Innovation (20 marks)<br><br>
        <button type="submit">Lock Selection</button>
    </form>
</body>
</html>
