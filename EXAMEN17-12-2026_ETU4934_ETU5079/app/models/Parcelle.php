<?php
namespace app\models;

class Parcelle
{
	protected $connexion;

	public function __construct($connexion)
	{
		$this->connexion = $connexion;
	}

	public function tous()
	{
		return $this->connexion->fetchAll("SELECT * FROM parcelles ORDER BY nom");
	}

	public function trouver($id)
	{
		return $this->connexion->fetchRow("SELECT * FROM parcelles WHERE id = ?", [$id]);
	}

	public function creer(array $donnees)
	{
		$this->connexion->executerRequete("INSERT INTO parcelles (nom, hectares) VALUES (?, ?)", [
			$donnees['nom'],
			$donnees['hectares']
		]);
		return $this->connexion->dernierIdInsertion();
	}
}