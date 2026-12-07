<?php 
session_start();
require_once 'ydbConnectTest1202.php';




?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jesus Gomez --auto1207 home needs lock</title>
    <style>
        .div1 {    color: darkblue; border: 1px solid blue; width: fit-content; padding: 12px;   }
        .span1 {     font-size: 20px; color: blue; }
    </style>
</head>
<body>

    <div class="div1"> 

        <span class="span1">
            Tracking Autos for csev@umich.edu
        </span>

        <form method="POST">

            <p class="par1">Make: <input type="text" name="make"></p>
            <p class="par1">Year: <input type="text" name="year"></p>
            <p class="par1">Mileage: <input type="text" name="mileage"></p>

            <p class="par1"> <input type="submit" value="Add"></p>
            <p class="par1"> <input type="submit" value="Logout"></p>


        </form>

    </div>

    
</body>
</html>