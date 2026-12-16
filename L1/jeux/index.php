<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

    <form method="post" action="traitement.php">
        <h1>Veuillez vous connectez pour y acceder au page suivante</h1>
        
        <p>Entrez votre nom :<input type="text" name="nom"></p>
        <p>Entrez votre Login :<input type="text" name="login"></p>
        <p>Entrez votre mot de passe :<input type="text" name="motdepasse"></p>
    
        <input type="submit" value="Login">
    </form>

</body>
</html>