<?php
$application->ajouterRoute('GET', '/', 'ControleurSaisie@afficher');
$application->ajouterRoute('POST', '/', 'ControleurSaisie@afficher');
$application->ajouterRoute('GET', '/liste', 'ControleurListe@afficher');
$application->ajouterRoute('GET', '/salaire', 'ControleurSalaire@afficher');
$application->ajouterRoute('POST', '/salaire', 'ControleurSalaire@afficher');