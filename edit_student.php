<?php
session_start();

// Check if the user is logged in as an admin
// Your authentication code here

// Regenerate the session ID for security
session_regenerate_id(true);

// Include database connection
include 'db_connection.php';

// Get student PRN number from URL parameter
$prn_number = isset($_GET['id']) ? $_GET['id'] : '';

if ($prn_number === '') {
    echo "Error: Student PRN number not provided.";
    exit();
}

// Fetch student details
$sql = "SELECT * FROM students1 WHERE prn_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $prn_number);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Error: Student not found.";
    exit();
}

$student = $result->fetch_assoc();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="container mt-4">
        <h1>Edit Student</h1>

        <form action="update_student.php" method="post">
            <input type="hidden" name="prn_number" value="<?php echo htmlspecialchars($student['prn_number']); ?>">

            <div class="mb-3">
                <label for="student_name" class="form-label">Name</label>
                <input type="text" class="form-control" id="student_name" name="student_name" value="<?php echo htmlspecialchars($student['student_name']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="batch" class="form-label">Batch</label>
                <input type="text" class="form-control" id="batch" name="batch" value="<?php echo htmlspecialchars($student['batch']); ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="students.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>