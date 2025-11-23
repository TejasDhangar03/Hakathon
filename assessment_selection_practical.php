<?php
session_start();

if (!isset($_SESSION['subject_id']) || !isset($_SESSION['subject_type'])) {
    die("No subject selected.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $options = isset($_POST['options']) ? $_POST['options'] : [];
    if (count($options) > 2) {
        die("Please select only up to 2 options.");
    }

    $_SESSION['selected_options'] = $options;

    // Redirect to students.php
    header("Location: students.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Assessment Options</title>
    <link rel="shortcut icon" href="https://icons.veryicon.com/png/o/education-technology/school-general-icon/student-information.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script>
        function validateSelection() {
            const checkboxes = document.querySelectorAll('input[type="checkbox"]');
            const checked = Array.from(checkboxes).filter(checkbox => checkbox.checked).length;
            if (checked > 2) {
                alert("You can only select up to 2 options.");
                return false;
            }
            return true;
        }
    </script>
</head>

<body>
    <div class="container p-5 mt-5">
        <h1 class="text-center">Select Assessment Options</h1>
        <form action="assessment_selection.php" method="post" onsubmit="return validateSelection();" class="mx-auto fs-5" style="max-width: 350px;">
            <input type="hidden" name="subject_id" value="<?= htmlspecialchars($_SESSION['subject_id']) ?>">
            <input type="hidden" name="subject_type" value="<?= htmlspecialchars($_SESSION['subject_type']) ?>">
            <label>Select up to 2 options:</label><br>
            <input type="checkbox" name="options[]" value="ppt"> PowerPoint Presentation (20 marks)<br>
            <input type="checkbox" name="options[]" value="group_discussion"> Group Discussion (20 marks)<br>
            <input type="checkbox" name="options[]" value="seminar"> Seminar Presentation (20 marks)<br>
            <input type="checkbox" name="options[]" value="quiz"> Quiz (20 marks)<br>
            <input type="checkbox" name="options[]" value="case_study"> Case Study (20 marks)<br>
            <input type="checkbox" name="options[]" value="design_thinking"> Design Thinking (20 marks)<br>
            <input type="checkbox" name="options[]" value="innovation"> Innovation (20 marks)<br><br>
            <button type="submit" class="btn btn-primary">Lock Selection</button>
        </form>
    </div>
</body>

</html>