<?php 
include 'header.php';

$con = mysqli_connect('localhost', 'root', 'user123', 'Project_StudentDB');
if(!$con) {
    die("Connection Failed: " . mysqli_connect_error());
} 

$ID = '';

?>

<div id="main-content">
    <h2>Delete Record</h2>
    <form class="post-form" action="deletedata.php" method="post">
        <div class="form-group">
            <label>ID</label>
            <input type="text" name="ID" value="<?php echo htmlspecialchars($ID); ?>" required />
        </div>
        <input class="submit" type="submit" name="delete" value="Delete" />
    </form>
</div>
</body>
</html>