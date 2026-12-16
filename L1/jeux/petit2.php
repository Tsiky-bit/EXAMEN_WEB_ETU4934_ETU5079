<?php
session_start();
$nombre_pc2=$_SESSION["nombre_pc2"];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>petit</title>
</head>
<body>
<h1> Ah ,Le nombre est plus petit que <?php echo $nombre_pc2; ?></h1>
<form action="traitement3.php" method="post">
    <p><input type="submit" value="reessayer encore"></p>
</form>
</body>
</html>