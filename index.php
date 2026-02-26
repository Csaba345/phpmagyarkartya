<?php
    require_once "ab.php";

?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kártya</title>
</head>
<body>
    <?php
        try{
            $adatbazis=new AB();
            echo "Sikeres kapcsolódás!";
        }catch(Exception $e){
            echo $e->getMessage();
        }
        $adatbazis->kapcsolatlezar();
    ?>
</body>
</html>
