<?php
session_start();
if (!isset ($_SESSION["min"])) {
    $_SESSION["min"] =1;
    $_SESSION["max"] = 100;
}
$nombre_pc2= rand($_SESSION["min"],$_SESSION["max"]);
$_SESSION["nombre_pc2"] =$nombre_pc2
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>je pense a :  "<?php echo $nombre_pc2; ?>"</h1>

    <p>Le nombre est plutot :</p> 
<form action="grand2.php" method="post">
<p><input type="submit" value="grand"></p>
</form>
<form action="vrai2.php" method="post">
<p><input type="submit" value="vrai"></p>
</form>
<form action="petit2.php" method="post">
<p><input type="submit" value="petit"></p>
</form>
</body>
</html>