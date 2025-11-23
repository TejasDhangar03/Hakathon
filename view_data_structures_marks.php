<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'student_management');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to fetch marks from the Physics table
$query = "SELECT prn_number, scaled_down_marks, ese, mse FROM marks_data_structures_theory";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="https://icons.veryicon.com/png/o/education-technology/school-general-icon/student-information.png" type="image/x-icon">
    <link rel="shortcut icon" href="https://icons.veryicon.com/png/o/education-technology/school-general-icon/student-information.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Physics Marks</title>
</head>

<body>
    <div class="container my-4">
        <h1 class="text-center">Physics Marks</h1>
        <table class="table table-bordered mt-4">
            <thead>
                <tr>
                    <th>PRN Number</th>
                    <!-- <th>Student Name</th> -->
                    <th>CCE Marks</th>
                    <th>ESE Marks</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr><td>" . $row['prn_number'] . "</td><td>" . $row['scaled_down_marks'] . "</td><td>" . $row['ese'] . "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' class='text-center'>No marks found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>

<?php
$conn->close();
?>