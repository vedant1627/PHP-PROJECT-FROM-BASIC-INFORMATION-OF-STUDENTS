<?php
include 'header.php';
$con = mysqli_connect('localhost','root','user123','Project_StudentDB');
$query = "select * from student";
$data = mysqli_query($con,$query);
?>

<div id="main-content">
    <h2>All Records</h2>
    <table cellpadding="7px">
        <thead>
            <th>Id</th>
            <th>Name</th>
            <th>Address</th>
            <th>Class</th>
            <th>Phone</th>
            <th>Action</th>
        </thead>
        <tbody>
            
            <?php
                while ($d = mysqli_fetch_assoc($data)) 
                { 
            ?>
                <tr>
                    <td><?php echo $d['ID'];?></td>
                    <td><?php echo $d['NAME'];?></td>
                    <td><?php echo $d['ADDRESS'];?></td>
                    <td><?php echo $d['CLASS'];?></td>
                    <td><?php echo $d['PHONE'];?></td>
                    <td>
                        <a href='update.php'>Edit</a>
                        <a href='delete.php'>Delete</a>
                    </td>
                </tr>
            <?php
                }
            ?>
        </tbody>
    </table>
</div>