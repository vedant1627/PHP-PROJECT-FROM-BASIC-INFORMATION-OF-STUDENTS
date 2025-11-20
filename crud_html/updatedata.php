<?php
$con = mysqli_connect('localhost', 'root', 'user123', 'Project_StudentDB');

if(!$con)
{
    die("Connection Failed: " . mysqli_connect_error());
}

if(isset($_POST['submit']))
{
    $ID = $_POST['ID'];
    $NAME = mysqli_real_escape_string($con, $_POST['NAME']);
    $ADDRESS = mysqli_real_escape_string($con, $_POST['ADDRESS']);
    $CLASS = mysqli_real_escape_string($con, $_POST['CLASS']);
    $PHONE = mysqli_real_escape_string($con, $_POST['PHONE']);

    if(!preg_match('/^[0-9]{10}$/', $PHONE))
    {
        echo "<h1>Invalid Phone Number, Must Be 10 Digits.</h1>";
        echo "<br><button><a href='update.php'><b>GO BACK</b></a></button>";
        exit();
        
    }

    $sql = "UPDATE student SET NAME = '$NAME', ADDRESS = '$ADDRESS', CLASS = '$CLASS', PHONE = '$PHONE' WHERE ID = '$ID'";

    if($con->query($sql) === TRUE)
    {
        echo "<h1>Record Updated Successfully.</h1>";
    }
    else
    {
        echo "<p>Error: " . $con->error . ".</p>";
    }
}

$result = $con->query("SELECT * FROM student");
if($result && $result->num_rows > 0)
{
    echo "<h2>Student Records.</h2>";
    echo "<table border='1' cellpadding='8'>
          <tr>
              <th>ID</th>
              <th>NAME</th>
              <th>ADDRESS</th>
              <th>CLASS</th>
              <th>PHONE</th>
          </tr>";
    while ($row = $result->fetch_assoc()) 
    {
        echo "<tr>
                  <td>{$row['ID']}</td>
                  <td>{$row['NAME']}</td>
                  <td>{$row['ADDRESS']}</td>
                  <td>{$row['CLASS']}</td>
                  <td>{$row['PHONE']}</td>
              </tr>";
    }
    echo "</table>";
}
else
{
    echo "<p>No Student Records Found.</p>";
}

echo "<br><button><a href='update.php'><b>GO BACK</b></a></button>";

$con -> close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
</body>
</html>