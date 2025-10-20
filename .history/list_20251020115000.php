<?php
include 'db.php';
$sql="select * from task";
$result=$conn->query($sql);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   <link rel="stylesheet" href="style.css">
  
    
</head>
<body>
    <h2>List of Tasks</h1>
    <p><a href="index.php"> Go back to registeration page</a></p>
    <?php
    if($result->num_rows>0){
echo "<table border='1' cellpadding='10'>";
  echo   "<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Priority</th>
    </tr>";

while($row=$result->fetch_assoc()){
    echo "<tr>";
    echo "<td>".$row["id"]."</td>";
    echo "<td>".$row["name"]."</td>";
    echo "<td>".$row["priority"]."</td>";
  
    echo "<td><a href='detail.php?id=$row[id]'>Show Detail button</a><br><br>
    <a href='delete.php?id=$row[id]'>Delete</a><br><br>
    <a href='status_form.php?id=<?php echo $row[id]; ?>'>Status update</a>
</td>";
   echo "</tr>";
    
}
echo "</table>";
    }
    else{
        echo "no records found";
    }

?>
</body>
</html>