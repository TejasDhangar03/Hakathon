<?php
// Include database connection
include 'db_connection.php';

// Define the batch (adjust this for each batch file)
$batch = 'B';

// Query to fetch students for the specific batch
$query = "SELECT prn_number, student_name FROM students1 WHERE batch = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('s', $batch);
$stmt->execute();
$result = $stmt->get_result();

// Check if there are results
if ($result->num_rows > 0) {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <title>Batches</title>
    </head>
    <body>
        <div class="container mt-5">
            <h1 class="display-4">Students in Batch B</h1>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>';

    // Output data for each student
    while ($row = $result->fetch_assoc()) {
        $prn_number = htmlspecialchars($row['prn_number']);
        $student_name = htmlspecialchars($row['student_name']);

        echo '<tr>
                <td>' . $prn_number . '</td>
                <td>' . $student_name . '</td>
                <td>
                    <form action="assessment_selection_practical.php" method="post" style="display:inline;">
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

// Close the statement and connection
$stmt->close();
$conn->close();
