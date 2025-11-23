<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="https://icons.veryicon.com/png/o/education-technology/school-general-icon/student-information.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Student List</title>
</head>

<body>
    <div class="d-flex vh-100">
        <div class="container my-auto text-center">
            <h1 class="display-3">Student List</h1>

            <!-- Placeholder for displaying the student list with total marks -->
            <div id="studentList" class="mt-4">
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subject'])) {
                    $subjectDetails = explode("_", $_POST['subject']);
                    $subject_id = $subjectDetails[0];
                    $subject_type = $subjectDetails[1];

                    // Database connection
                    $conn = new mysqli('localhost', 'root', '', 'student_management');
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    // Table name based on subject and type
                    $table_name = "marks_" . $subject_id . "_" . $subject_type;

                    // Query to fetch student list and their total marks
                    $query = "SELECT s.prn_number, s.student_name, COALESCE(SUM(m.marks), 0) AS total_marks 
                              FROM students1 
                              LEFT JOIN $table_name m ON s.prn_number = m.prn_number
                              GROUP BY s.prn_number, s.student_name";
                    $result = $conn->query($query);

                    if ($result->num_rows > 0) {
                        echo "<table class='table table-bordered mt-3'>";
                        echo "<thead><tr><th>PRN Number</th><th>Student Name</th><th>Total Marks</th></tr></thead>";
                        echo "<tbody>";
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr><td>" . $row['prn_number'] . "</td><td>" . $row['student_name'] . "</td><td>" . $row['total_marks'] . "</td></tr>";
                        }
                        echo "</tbody></table>";
                    } else {
                        echo "<p>No students found or no marks available.</p>";
                    }

                    $conn->close();
                }
                ?>
            </div>
        </div>
    </div>
</body>

</html>