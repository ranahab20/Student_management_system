<?php
include 'connection.php'
?>

<?php
if($_GET['id']){
    $id=$_GET['id'];
}
    $sql="DELETE FROM students WHERE id='$id'";
    $result=mysqli_query($conn,$sql);
    if(mysqli_query($conn, $sql)) {
        header("Location: view_student.php");
        exit;
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }

?>