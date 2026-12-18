<?php
namespace app\models;

class Chauffeur
{
	protected $connexion;

	public function __construct($connexion)
	{
		$this->connexion = $connexion;
	}

	public function tous()
	{
		return $this->connexion->fetchAll("SELECT * FROM chauffeurs ORDER BY nom, prenom");
	}

	public function trouver($id)
	{
		return $this->connexion->fetchRow("SELECT * FROM chauffeurs WHERE id = ?", [$id]);
	}

	public function creer(array $donnees)
	{
		$this->connexion->executerRequete("INSERT INTO chauffeurs (nom, prenom) VALUES (?, ?)", [
			$donnees['nom'],
			$donnees['prenom']
		]);
		return $this->connexion->dernierIdInsertion();
	}
}