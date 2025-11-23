<?php
session_start();

// Check if the user is logged in as an admin

// Include database connection
include 'db_connection.php'; // Make sure this file contains the code to connect to your database

// Define variables and initialize with empty values
$prn_number = $student_name = $batch = $year = $semester = "";
$prn_number_err = $student_name_err = $batch_err = $year_err = $semester_err = "";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate PRN number
    if (empty(trim($_POST["prn_number"]))) {
        $prn_number_err = "Please enter the PRN number.";
    } else {
        $prn_number = trim($_POST["prn_number"]);
    }

    // Validate student name
    if (empty(trim($_POST["student_name"]))) {
        $student_name_err = "Please enter the student's name.";
    } else {
        $student_name = trim($_POST["student_name"]);
    }

    // Validate batch
    if (empty(trim($_POST["batch"]))) {
        $batch_err = "Please enter the batch.";
    } else {
        $batch = trim($_POST["batch"]);
    }

    // Validate year
    if (empty(trim($_POST["year"]))) {
        $year_err = "Please enter the year.";
    } else {
        $year = trim($_POST["year"]);
    }

    // Validate semester
    if (empty(trim($_POST["semester"]))) {
        $semester_err = "Please enter the semester.";
    } else {
        $semester = trim($_POST["semester"]);
    }

    // Check input errors before inserting in database
    if (empty($prn_number_err) && empty($student_name_err) && empty($batch_err) && empty($year_err) && empty($semester_err)) {
        // Prepare an insert statement
        $sql = "INSERT INTO students1 (prn_number, student_name, batch, year, semester) VALUES (?, ?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            // Bind variables to the prepared statement as parameters
            $stmt->bind_param("sssss", $param_prn_number, $param_student_name, $param_batch, $param_year, $param_semester);

            // Set parameters
            $param_prn_number = $prn_number;
            $param_student_name = $student_name;
            $param_batch = $batch;
            $param_year = $year;
            $param_semester = $semester;

            // Attempt to execute the prepared statement
            if ($stmt->execute()) {
                // Redirect to the manage students page
                header("Location: manage_students.php");
                exit();
            } else {
                echo "Something went wrong. Please try again later.";
            }

            // Close statement
            $stmt->close();
        }
    }

    // Close connection
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="shortcut icon" href="https://icons.veryicon.com/png/o/education-technology/school-general-icon/student-information.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .wrapper {
            width: 500px;
            margin: 0 auto;
            margin-top: 50px;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <h2>Add Student</h2>
        <p>Please fill this form to add a new student.</p>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group mb-3">
                <label>PRN Number</label>
                <input type="text" name="prn_number" class="form-control <?php echo (!empty($prn_number_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $prn_number; ?>">
                <span class="invalid-feedback"><?php echo $prn_number_err; ?></span>
            </div>
            <div class="form-group mb-3">
                <label>Student Name</label>
                <input type="text" name="student_name" class="form-control <?php echo (!empty($student_name_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $student_name; ?>">
                <span class="invalid-feedback"><?php echo $student_name_err; ?></span>
            </div>
            <div class="form-group mb-3">
                <label>Batch</label>
                <input type="text" name="batch" class="form-control <?php echo (!empty($batch_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $batch; ?>">
                <span class="invalid-feedback"><?php echo $batch_err; ?></span>
            </div>
            <div class="form-group mb-3">
                <label>Year</label>
                <input type="text" name="year" class="form-control <?php echo (!empty($year_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $year; ?>">
                <span class="invalid-feedback"><?php echo $year_err; ?></span>
            </div>
            <div class="form-group mb-3">
                <label>Semester</label>
                <input type="text" name="semester" class="form-control <?php echo (!empty($semester_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $semester; ?>">
                <span class="invalid-feedback"><?php echo $semester_err; ?></span>
            </div>
            <div class="form-group mb-3">
                <input type="submit" class="btn btn-primary" value="Submit">
                <a href="manage_students.php" class="btn btn-secondary ml-2">Cancel</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>