<?php
session_start();

// Check if the user is logged in as an admin
// Your authentication code here

// Regenerate the session ID for security
session_regenerate_id(true);

// Include database connection
include 'db_connection.php';

// Fetch students from the database
$students = [];
$sql = "SELECT prn_number, student_name, batch FROM students1 ORDER BY student_name";
$result = $conn->query($sql);

if ($result === false) {
    echo "Error: " . $conn->error;
} elseif ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .table-container {
            margin-top: 30px;
        }

        .btn-edit,
        .btn-delete {
            margin-right: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1 class="mt-4">Manage Students</h1>

        <div class="table-container">
            <a href="add_student.php" class="btn btn-success mb-3"><i class="bi bi-plus-circle"></i> Add Student</a>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">PRN</th>
                        <th scope="col">Name</th>
                        <th scope="col">Batch</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) > 0): ?>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($student['prn_number']); ?></td>
                                <td><?php echo htmlspecialchars($student['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($student['batch']); ?></td>
                                <td>
                                    <a href="edit_student.php?id=<?php echo $student['prn_number']; ?>" class="btn btn-primary btn-sm btn-edit"><i class="bi bi-pencil-fill"></i> Edit</a>
                                    <a href="delete_student.php?id=<?php echo $student['prn_number']; ?>" class="btn btn-danger btn-sm btn-delete" onclick="return confirm('Are you sure you want to delete this student?');"><i class="bi bi-trash-fill"></i> Delete</a>
                                    <a href="reporting.php?prn_number=<?php echo $student['prn_number']; ?>" class="btn btn-info btn-sm"><i class="bi bi-file-earmark-text"></i> View Marks</a>


                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">No students found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <a href="admin.php" class="btn btn-secondary mt-4"><i class="bi bi-arrow-left-circle"></i> Back to Dashboard</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>