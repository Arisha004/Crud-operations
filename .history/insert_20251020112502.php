<?php
include 'db.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'];
    $description = $_POST['description'];
    $priority = $_POST['priority'];
    $due_date = $_POST['due_date'];
    $education = $_POST['education'];
    $experience = $_POST['experience'];
    $skills = $_POST['skills'];
    $sql = "INSERT INTO person (name, email, phone, address, education, experience, skills) VALUES ('$name', '$email', '$phone', '$address', '$education', '$experience', '$skills')";
    if($conn->query($sql)==true){
        echo "<h2> new record created successfully </h2>";
        echo "<p><a href='index.html'>Go Back</a></p>";
    }
    else{
        echo "error".$sql."<br>".$conn->error;
    }

}

?>