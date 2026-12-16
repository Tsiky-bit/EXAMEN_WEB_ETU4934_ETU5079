<?php
session_start();
$nom = $_SESSION["nom"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Enfin, je l'ai eu, voulez vous que on joue encore <?php echo $nom ;?> ? </h1>
    <form action="traitement3.php" method="post">
        <p><input type="submit" value="rejouer"></p>
    </form>
    <form action="home.php" method="post">
        <p><input type="submit" value="Retourner a la page d'accueil"></p>
    </form>
</body>
</html>