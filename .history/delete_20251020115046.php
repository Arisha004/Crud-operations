<?php
include 'db.php';
$id = $_GET['id']; //yeh s_get wala id list.php se araha hai
$sql="DELETE FROM students WHERE id='$id'";//where ke baad wala id table wala hai

     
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
