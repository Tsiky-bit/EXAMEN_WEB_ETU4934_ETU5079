<?php
date_default_timezone_set('UTC');
error_reporting(E_ALL);
if (function_exists('mb_internal_encoding') === true) {
	mb_internal_encoding('UTF-8');
}
if (function_exists('setlocale') === true) {
	setlocale(LC_ALL, 'fr_FR.UTF-8');
}
return [
	'base_donnees' => [
		'chemin_fichier' => __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'cooperative.sqlite',
	],
];