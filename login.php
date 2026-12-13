<?php
include("connection.php");
if(isset($_POST['submit'])){
$username =$_POST['user'];
$password_hash =$_POST['pass'];
$email =$_POST['email'];
$role =$_POST['role'];

$sql ="select * from users where email = '$email' and password_hash = '$password'  and role= '$role'  ";
$result =mysqli_query($conn,$sql);
$row =mysqli_fetch_array($result, MYSQLI_ASSOC);
$count =mysqli_num_rows($result);

if($count==1){
    header("Lacation: welcome.php");
}
else{
    echo <script> 
    window.location.href ="index.php";
    alert("Login failed. Invalid Email or Password!!!");
    </script>;

    }
}

?>