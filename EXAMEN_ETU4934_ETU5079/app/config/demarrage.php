<?php
use app\core\Application;
use app\core\ConnexionBD;
$ds = DIRECTORY_SEPARATOR;
if (file_exists(__DIR__ . $ds . 'configuration.php') === false) {
	header('HTTP/1.1 500 Erreur interne du serveur');
	die('Fichier de configuration introuvable.');
}
$configuration = require('configuration.php');
$cheminVues = __DIR__ . $ds . '..' . $ds . 'views';
$application = new Application($cheminVues);
$connexion = new ConnexionBD('sqlite:' . $configuration['base_donnees']['chemin_fichier']);
$connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$connexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$application->setConnexion($connexion);
require('routes.php');
$application->executer();