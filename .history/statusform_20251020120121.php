<?php
include 'db.php';

// Get the task ID from URL
$task_id = isset($_GET['id']) ? $_GET['id'] : '';

// If no ID in URL, stop execution
if (empty($task_id)) {
    die("<h3 style='color:red;'>No task selected. Please go back.</h3>
         <p><a href='list.php'>Back to Task List</a></p>");
}

// Optional: Fetch task info for display
$task_sql = "SELECT * FROM task WHERE id = '$task_id'";
$task_result = $conn->query($task_sql);
$task = $task_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Task Status</title>
</head>
<body>
    <h2>Update Status for Task: 
        <span style="color:blue;"><?php echo htmlspecialchars($task['name']); ?></span>
    </h2>

    <form action="insert_status.php" method="POST">
        <!-- Hidden field to send task_id -->
        <input type="hidden" name="task_id" value="<?php echo $task_id; ?>">

        <label for="status">Task Status:</label>
        <select name="status" id="status" required>
            <option value="Pending">Pending</option>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
        </select>
        <br><br>

        <label for="comment">Comment:</label><br>
        <textarea name="comment" id="comment" rows="4" cols="40" placeholder="Enter comment..."></textarea>
        <br><br>

        <button type="submit">Save Status</button>
    </form>

    <p><a href="list.php">Back to Task List</a></p>
</body>
</html>
