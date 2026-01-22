<?php
include 'dashboard.php'
?>
<?php
include 'connection.php'
?>
<?php

    if(isset($_POST['add']))
    {
        $dfName=$_POST['Fname'];
        $dlName=$_POST['Lname'];
        $dfaName=$_POST['faname'];
        $dmaName=$_POST['mname'];
        $dDOB=$_POST['DOB'];
        $daddress=$_POST['addr'];
        $demail=$_POST['email'];
        $dclass=$_POST['class'];
        $dnote=$_POST['note'];

        $sql = "INSERT INTO students (First_name,Last_name,father_name, 
 mother_name,Date_of_birth,Address,Email,class,Notes)
    VALUES ('$dfName', '$dlName', '$dfaName','$dmaName','$dDOB','$daddress','$demail','$dclass','$dnote' )";

if(mysqli_query($conn, $sql)){
 echo "Employee Added";
 } else {
 echo mysqli_error($conn);
 }
    }
   
?>


