<?php
namespace app\controllers;

use app\models\Intervention;

class ControleurListe
{
	protected $application;

	public function __construct($application)
	{
		$this->application = $application;
	}

	public function afficher()
	{
		$connexion = $this->application->connexion();
		$date = $_GET['date'] ?? date('Y-m-d');
		$interventions = (new Intervention($connexion))->parJour($date);

		$totaux = ['hectares' => 0.0, 'recette' => 0.0, 'gasoil' => 0.0];
		foreach ($interventions as $ligne) {
			$totaux['hectares'] += (float)$ligne['parcelle_hectares'];
			$totaux['recette'] += (float)$ligne['recette'];
			$totaux['gasoil'] += (float)$ligne['gasoil'];
		}

		$this->application->afficherVue('liste', [
			'interventions' => $interventions,
			'date' => $date,
			'totaux' => $totaux,
			'page' => 'liste'
		]);
	}
}