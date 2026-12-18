<?php
namespace app\controllers;

use app\models\Intervention;
use app\models\Tracteur;
use app\models\ParametresSalaire;

class ControleurSalaire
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
		$interventions = (new Intervention($connexion))->interventionsParJourParTracteur($date);

		list($tauxBonus, $tauxNormal) = (new ParametresSalaire($connexion))->actifs();

		$groupes = [];
		foreach ($interventions as $ligne) {
			$cle = (int)$ligne['tracteur_id'];
			if (!isset($groupes[$cle])) {
				$groupes[$cle] = [
					'tracteur' => $ligne['immatriculation'],
					'chauffeur' => $ligne['chauffeur_nom'] . ' ' . $ligne['chauffeur_prenom'],
					'recette' => 0.0,
					'recette_min' => (float)$ligne['recette_minimum'],
				];
			}
			$groupes[$cle]['recette'] += (float)$ligne['recette'];
		}

		$salaires = [];
		foreach ($groupes as $groupe) {
			$recetteJour = $groupe['recette'];
			$recetteMin = $groupe['recette_min'];
			$taux = ($recetteJour >= $recetteMin) ? $tauxBonus : $tauxNormal;
			$salaires[] = [
				'chauffeur' => $groupe['chauffeur'],
				'tracteur' => $groupe['tracteur'],
				'recette' => $recetteJour,
				'recette_min' => $recetteMin,
				'taux' => $taux,
				'salaire' => round($recetteJour * ($taux / 100.0), 2)
			];
		}

		$message = '';
		$typeMessage = 'info';

		if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier_pourcentages'])) {
			$nouveauTauxBonus = $_POST['pourcentage_bonus'] ?? $tauxBonus;
			$nouveauTauxNormal = $_POST['pourcentage_normal'] ?? $tauxNormal;
			try {
				(new ParametresSalaire($connexion))->modifier($nouveauTauxBonus, $nouveauTauxNormal);
				$message = 'Pourcentages mis à jour.';
				$typeMessage = 'success';
				$tauxBonus = (float)$nouveauTauxBonus;
				$tauxNormal = (float)$nouveauTauxNormal;
				foreach ($salaires as &$salaire) {
					$salaire['taux'] = ($salaire['recette'] >= $salaire['recette_min']) ? $tauxBonus : $tauxNormal;
					$salaire['salaire'] = round($salaire['recette'] * ($salaire['taux'] / 100.0), 2);
				}
				unset($salaire);
			} catch (\Throwable $e) {
				$message = 'Erreur : ' . $e->getMessage();
				$typeMessage = 'danger';
			}
		}

		$this->application->afficherVue('salaire', [
			'salaires' => $salaires,
			'date' => $date,
			'tauxBonus' => $tauxBonus,
			'tauxNormal' => $tauxNormal,
			'message' => $message,
			'typeMessage' => $typeMessage,
			'page' => 'salaire'
		]);
	}
}