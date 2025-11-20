<?php 
include 'header.php';

$con = mysqli_connect('localhost', 'root', 'user123', 'Project_StudentDB');
if(!$con)
{
    die("Connection Failed: " . mysqli_connect_error());
} 

$ID = $NAME = $ADDRESS = $CLASS = $PHONE = '';
$recordFound = false;

if(isset($_POST['show']))
{
    $ID = mysqli_real_escape_string($con, $_POST['ID']);
    $sql = "SELECT * FROM student WHERE ID = '$ID'";
    $result = $con->query($sql);

    if($result->num_rows > 0)
    {
        $row = $result->fetch_assoc();
        $NAME = $row['NAME'];
        $ADDRESS = $row['ADDRESS'];
        $CLASS = $row['CLASS'];
        $PHONE = $row['PHONE'];
        $recordFound = true;
    }
    else
    {
       echo "<h1>No Record Found With ID $ID.</h1>";
    }
}
?>

<div id="main-content">
    <h2>Edit Record</h2>

    <form class="post-form" action="" method="post">
        <div class="form-group">
            <label>ID</label>
            <input type="text" name="ID" value="<?php echo htmlspecialchars($ID); ?>" required />
        </div>
        <input class="submit" type="submit" name="show" value="Show" />
    </form>

    <?php if($recordFound): ?>
    <form class="post-form" action="updatedata.php" method="post">
        <div class="form-group">
            <label>Name</label>
            <input type="hidden" name="ID"  value="<?php echo htmlspecialchars($ID); ?>" />
            <input type="text" name="NAME" value="<?php echo htmlspecialchars($NAME); ?>" required />
        </div>

        <div class="form-group">
            <label>Address</label>
            <input type="text" name="ADDRESS" value="<?php echo htmlspecialchars($ADDRESS); ?>" required />
        </div>

        <div class="form-group">
        <label>Class</label>
        <select name="CLASS" required>
            <option value="" disabled <?php if($CLASS == '') echo 'selected'; ?>>Select Class</option>
            <option value="BCA" <?php if($CLASS == 'BCA') echo 'selected'; ?>>BCA</option>
            <option value="BSC" <?php if($CLASS == 'BSC') echo 'selected'; ?>>BSC</option>
            <option value="B.TECH" <?php if($CLASS == 'B.TECH') echo 'selected'; ?>>B.TECH</option>
        </select>
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="PHONE" value="<?php echo htmlspecialchars($PHONE); ?>" required />
        </div>

    <input class="submit" type="submit" name="submit" value="Update" />
    </form>
    <?php endif; ?>
</div>
</body>
</html>