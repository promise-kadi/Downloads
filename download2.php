<?php 

    $dbhost = "localhost";
    $dbuser = "root";
    $dbpass = "";
    $dbname = "phpclass";

    $con = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
    $sql = "SELECT  * FROM  `fileupload` ";

    $query = mysqli_query($con, $sql);
    $x =  mysqli_num_rows($query);

    
  

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        a {
            display: block;
            padding: 10px 0;
            font-size: 18px;
            background: darkblue;
            color: white;
            border-radius: 8px;
            border: none;
            width: 100%;
            text-decoration: none;
            font-family: calibri;
        }
        a:hover {
            background: blue;
        }
    </style>
</head>
<body>
    
<div style="margin: 100px">
    <table border="2px" align="center" cellspacing="0px" cellpadding="20px" width="80%">
        <tr>
            <th>File Name </th>
            <th>File Size </th>
            <th>Download </th>
        </tr>
        <?php

        for($i=1; $i <= $x; $i++){
        $sql2 = "SELECT  * FROM  `fileupload` WHERE `S/No` == $i ";
        $query2 = mysqli_query($con, $sql);
        $result2 = mysqli_fetch_assoc($query);
        ?>

        <tr>
            <td><?php echo $result2["File Name"]; ?></td>
            <td><?php echo $result2["File Size"]; ?> </td>
            <td align="center">
                <a href="<?php echo 'files/'.$result2["File URL"] ?>">Download</a> 
            </td>
        </tr>
        
        <?php
        // echo $result2["File Name"]."<br>";
    }

    ?>
        
    </table>
</div>



    
</body>
</html>