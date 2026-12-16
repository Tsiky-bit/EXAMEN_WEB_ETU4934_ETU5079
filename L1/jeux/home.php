<?php
session_start();
$nom = $_SESSION["nom"];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
</head>
<body>
    
    <form method ="post" action="traitement2.php">
    <h1>Bonjour <?php echo $nom; ?>, Bienvenue sur votre compte</h1>
        <h2>.Nous allons jouer à un jeux de devinette, vous allez devinez le nombre </h2>
    <p>Choisis un nombre entre 1 et 100 </p>
    <p><input type="text"name="nombre"></p>
    <p><input type="submit"value="valider"></p>
    </form>

    <form action="traitement3.php" method="post">
    <h2>.Si vous voulez on peut inverser le role,vous donnez le nombre et je devinne </h2>
    <p><input type="submit" value="valider"></p>

    </form>

    <form method="post" action="logout.php">
        <input type="submit" value="Logout">
    </form>

</body>
</html>
</html>
