<?php
// Connect to MySQL database
$conn = new mysqli('localhost', 'root', '', 'student_management');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect input fields
$username = $_POST['username'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$department = $_POST['department'];
$year = $_POST['year'];
$semester = $_POST['semester'];
$subject = $_POST['subject'];
$subject_id = $_POST['subject_id'];
$subject_type = $_POST['subject_type'];
$gender = $_POST['gender']; // This line now correctly captures the gender field

// Update the SQL statement to include both theory and practical columns
$sql = "INSERT INTO users (username, email, password, department, year, semester, subject, subject_id, theory, practical, gender) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

// Prepare the statement
$stmt = $conn->prepare($sql);

// Set the theory and practical values based on the subject_type
$theory = $subject_type == 1 ? 1 : 0; // 1 if theory, otherwise 0
$practical = $subject_type == 0 ? 1 : 0; // 1 if practical, otherwise 0

// Bind the parameters including both theory and practical
$stmt->bind_param("ssssssssiss", $username, $email, $password, $department, $year, $semester, $subject, $subject_id, $theory, $practical, $gender);

// Execute the statement
$stmt->execute();

// Check if data was inserted successfully
if ($stmt->affected_rows > 0) {
    echo '<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration successful</title>
    <link rel="shortcut icon" href="https://icons.veryicon.com/png/o/education-technology/school-general-icon/student-information.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
    <div class="container mt-4 text-center">
    <h1 class="display-1">Registration Successful</h1>
    <a href="login.html" class="btn btn-primary">Continue to Login</a>
    </div>
</body>

</html>';
} else {
    echo '<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Failed</title>
    <link rel="shortcut icon" href="https://icons.veryicon.com/png/o/education-technology/school-general-icon/student-information.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
    <div class="container">
    <h1 class="display-1">Registration Failed. Please try again</h1>
    </div>
</body>

</html>';
}

// Close connection
$conn->close();
