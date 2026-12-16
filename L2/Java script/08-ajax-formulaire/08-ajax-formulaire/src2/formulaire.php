<?php
session_start();

// Récupère le nom envoyé (chaîne vide si la clé est absente)
$name = $_POST['anarana'] ?? '';

$_SESSION['name'] = $name;
// Aucune sortie : le JavaScript affichera "OK"
