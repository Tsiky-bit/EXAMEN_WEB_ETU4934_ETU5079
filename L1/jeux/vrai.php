<?php
session_start();
$essais = $_SESSION['essais'];
$nom =$_SESSION["nom"];
$essais = $_SESSION["essais_final"];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bravo !</title>
</head>
<body>
    <h1>Bravo <?php echo $nom; ?> ! Vous avez trouvé le nombre en <?php echo $essais; ?> essais !</h1>
    <form method="post" action="traitement2.php">
        <p>Retapez retaper un autre nombre dans la case pour rejouer </p>
        <input type="text" name="nombre">
        <p><input type="submit" value="Rejouer"></p>
    </form>
    <form method="get" action="home.php">
        <input type="submit" value="Retourner sur la page d'accueil">
    </form>
</body>
</html>