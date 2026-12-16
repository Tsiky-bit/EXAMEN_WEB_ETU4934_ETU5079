<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nombre trop petit</title>
</head>
<body>
    <h1>Le nombre que vous avez jouer plutot est petit !</h1>
    <form method="post" action="traitement2.php">
        <input type="text" name="nombre">
        <input type="submit" value="Ressayer">
    </form>
</body>
</html>