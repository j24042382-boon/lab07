<!DOCTYPE html>
<html lang="en">
<head>
    <title>Connection</title>  
    <meta charset="utf-8"/>
</head>
<body>
<?php
    require_once "settings.php";
    $conn = @mysqli_connect($host,$user,$pwd,$sql_db);
    if ($conn)
    {
        echo "<p> Connection Successful! </p>";
        $query = "SELECT*FROM cars";
        $result=mysqli_query($conn,$query);
        if($result) {while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['car_id'] . "</td>";
            echo "<td>" . $row['make'] . "</td>";
            echo "<td>" . $row['model'] . "</td>";
            echo "<td>" . $row['price'] . "</td>";
            echo "<td>" . $row['yom'] . "</td>";
            echo "</tr>";
        }
        
        } else{
            echo "There are no cars to display.";
        } 
    
        
        mysqli_close ($conn);
    }
    else
        echo "<p>Unable to connect to the db.</p>";
?>
</body>
</html>
