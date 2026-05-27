<!DOCTYPE html>
<html lang="en">
<head>
    <title>Search Results</title>
    <meta charset="utf-8"/>
</head>
<body>
<?php
    require_once "settings.php";
    $conn = mysqli_connect($host, $user, $pwd, $sql_db);

    if (!$conn) {
        die("<p>❌ Unable to connect to the database.</p>");
    }

    if (isset($_GET['model'])) {
        $model = mysqli_real_escape_string($conn, $_GET['model']);
        $sql = "SELECT * FROM cars WHERE model LIKE '%$model%'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            echo "<h2>Search Results for '$model'</h2>";
            echo "<table border='1' cellpadding='5' cellspacing='0'>";
            echo "<tr>
                    <th>ID</th>
                    <th>Make</th>
                    <th>Model</th>
                    <th>Price</th>
                    <th>Year</th>
                  </tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['car_id'] . "</td>";
                echo "<td>" . $row['make'] . "</td>";
                echo "<td>" . $row['model'] . "</td>";
                echo "<td>" . $row['price'] . "</td>";
                echo "<td>" . $row['yom'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>❌ No matching cars found.</p>";
        }
    } else {
        echo "<p>Please enter a model to search.</p>";
    }

    mysqli_close($conn);
?>
</body>
</html>
