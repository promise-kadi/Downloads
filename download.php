<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $files = scandir("files"); 
    for($i=2; $i < sizeof($files); $i++){
        ?>
        <h1>
            <a download="<?php echo "files/".$files[$i]; ?>" href="<?php echo "files/".$files[$i]; ?>"><?php echo $files[$i]; ?></a>
        </h1>
        <?php
    }
    ?>
</body>
</html>