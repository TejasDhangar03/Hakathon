<?php
session_start();

// Include database connection
include 'db_connection.php';

// Get PRN number from URL parameter
$prn_number = $_GET['prn_number'];

// Check if PRN number is set
if (isset($prn_number)) {
    // Fetch student details
    $sql = "SELECT * FROM students1 WHERE prn_number = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $prn_number);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $student_data = $result->fetch_assoc();
    } else {
        echo "Error: Student not found.";
        exit();
    }

    // Fetch table names dynamically
    $sql = "SHOW TABLES LIKE 'marks_%'";
    $result = $conn->query($sql);
    $tables = $result->fetch_all(MYSQLI_NUM);

    // Fetch marks from each table
    $marks_data = [];
    foreach ($tables as $table) {
        $table_name = $table[0]; // Access the table name

        // Extract subject type from table name
        // Table format: marks_subjectID_subjectType
        $parts = explode('_', $table_name);
        $subject_id = $parts[1]; // Subject ID
        $subject_type = $parts[3]; // Subject Type

        // Fetch marks data from the current table
        $marks_query = "SELECT * FROM $table_name WHERE prn_number = ?";
        $stmt = $conn->prepare($marks_query);
        $stmt->bind_param("s", $prn_number);
        $stmt->execute();
        $marks_result = $stmt->get_result();

        // Console log table names (for debugging)
        echo "<script>console.log('Table: " . addslashes($table_name) . "');</script>";

        while ($row = $marks_result->fetch_assoc()) {
            // Add subject type to each row
            $row['subject_type'] = $subject_type;
            $marks_data[] = $row;
        }
    }

    $conn->close();
} else {
    echo "Error: PRN number not provided.";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Student Marksheet</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.6.0/jspdf.umd.min.js"></script>
</head>

<body>
    <div class="container mt-4">
        <h1>Marksheet for <?php echo htmlspecialchars($student_data['student_name']); ?></h1>
        <p><strong>PRN:</strong> <?php echo htmlspecialchars($student_data['prn_number']); ?></p>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Type</th>
                    <th>ESE Marks</th>
                    <th>MSE Marks</th>
                    <th>CCE Total Marks</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($marks_data) > 0): ?>
                    <?php foreach ($marks_data as $mark): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($mark['subject_id']); ?></td>
                            <td><?php echo htmlspecialchars($mark['subject_type']); ?></td>
                            <td><?php echo htmlspecialchars($mark['ese']); ?></td>
                            <td><?php echo htmlspecialchars($mark['mse']); ?></td>
                            <td><?php echo htmlspecialchars($mark['total_marks']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No marks data available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="mt-4 text-center">
             
            <button class="btn btn-primary" onclick="printPage()">Print</button>
        </div>
    </div>

    <script>
        function printPage() {
            window.print();
        }

       
    </script>
</body>

</html>