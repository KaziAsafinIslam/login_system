<?php
 $servernam = "localhost";
 $username = "root";
 $password = "";
 $db_name ="course_registration";
 $conn =new mysqli($servernam,$username,$password,$db_name);
 if($conn->connect_error){
     die("Connection failed".$conn->connect_errno);
 }
 //Connection test Echo
 echo "";
?>