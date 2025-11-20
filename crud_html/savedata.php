<?php
$con = mysqli_connect('localhost','root','user123','Project_StudentDB');
if(!$con)
{
    die("Connection Failed: ".mysqli_connect_error());
}

if(isset($_POST['submit']))
{
    $NAME = mysqli_real_escape_string($con,$_POST['NAME']);
    $ADDRESS = mysqli_real_escape_string($con,$_POST['ADDRESS']);
    $CLASS = mysqli_real_escape_string($con,$_POST['CLASS']);
    $PHONE = mysqli_real_escape_string($con,$_POST['PHONE']);

    $sql = "INSERT INTO student (NAME, ADDRESS, CLASS, PHONE)
    VALUES ('$NAME','$ADDRESS','$CLASS','$PHONE')";
    
    if($con -> query($sql) === TRUE)
    {
        echo "<h1>Record Inserted Successfully.</h1>";
    }
    else
    {
        echo "<p>Error: " . $con -> error . ".</p>";
    }

$result = $con -> query("SELECT * FROM student");
if($result -> num_rows > 0)
{
    echo "<h2>Student Records.</h2>";
    echo "<table border = '1'>
            <tr>
                <th>ID</th>
                <th>NAME</th>
                <th>ADDRESS</th>
                <th>CLASS</th>
                <th>PHONE</th>
            </tr>";
    while ($row = $result -> fetch_assoc()) 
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
    echo "<h2>No Records Found.</h2>";
}
}
echo "<br><button><a href='add.php'><B>GO BACK</B></a></button>";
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