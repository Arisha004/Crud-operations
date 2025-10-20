<?php
// --- Database connection ---
$servername = "localhost";  // Change if needed
$username = "root";         // Your DB username
$password = "";             // Your DB password
$dbname = "your_database_name";  // <-- Replace with your actual DB name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Fetch all tasks for dropdown ---
$tasks = [];
$task_query = "SELECT id, name FROM task";
$result = $conn->query($task_query);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $tasks[] = $row;
    }
}

// --- Handle form submission ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $task_status = $_POST['task_status'];
    $comment = $_POST['comment'];
    $task_id = $_POST['task_id'];

    $sql = "INSERT INTO task_status (task_status, comment, task_id)
            VALUES ('$task_status', '$comment', '$task_id')";

    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green; text-align:center;'>✅ Status successfully added!</p>";
    } else {
        echo "<p style='color: red; text-align:center;'>❌ Error: " . $conn->error . "</p>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Task Status</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f8f9fa;
            padding: 40px;
        }
        form {
            width: 420px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 2px 10px rgba(0,0,0,0.1);
        }
        input, select, textarea, button {
            width: 100%;
            margin-top: 10px;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            background: #007BFF;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">📝 Update Task Status</h2>

<form method="POST" action="">
    <label for="task_id">Select Task:</label>
    <select name="task_id" required>
        <option value="">-- Choose Task --</option>
        <?php foreach ($tasks as $task): ?>
            <option value="<?php echo $task['id']; ?>">
                <?php echo "ID: " . $task['id'] . " - " . htmlspecialchars($task['name']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="task_status">Task Status:</label>
    <select name="task_status" required>
        <option value="">-- Select Status --</option>
        <option value="Pending">Pending</option>
        <option value="In Progress">In Progress</option>
        <option value="Completed">Completed</option>
        <option value="On Hold">On Hold</option>
    </select>

    <label for="comment">Comment:</label>
    <textarea name="comment" rows="3" placeholder="Add a comment..." required></textarea>

    <button type="submit">Save Status</button>
</form>

</body>
</html>
