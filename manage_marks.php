<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="https://icons.veryicon.com/png/o/education-technology/school-general-icon/student-information.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>View Marks</title>
</head>

<body>
    <div class="d-flex vh-100">
        <div class="container my-auto text-center">
            <h1 class="display-3">Select subjects:</h1>

            <!-- Form to select the subject -->
            <form method="POST" id="subjectForm">
                <button type="submit" name="subject" value="Physics_theory" class="btn btn-primary m-2">Physics (Theory)</button>
                <button type="submit" name="subject" value="Physics_practical" class="btn btn-primary m-2">Physics (Practical)</button>
                <button type="submit" name="subject" value="Maths_theory" class="btn btn-primary m-2">Maths (Theory)</button>
                <button type="submit" name="subject" value="Chemistry_theory" class="btn btn-primary m-2">Chemistry (Theory)</button>
            </form>

            <!-- Placeholder for displaying marks -->
            <div id="marksDisplay" class="mt-4">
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

                    // Query to fetch marks for the selected subject
                    $query = "SELECT prn_number, student_name, marks FROM $table_name";
                    $result = $conn->query($query);

                    if ($result->num_rows > 0) {
                        echo "<h2>Marks for " . ucfirst($subject_id) . " (" . ucfirst($subject_type) . ")</h2>";
                        echo "<table class='table table-bordered mt-3'>";
                        echo "<thead><tr><th>PRN Number</th><th>Student Name</th><th>Marks</th></tr></thead>";
                        echo "<tbody>";
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr><td>" . $row['prn_number'] . "</td><td>" . $row['student_name'] . "</td><td>" . $row['marks'] . "</td></tr>";
                        }
                        echo "</tbody></table>";
                    } else {
                        echo "<p>No marks found for " . ucfirst($subject_id) . " (" . ucfirst($subject_type) . ").</p>";
                    }

                    $conn->close();
                }
                ?>
            </div>
        </div>
    </div>
</body>

</html>