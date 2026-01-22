<?php
include 'connection.php'
?>
<?php
include 'nav_sideBar.php'
?>
<?php
    $id=$_GET['id'];
    $sql="SELECT * FROM students WHERE id='$id'";
    $result=mysqli_query($conn,$sql);

    $row=$result->fetch_assoc();

    if(isset($_GET['update'])){
        $name=$_GET['Fname'];
        $lname=$_GET['Lname'];
        $Fname=$_GET['faname'];
        $Mname=$_GET['mname'];
        $DOB=$_GET['DOB'];
        $Daddr=$_GET['addr'];
        $demail=$_GET['email'];
        $dclass=$_GET['class'];
        $dnote=$_GET['note'];

        $query="UPDATE students SET First_name='$name',Last_name='$lname',Father_name='$Fname',
        Mother_name='$Mname',Date_of_birth='$DOB',Address='$Daddr',Email='$demail',class='$dclass',Notes='$dnote' WHERE id='$id'";

        $result2=mysqli_query($conn,$query);
    }

?>
<section>
        <div>
            <h1>Admin dashboard</h1>
        </div>
        <div class="form">
            <form action="./update_student.php" method="GET">
                <input type="hidden" name="id" value="<?php echo "{$row['id']}"; ?>">
                <div class="attribute">
                    <label for="label">First Name</label>
                    <input class="input" type="text" name="Fname" value="<?php echo"{$row['First_name']}";?>">
                </div>
                <div class="attribute">
                    <label for="label">Last Name</label>
                    <input class="input" type="text" name="Lname" value="<?php echo"{$row['Last_name']}";?>">
                </div>
                <div class="attribute">
                    <label for="label">Father's Name</label>
                    <input class="input" type="text" name="faname" value="<?php echo"{$row['Father_name']}";?>">
                </div>
                <div class="attribute">
                    <label for="label">Mother's Name</label>
                    <input class="input" type="text" name="mname" value="<?php echo"{$row['Mother_name']}";?>">
                </div>
                <div class="attribute">
                    <label for="label">Date of birth</label>
                    <input class="input" type="text" name="DOB" value="<?php echo"{$row['Date_of_birth']}";?>">
                </div>
                <div class="attribute">
                    <label for="label">Address</label>
                    <input class="input" type="text" name="addr" value="<?php echo"{$row['Address']}";?>">
                </div>
                <div class="attribute">
                    <label for="label">Email</label>
                    <input class="input" type="text" name="email" value="<?php echo"{$row['Email']}";?>">
                </div>
                <div class="attribute">
                    <label for="label">Class</label>
                    <input class="input" type="text" name="class" value="<?php echo"{$row['class']}";?>">
                </div>
                <div class="attribute">
                    <label for="label">Note</label>
                    <input class="input" type="text" name="note" value="<?php echo"{$row['Notes']}";?>">
                </div>
                <div class="attribute">
                    <input type="submit" name="update" value="Update">
                </div>
            </form>
        </div>
    </section>