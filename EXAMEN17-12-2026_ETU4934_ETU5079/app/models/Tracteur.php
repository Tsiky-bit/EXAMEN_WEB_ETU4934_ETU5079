<?php
namespace app\models;

class Tracteur
{
	protected $connexion;

	public function __construct($connexion)
	{
		$this->connexion = $connexion;
	}

	public function tous()
	{
		return $this->connexion->fetchAll("SELECT * FROM tracteurs ORDER BY immatriculation");
	}

	public function trouver($id)
	{
		return $this->connexion->fetchRow("SELECT * FROM tracteurs WHERE id = ?", [$id]);
	}

	public function creer(array $donnees)
	{
		$this->connexion->executerRequete("INSERT INTO tracteurs (immatriculation, marque, modele, recette_minimum) VALUES (?, ?, ?, ?)", [
			$donnees['immatriculation'],
			$donnees['marque'],
			$donnees['modele'],
			$donnees['recette_minimum']
		]);
		return $this->connexion->dernierIdInsertion();
	}

	public function estEnPanne($tracteurId, $date)
	{
		$ligne = $this->connexion->fetchRow("SELECT COUNT(*) AS nb FROM pannes WHERE tracteur_id = ? AND date_debut <= ? AND (date_fin IS NULL OR date_fin >= ?)", [$tracteurId, $date, $date]);
		return (int)$ligne['nb'] > 0;
	}

	public function disponibles($date)
	{
		return $this->connexion->fetchAll("SELECT t.* FROM tracteurs t WHERE t.id NOT IN (SELECT p.tracteur_id FROM pannes p WHERE p.date_debut <= ? AND (p.date_fin IS NULL OR p.date_fin >= ?)) ORDER BY t.immatriculation", [$date, $date]);
	}

	public function recetteMinimum($tracteurId)
	{
		$ligne = $this->connexion->fetchRow("SELECT recette_minimum FROM tracteurs WHERE id = ?", [$tracteurId]);
		return $ligne ? (float)$ligne['recette_minimum'] : 0.0;
	}
}