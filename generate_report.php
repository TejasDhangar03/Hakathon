<?php
session_start();
include 'db_connection.php'; // Include your database connection script

// Fetch table names that match the pattern for subject tables
$query = "SHOW TABLES LIKE 'marks_%'";
$result = $conn->query($query);

if (!$result) {
    die("Error fetching table names: " . $conn->error);
}

// Generate checkboxes for available subjects
$tables = [];
while ($row = $result->fetch_row()) {
    $table_name = $row[0];
    $parts = explode('_', $table_name);
    if (count($parts) == 3) {
        $subject_id = $parts[1];
        $subject_type = $parts[2];
        $tables[] = [
            'table_name' => $table_name,
            'subject_id' => $subject_id,
            'subject_type' => $subject_type
        ];
    }
}



// Debug: Output selected tables
if (isset($_POST['tables'])) {
    echo '<pre>';
    print_r($_POST['tables']);
    echo '</pre>';
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporting Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <h1 class="mt-4">Select Subjects to View Marks</h1>
        <form action="generate_report.php" method="post">
            <div class="form-group">
                <?php foreach ($tables as $table): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="tables[]" value="<?php echo htmlspecialchars($table['table_name']); ?>" id="table_<?php echo htmlspecialchars($table['table_name']); ?>">
                        <label class="form-check-label" for="table_<?php echo htmlspecialchars($table['table_name']); ?>">
                            <?php echo htmlspecialchars($table['subject_id'] . ' - ' . ucfirst(htmlspecialchars($table['subject_type']))); ?>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="submit" class="btn btn-primary mt-3">View Marks</button>
        </form>
    </div>
</body>

</html>