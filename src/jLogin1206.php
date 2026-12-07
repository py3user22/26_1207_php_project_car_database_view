<?php 
session_start();
// require_once ydbConnectTest1202;

// create global variables here
$header = "<b>Please Log In</b>";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jesus Gomez</title>
</head>
<body>

    <h2> <?= $header ?> </h2>

    <form method="post" action="jLogin1206.php"> 

        <p>
            Email&emsp;&emsp;<input type="text" name="email"> <br><br>
            Password&emsp;<input type="password" name="password"> 
        </p>
        <input type="submit" value="Log In">
        <a href="jLogin1206.php">Cancel</a>

    </form>


    
</body>
</html>