<?php
$con = mysqli_connect('localhost', 'root', 'user123', 'Project_StudentDB');
if(!$con)
{
    die("Connection Failed: ".mysqli_connect_error());
}

if(isset($_POST['delete']))
{
    $ID = $_POST['ID'];

    if(!ctype_digit($ID))
    {
        echo "<h1>Invalid ID Number.</h1>";
    }
    else
    {
        $check_sql = "select * from student where ID = ?";
        $stmt = mysqli_prepare($con, $check_sql);
        mysqli_stmt_bind_param($stmt, "i", $ID);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if(mysqli_num_rows($result) > 0)
        {
            $delete_sql = "delete from student where ID = ?";
            $del_stmt = mysqli_prepare($con, $delete_sql);
            mysqli_stmt_bind_param($del_stmt, "i", $ID);

            if(mysqli_stmt_execute($del_stmt))
            {
                echo "<h1>Record Deleted Successfully.</h1>";
            }
            else
            {
                echo "<h1>Error Deleting Record.</h1>";
            }
        }
        else 
        {
            echo "<h1>Invalid ID Number.</h1>";    
        }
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


echo "<br><button><a href='delete.php'><b>GO BACK</b></a></button>";

$con->close();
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