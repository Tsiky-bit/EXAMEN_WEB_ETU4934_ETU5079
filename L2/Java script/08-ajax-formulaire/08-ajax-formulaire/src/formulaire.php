<?php
session_start();
$name = $_POST['anarana'];
// echo $name;
$_SESSION['name'] = $name;

$conn = new mysqli("localhost", "root", "", "formulaire");

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$sql = "INSERT INTO utilisatuers (nom) VALUES ('$name')";

if ($conn->query($sql) === TRUE) {
    echo "Enregistré dans la base !";
} else {
    echo "Erreur : " . $conn->error;
}

$conn->close();
