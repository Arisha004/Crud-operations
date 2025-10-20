<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asaana - Create Task</title>
    <link rel="stylesheet" href="style.css">
   
</head>
<body>

    <!-- Navigation Menu -->
    <nav>
        <a href="index.php">Create Task</a>
        <a href="list.php">Show Task List</a>
    </nav>

    <h2>Create a New Task</h2>

    <form action="insert.php" method="POST">
        <label for="name">Task Name:</label>
        <input type="text" name="name" id="name" required>

        <label for="description">Description:</label>
        <textarea name="description" id="description" rows="4" required></textarea>

        <label for="priority">Priority:</label>
        <select name="priority" id="priority">
            <option value="Low">Low</option>
            <option value="Medium">Medium</option>
            <option value="High">High</option>
        </select>

        <label for="duedate">Due Date:</label>
        <input type="date" name="duedate" id="duedate" required>

        <button type="submit">Create Task</button>
    </form>

</body>
</html>
