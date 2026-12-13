<?php
   include("connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
     <div id="from">
        <h1>Login to registration system </h1>
        <from name="from" action="login.php" method="POST">

            
            <label>Email address:</label>
            <input type="emailaddress" id="email" name="email"></br></br>
            <label>password: </label>
            <input type="password" id="pass" name="pass"></br></br>
            <label>Role:</label>
            <input type="role" id="role" name="role"></br></br>
            <input type="submit" id="btn" value="Login" name="submit"/>

        </from>
     </div>    

</body>
</html>