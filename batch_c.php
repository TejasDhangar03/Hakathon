<?php
// Assume $result contains the query result from fetching students in batch B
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
            <h1 class="display-4">Students in Batch C</h1>
            <form action="assessment_selection_practical.php" method="post">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Select</th>
                        </tr>
                    </thead>
                    <tbody>';

    while ($row = $result->fetch_assoc()) {
        echo '<tr>
                <td>' . htmlspecialchars($row['prn_number']) . '</td>
                <td>' . htmlspecialchars($row['student_name']) . '</td>
                <td><input type="checkbox" name="prn_numbers[]" value="' . htmlspecialchars($row['prn_number']) . '"></td>
              </tr>';
    }

    echo '        </tbody>
                </table>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </body>
    </html>';
} else {
    echo 'No students found for this batch.';
}
