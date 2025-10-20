<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Task Status</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f4f4f4;
        }
        form {
            background-color: white;
            padding: 20px;
            width: 350px;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0,0,0,0.2);
        }
        label {
            display: block;
            margin-top: 10px;
        }
        select, textarea, input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }
        button {
            margin-top: 15px;
            padding: 10px;
            width: 100%;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <h2>Update Task Status</h2>
    <p><a href="list.php">Back to Task List</a></p>
<?php
if (isset($_GET['id'])) {
    echo "<p>Debug: Task ID received = " . $_GET['id'] . "</p>";
} else {
    echo "<p style='color:red;'>No Task ID received!</p>";
}
?>

    <form action="insertstatus.php" method="POST">
        <label for="task_id">Task ID:</label>
        <input type="number" name="task_id" id="task_id" 
               value="<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>" readonly required>

        <label for="status">Task Status:</label>
        <select name="status" id="status" required>
            <option value="Pending">Pending</option>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
        </select>

        <label for="comment">Comment:</label>
        <textarea name="comment" id="comment" rows="3" placeholder="Add a comment..." required></textarea>

        <button type="submit">Save Status</button>
    </form>

</body>
</html>
