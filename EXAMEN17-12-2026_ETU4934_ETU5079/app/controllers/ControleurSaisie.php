<?php
namespace app\controllers;

use app\models\Tracteur;
use app\models\Chauffeur;
use app\models\Parcelle;
use app\models\Intervention;

class ControleurSaisie
{
	protected $application;

	public function __construct($application)
	{
		$this->application = $application;
	}

	public function afficher()
	{
		$connexion = $this->application->connexion();
		$tracteurs = (new Tracteur($connexion))->tous();
		$chauffeurs = (new Chauffeur($connexion))->tous();
		$parcelles = (new Parcelle($connexion))->tous();
		$message = '';
		$typeMessage = 'info';

		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$donnees = [
				'tracteur_id'   => $_POST['tracteur_id'] ?? null,
				'chauffeur_id'  => $_POST['chauffeur_id'] ?? null,
				'parcelle_id'   => $_POST['parcelle_id'] ?? null,
				'date_debut'    => $_POST['date_debut'] ?? null,
				'heure_debut'   => $_POST['heure_debut'] ?? null,
				'date_fin'      => $_POST['date_fin'] ?? null,
				'heure_fin'     => $_POST['heure_fin'] ?? null,
				'recette'       => $_POST['recette'] ?? 0,
				'gasoil'        => $_POST['gasoil'] ?? 0,
			];

			if ($donnees['tracteur_id'] && $donnees['chauffeur_id'] && $donnees['parcelle_id'] && $donnees['date_debut']) {
				$tracteur = new Tracteur($connexion);
				if ($tracteur->estEnPanne((int)$donnees['tracteur_id'], $donnees['date_debut'])) {
					$message = 'Ce tracteur est en panne à cette date.';
					$typeMessage = 'danger';
				} else {
					try {
						(new Intervention($connexion))->creer($donnees);
						$message = 'Intervention enregistrée.';
						$typeMessage = 'success';
					} catch (\Throwable $e) {
						$message = 'Erreur : ' . $e->getMessage();
						$typeMessage = 'danger';
					}
				}
			} else {
				$message = 'Veuillez remplir tous les champs obligatoires.';
				$typeMessage = 'warning';
			}
		}

		$this->application->afficherVue('saisie', [
			'tracteurs' => $tracteurs,
			'chauffeurs' => $chauffeurs,
			'parcelles' => $parcelles,
			'message' => $message,
			'typeMessage' => $typeMessage,
			'page' => 'saisie'
		]);
	}
}