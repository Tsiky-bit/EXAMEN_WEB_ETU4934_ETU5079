<?php
$ds = DIRECTORY_SEPARATOR;
$requeteSql = file_get_contents(__DIR__ . $ds . 'sql' . $ds . 'schema.sql');
$connexion = new PDO('sqlite:' . __DIR__ . $ds . 'database' . $ds . 'cooperative.sqlite');
$connexion->exec($requeteSql);
echo "Base de données initialisée.\n";