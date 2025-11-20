<?php 
include 'header.php'; 
?>

<div id="main-content">
    <h2>Add New Record</h2>
        <form class="post-form" action="savedata.php" method="post">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="NAME" />
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="ADDRESS" />
            </div>
            <div class="form-group">
                <label>Class</label>
                <select name="CLASS">
                    <option value="" selected disabled>Select Class</option>
                    <option value="BCA">BCA</option>
                    <option value="BSC">BSC</option>
                    <option value="B.TECH">B.TECH</option>
                </select>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="PHONE" />
            </div>
            <input class="submit" type="submit" name="submit" value="Save"  />
        </form>
</div>