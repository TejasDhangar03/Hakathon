<?php
// Configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = '';
$db_name = 'student_management';

// Function to connect to the database
function connect_db()
{
    $conn = new mysqli('localhost', 'root', '', 'student_management');
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}

// Function to validate input
function validate_input($email, $password)
{
    $error = '';
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } elseif (strlen($password) < 8) {
        // $error = 'Password must be at least 8 characters'; // Uncomment if you want to enforce password length
    }
    return $error;
}

// Function to login user
function login_user($email, $password)
{
    $conn = connect_db();
    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            session_start();

            // Check if the user is an admin
            if ($email === 'admin@gmail.com') {
                $_SESSION['admin_email'] = $email;
                header('Location: admin.php');
            } else {
                $_SESSION['email'] = $email;
                header('Location: profile.php');
            }

            $_SESSION['username'] = $user['username'];
            exit;
        } else {
            $error = 'Wrong Credentials entered';
        }
    } else {
        $error = 'Wrong Credentials entered';
    }
    $conn->close();
    return $error;
}

// Check if user has come from login.html
if (empty($_SERVER['HTTP_REFERER']) || strpos($_SERVER['HTTP_REFERER'], 'login.html') === false) {
    header('HTTP/1.0 403 Forbidden');
    header("Location: login.html");
    exit('Access Denied');
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $error = validate_input($email, $password);
    if (empty($error)) {
        $error = login_user($email, $password);
    }
    if (!empty($error)) {
        echo $error;
    }
}
