<?php
session_start();

if (!isset($_SESSION['subject_id'])) {
    die("No subject selected.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Correct POST variable name: 'theory_practical'
    $theory_practical_id = htmlspecialchars($_POST['type']);
    $_SESSION['theory_practical_id'] = $theory_practical_id;

    // Redirect to assessment_selection.php
    header("Location: assessment_selection.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Theory or Practical</title>
    <link rel="shortcut icon" href="https://icons.veryicon.com/png/o/education-technology/school-general-icon/student-information.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php if (isset($_SESSION['subject_id'])): ?>
        <!-- <h2>Randomly Generated Subject ID: <?php echo $_SESSION['subject_id']; ?></h2> -->
    <?php endif; ?>
    <div class="container align-items-center">
        <h1>Select Theory or Practical</h1>
        <form action="theory_practical_selection.php" method="post">
            <!-- Use 'type' as the name attribute to match PHP handling -->
            <button class="btn btn-primary" type="submit" name="type" value="theory">Theory</button>
            <button class="btn btn-primary" type="submit" name="type" value="practical">Practical</button>
        </form>
    </div>
</body>

</html>