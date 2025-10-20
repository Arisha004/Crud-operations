<?php
include 'db.php';
$id = $_GET['id']; 
$sql="DELETE FROM task WHERE id='$id'";

     
    if($conn->query($sql)==TRUE){
        echo "<h2> record deleted successfully</h2>";
        echo"<p><a href='index.html'>Go back to home page</a></p>";
    }
    else{
        echo"record not deleted".$sql."<br>". $conn->error;
    }
    



$conn->close();
 ?>     

</body>
</html>
