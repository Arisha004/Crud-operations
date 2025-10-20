<?php
include 'db.php';

$task_id = $_POST['task_id'];
$status = $_POST['status'];
$comment = $_POST['comment'];

$sql = "INSERT INTO task_status (task_id, status, comment) 
        VALUES ('$task_id', '$status', '$comment')";

if ($conn->query($sql) === TRUE) {
    echo "<h3>Status updated successfully!</h3>";
    echo "<p><a href='list.php'>Back to Task List</a></p>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
?>
