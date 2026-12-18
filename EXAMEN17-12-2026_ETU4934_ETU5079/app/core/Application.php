<?php
namespace app\core;

class Application
{
	protected $connexion;
	protected $cheminVues;
	protected $routes = [];

	public function __construct($cheminVues)
	{
		$this->cheminVues = $cheminVues;
	}

	public function setConnexion($connexion)
	{
		$this->connexion = $connexion;
	}

	public function connexion()
	{
		return $this->connexion;
	}

	public function definir($cle, $valeur)
	{
		$this->$cle = $valeur;
	}

	public function obtenir($cle)
	{
		return isset($this->$cle) ? $this->$cle : null;
	}

	public function afficherVue($vue, $donnees = [])
	{
		extract($donnees);
		$fichier = $this->cheminVues . DIRECTORY_SEPARATOR . $vue . '.php';
		if (file_exists($fichier)) {
			require $fichier;
		} else {
			echo 'Vue introuvable : ' . $vue;
		}
	}

	public function json($donnees, $code = 200, $pretty = false, $enc = 'utf-8', $options = 0)
	{
		header('Content-Type: application/json; charset=' . $enc);
		http_response_code($code);
		echo $pretty ? json_encode($donnees, $options | JSON_PRETTY_PRINT) : json_encode($donnees);
	}

	public function arreter($code, $message)
	{
		http_response_code($code);
		die($message);
	}

	public function ajouterRoute($methode, $chemin, $gestionnaire)
	{
		$this->routes[$methode][$chemin] = $gestionnaire;
	}

	public function executer()
	{
		$methode = $_SERVER['REQUEST_METHOD'];
		$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
		if ($uri === '' || $uri === '/') {
			$uri = '/';
		}
		$gestionnaire = isset($this->routes[$methode][$uri]) ? $this->routes[$methode][$uri] : null;
		if ($gestionnaire === null) {
			http_response_code(404);
			echo '<h1>404 Introuvable</h1>';
			return;
		}
		list($controleur, $action) = explode('@', $gestionnaire, 2);
		$controleur = 'app\\controllers\\' . $controleur;
		if (!class_exists($controleur)) {
			http_response_code(500);
			echo '<h1>500 Controleur introuvable</h1>';
			return;
		}
		$instance = new $controleur($this);
		if (!method_exists($instance, $action)) {
			http_response_code(500);
			echo '<h1>500 Action introuvable</h1>';
			return;
		}
		$instance->$action();
	}
}