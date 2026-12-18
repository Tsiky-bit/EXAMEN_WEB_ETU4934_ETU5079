<?php
namespace app\core;

spl_autoload_register(function ($classe) {
	$prefixe = 'app\\';
	if (strpos($classe, $prefixe) !== 0) {
		return;
	}
	$classeRelative = substr($classe, strlen($prefixe));
	$fichier = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $classeRelative) . '.php';
	if (file_exists($fichier)) {
		require $fichier;
	}
});