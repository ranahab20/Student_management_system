<?php
include 'connection.php';
?>
<?php
if($_SERVER["REQUEST_METHOD"]=="POST")
{
     $username=$_POST["username"];
     $password=$_POST["password"];
     $sql="SELECT * FROM user WHERE username='$username'  AND password='$password'";
     $result=mysqli_query($conn,$sql);
     $row=mysqli_fetch_array($result);
     if($row["usertype"]=="admin"){
          header("location: view_student.php");
          exit;
     }
     else{
          echo "username and password are not correct";
     }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/style.css">
    <script src="./assets/script.js"></script>
    <title>Login</title>
</head>
<body class="body-form">
    <form action="#" method="post" class="form" onsubmit="return validateForm()">
        <h1>Login</h1>
        User name:<input type="text" placeholder="Username" name="username" id="username" required>
        Password:<input type="password" placeholder="password"  name="password" id="pass">
        <button type="submit" class="form-btn" >Login</button>
    </form>
</body>
</html>