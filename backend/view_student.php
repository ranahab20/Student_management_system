<?php
include 'nav_sideBar.php'
?>
<?php
include 'connection.php'
?>
<?php
$sql="SELECT * FROM students";
$result = mysqli_query($conn, $sql);
?>
<head>
    <style>
        h1{
            text-align: center;
            margin: 30px;
            color: purple;
        }
        .th-table{
            padding: 20px;
            border: solid 2px purple;
            margin-right: 40px;
            margin-top: 40px;
        }
        .td-table{
            padding: 20px;
            border: solid 2px purple;
            margin-right: 40px;
            margin-top: 40px;
            background-color: #87BAC3;
        }
    </style>
</head>
<div>
    <h1>Students' Data</h1>
    <table>
        <tr>
            <th class="th-table">First Name</th>
            <th class="th-table">Last Name</th>
            <th class="th-table">Father's Name</th>
            <th class="th-table">Mother's Name</th>
            <th class="th-table">Date Of Birth</th>
            <th class="th-table">Address</th>
            <th class="th-table">Email</th>
            <th class="th-table">Class</th>
            <th class="th-table">Note</th>
            <th class="th-table">Delete</th>
            <th class="th-table">Update</th>
        </tr>
        <?php
        while( $row = mysqli_fetch_assoc($result) ){
            ?>
        <tr>
            <td class="td-table">
                <?php echo "{$row['First_name']}";?>
            </td>
            <td class="td-table">
                <?php echo "{$row['Last_name']}";?>
            </td>
            <td class="td-table">
                <?php echo "{$row['Father_name']}";?>
            </td>
            <td class="td-table">
                <?php echo "{$row['Mother_name']}";?>
            </td>
            <td class="td-table">
                <?php echo "{$row['Date_of_birth']}";?>
            </td>
            <td class="td-table">
                <?php echo "{$row['Address']}";?>
            </td>
            <td class="td-table">
                <?php echo "{$row['Email']}";?>
            </td>
            <td class="td-table">
                <?php echo "{$row['class']}";?>
            </td>
            <td class="td-table">
                <?php echo "{$row['Notes']}";?>
            </td>
            <td class="td-table">
                <?php echo "<a href ='delete_student.php?id={$row['id']}'>Delete</a>";
                ?>
            </td>
            <td class="td-table">
                <?php echo "<a href ='update_student.php?id={$row['id']}'>Update</a>";
                ?>
            </td>
        </tr>
            <?php
        }
        ?>
    </table>
</div>
