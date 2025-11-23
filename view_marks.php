<?php
session_start();
// if (!isset($_SESSION['admin_email'])) {
//     header('Location: login.html');
//     exit;
// }

function fetchMarks($student_id, $subject_id, $subject_type)
{
    // Your database connection details
    $conn = new mysqli('localhost', 'root', '', 'student_management');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Construct the dynamic table name
    $table_name = "marks_" . $subject_id . "_" . $subject_type;

    // Prepare the SQL query using the dynamic table name
    $stmt = $conn->prepare("SELECT total_marks, ese, mse, scaled_down_marks FROM `$table_name` WHERE prn_number = ?");
    $stmt->bind_param('s', $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $marks = [];
    while ($row = $result->fetch_assoc()) {
        $marks[] = $row;
    }

    $stmt->close();
    $conn->close();

    return $marks;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['prn_number'] ?? '';
    $subject_id = $_POST['subject_id'] ?? '';
    $subject_type = $_POST['subject_type'] ?? '';
    // Fetch marks based on student_id, subject_id, and subject_type
    $marks = fetchMarks($student_id, $subject_id, $subject_type);
} else {
    header('Location: profile.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Marks</title>
    <link rel="shortcut icon" href="https://icons.veryicon.com/png/o/education-technology/school-general-icon/student-information.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <h1 class="mt-4">Marks for <?php echo $student_id ?></h1>
        <h1 class="mt-4">Subject: <?php echo $subject_id ?></h1>
        <div class="mt-4">
            <table class="table">
                <thead>
                    <tr>
                        <th>Total Marks</th>
                        <th>ESE</th>
                        <th>MSE</th>
                        <th>Scaled Down Marks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($marks)): ?>
                        <?php foreach ($marks as $mark): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($mark['total_marks']); ?></td>
                                <td><?php echo htmlspecialchars($mark['ese']); ?></td>
                                <td><?php echo htmlspecialchars($mark['mse']); ?></td>
                                <td><?php echo htmlspecialchars($mark['scaled_down_marks']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">No marks found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <form method="POST" action="student_view.php">
                <input type="hidden" name="subject_id" value="<?php echo htmlspecialchars($subject_id); ?>">
                <input type="hidden" name="subject_type" value="<?php echo htmlspecialchars($subject_type); ?>">
                <button type="submit" class="btn btn-primary">View more marks</button>
                <a class="btn btn-primary" href="profile.php">Go to Profile</a>
            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>

</html>