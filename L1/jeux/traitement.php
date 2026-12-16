<?php
session_start();
$nom = $_POST["nom"];
$login = $_POST["login"];
$motdepasse = $_POST["motdepasse"];
$_SESSION["nom"] = $nom;
$_SESSION["login"] = $login;
$_SESSION["motdepasse"] = $motdepasse;
$utilisateurs = [
    "Tsiky" => ["login" => "tsikykely", "motdepasse" => "12345"],
    "Nambinina" => ["login" => "nambi", "motdepasse" => "11111"],
    "Ryan" => ["login" => "maitre", "motdepasse" => "22222"],
    "Joany" => ["login" => "tbebe", "motdepasse" => "33333"],
    "Lucas" => ["login" => "blur", "motdepasse" => "131313"]
];

if (
    isset($utilisateurs[$nom]) && 
    $utilisateurs[$nom]["login"] === $login && 
    $utilisateurs[$nom]["motdepasse"] === $motdepasse
    )
    {
    include "home.php";
    } 
else {
     echo "Bonjour $nom, vous n'êtes pas identifié pour entrer sur cette page.";
     }
?>