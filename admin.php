<?php
session_start();

// Check if the user is logged in as an admin


// Regenerate the session ID for security
session_regenerate_id(true);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="shortcut icon" href="https://icons.veryicon.com/png/o/education-technology/school-general-icon/student-information.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .dashboard-header {
            margin-top: 20px;
            text-align: center;
        }

        .dashboard-content {
            margin-top: 30px;
        }

        .card-title {
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="dashboard-header">
            <h1>Admin Dashboard</h1>
            <p>Welcome, Admin </p>
            <a href="logout.php" class="btn btn-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>

        <div class="dashboard-content row">
            <div class="col-md-6">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-people-fill"></i> Manage Students</h5>
                        <p class="card-text">View and manage student information.</p>
                        <a href="manage_students.php" class="btn btn-primary"><i class="bi bi-arrow-right-circle-fill"></i> Go</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-file-earmark-bar-graph-fill"></i> Manage Marks</h5>
                        <p class="card-text">Enter and view student marks.</p>
                        <a href="view_marks_admin.php" class="btn btn-warning"><i class="bi bi-arrow-right-circle-fill"></i> Go</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>