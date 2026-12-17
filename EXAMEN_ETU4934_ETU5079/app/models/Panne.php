<?php
namespace app\models;

class Panne
{
	protected $connexion;

	public function __construct($connexion)
	{
		$this->connexion = $connexion;
	}

	public function creer(array $donnees)
	{
		$this->connexion->executerRequete("INSERT INTO pannes (tracteur_id, date_debut, date_fin, motif) VALUES (?, ?, ?, ?)", [
			$donnees['tracteur_id'],
			$donnees['date_debut'],
			isset($donnees['date_fin']) ? $donnees['date_fin'] : null,
			isset($donnees['motif']) ? $donnees['motif'] : null
		]);
		return $this->connexion->dernierIdInsertion();
	}

	public function toutes()
	{
		return $this->connexion->fetchAll("SELECT p.*, t.immatriculation FROM pannes p JOIN tracteurs t ON p.tracteur_id = t.id ORDER BY p.date_debut DESC");
	}
}