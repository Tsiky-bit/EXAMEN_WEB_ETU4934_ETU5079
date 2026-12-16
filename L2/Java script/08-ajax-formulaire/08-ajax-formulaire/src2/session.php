<?php
session_start();
$name = $_SESSION['name'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session</title>
</head>
<body>
    <!-- htmlspecialchars protège contre l'injection de code (XSS) -->
    <p>Votre nom : <?php echo htmlspecialchars($name); ?></p>
</body>
</html>
