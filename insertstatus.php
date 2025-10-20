<?php
include 'db.php';

// Get values safely
$task_id = isset($_POST['task_id']) ? trim($_POST['task_id']) : '';
$status = isset($_POST['status']) ? trim($_POST['status']) : '';
$comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';

// --- Check for missing task_id ---
if (empty($task_id)) {
    die("<h3 style='color:red;'>Error: No Task ID received. Please go back and try again.</h3>
         <p><a href='list.php'>Back to Task List</a></p>");
}

// --- Optional: check if task_id exists in task table ---
$check_sql = "SELECT id FROM task WHERE id = '$task_id'";
$check_result = $conn->query($check_sql);

if ($check_result->num_rows == 0) {
    die("<h3 style='color:red;'>Error: Invalid Task ID ($task_id). Task does not exist.</h3>
         <p><a href='list.php'>Back to Task List</a></p>");
}

// --- Now insert safely ---
$sql = "INSERT INTO task_status (task_id, status, comment)
        VALUES ('$task_id', '$status', '$comment')";

if ($conn->query($sql) === TRUE) {
    echo "<h3 style='color:green;'>✅ Status updated successfully!</h3>";
    echo "<p><a href='list.php'>Back to Task List</a></p>";
} else {
    echo "<h3 style='color:red;'>Database Error:</h3>";
    echo "<p>" . $conn->error . "</p>";
    echo "<p><a href='status_form.php?id=$task_id'>Go Back</a></p>";
}

$conn->close();
?>
