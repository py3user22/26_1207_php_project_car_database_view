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
        .table {    border: 1px solid darkblue;    }
        .table th {    border: 1px solid black; padding: 1px 4px 1px 4px;   }
        .table td {    border: 1px dashed blue; padding: 3px;   }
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

            <p class="par1"> <input type="submit" value="Add">
            
            <input type="submit" value="Logout"></p>


        </form>

        <br><br>
        <span class="span1">
            Automobiles list: 
        </span>

        <p class="par1">

            <?php 

                echo('<table class="table">'."\n");

                echo "<tr><th>Make</th><th>Year</th><th>Mileage</th></tr>\n";

                $stmt = $pdo -> query("SELECT make, year, mileage, autos_id FROM autos");

                while ( $row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr><td>";   echo(htmlentities($row['make']));
                    
                    echo "</td><td>";  echo(htmlentities($row['year']));
                    
                    echo "</td><td>";  echo(htmlentities($row['mileage']));  echo "</td><tr>\n";
                }           
            ?>
            </table>

        </p>
    </div>

    <br><br>
    <div class="div1">

    </div>

    
</body>
</html>