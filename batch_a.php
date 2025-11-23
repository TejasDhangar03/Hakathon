<?php
include 'db_connection.php';
$batch = 'A';

$query = "SELECT prn_number, student_name FROM students1 WHERE batch = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('s', $batch);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Batches</title>
    </head>
    <body>
        <div class="container mt-5">
            <h1 class="display-4">Students in Batch A</h1>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>PRN Number</th>
                        <th>Student Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>';

    while ($row = $result->fetch_assoc()) {
        $prn_number = htmlspecialchars($row['prn_number']);
        $student_name = htmlspecialchars($row['student_name']);
        echo '<tr>
                <td>' . $prn_number . '</td>
                <td>' . $student_name . '</td>
                <td>
                    <form action="assessment_selection_practical.php" method="post">
                    <input type="hidden" name="prn_number" value="' . $prn_number . '">
                    <button type="submit" class="btn btn-primary">Add Marks</button>
                    </form>
                </td>
              </tr>';
    }

    echo '    </tbody>
            </table>
        </div>
    </body>
    </html>';
} else {
    echo 'No students found for this batch.';
}

$stmt->close();
$conn->close();
