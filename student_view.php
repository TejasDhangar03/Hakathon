<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: login.html');
    exit;
}

function fetchStudents($subject_id, $subject_type)
{
    // Your database connection details
    $conn = new mysqli('localhost', 'root', '', 'student_management');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Construct the dynamic table name
    $table_name = "marks_" . $subject_id . "_" . $subject_type;

    // Prepare the SQL query using the dynamic table name
    $sql = "SELECT prn_number FROM `$table_name`";

    // Execute the query
    $result = $conn->query($sql);

    // Fetch students
    $students = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
        $result->free();
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();

    return $students;
}




if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject_id = strtolower($_POST['subject_id']) ?? '';
    $subject_type = strtolower($_POST['subject_type']) ?? '';

    // Fetch students based on subject_id and subject_type
    $students = fetchStudents($subject_id, $subject_type);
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
    <title>Student List</title>
    <link rel="shortcut icon" href="https://icons.veryicon.com/png/o/education-technology/school-general-icon/student-information.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <h1 class="mt-4">Student List</h1>
        <div class="mt-4">
            <table class="table">
                <thead>
                    <tr>
                        <th>PRN Number</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($students)): ?>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($student['prn_number']); ?></td>
                                <td>
                                    <form method="POST" action="view_marks.php">
                                        <input type="hidden" name="subject_id" value="<?php echo htmlspecialchars($subject_id); ?>">
                                        <input type="hidden" name="subject_type" value="<?php echo htmlspecialchars($subject_type); ?>">
                                        <input type="hidden" name="prn_number" value="<?php echo htmlspecialchars($student['prn_number']); ?>">
                                        <button type="submit" class="btn btn-primary">View Marks</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2">No students found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>

</html>