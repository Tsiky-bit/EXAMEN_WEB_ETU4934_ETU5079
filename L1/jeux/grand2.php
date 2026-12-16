<?php
session_start();
$nombre_pc2=$_SESSION["nombre_pc2"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>grand</title>
</head>
<body>
    <h1> Ahh, le nombre est plus grand que <?php echo $nombre_pc2; ?>, laisse moi encore une chance </h1>
    <form action="traitement3.php" method="post">
    <p><input type="submit" value ="reesayer encore"></p>
    </form>
</body>
</html>