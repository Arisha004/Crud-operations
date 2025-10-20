<?php
$servername = "localhost";
$username = "root";  // change if needed
$password = "";
$database = "your_database_name"; // change this to your DB name

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$task_id = $_POST['task_id'];
$status = $_POST['status'];
$comment = $_POST['comment'];

$sql = "INSERT INTO task_status (task_id, status, comment) 
        VALUES ('$task_id', '$status', '$comment')";

if (mysqli_query($conn, $sql)) {
    echo "<h3>Status updated successfully!</h3>";
    echo "<a href='status_form.php'>Go Back</a>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>
