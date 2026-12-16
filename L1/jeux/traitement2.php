<?php
session_start();
if (!isset($_SESSION['nombre_pc'])) {
    $_SESSION['nombre_pc'] = rand(1, 100);
    $_SESSION['essais'] = 0;
}
$nombre_pc = $_SESSION['nombre_pc'];
$essais = $_SESSION['essais'];

if (isset($_POST['nombre'])) {
    $nombre_utilisateur = $_POST['nombre'];
} else {
    $nombre_utilisateur = 0;
}
$essais = $essais + 1;
$_SESSION['essais'] = $essais;

if ($nombre_utilisateur < $nombre_pc) {
    header("Location: petit.php");
    
}

if ($nombre_utilisateur > $nombre_pc) {
    header("Location: grand.php");
    
}
if ($nombre_utilisateur == $nombre_pc) {
    header("Location: vrai.php");
    $_SESSION["essais_final"] = $essais;
    $_SESSION['nombre_pc'] = rand(1, 100);
    $_SESSION['essais'] = 0;
    
}
?>