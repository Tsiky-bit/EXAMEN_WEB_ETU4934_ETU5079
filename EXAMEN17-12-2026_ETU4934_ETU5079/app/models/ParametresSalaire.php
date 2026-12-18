<?php
namespace app\models;

class ParametresSalaire
{
	protected $connexion;

	public function __construct($connexion)
	{
		$this->connexion = $connexion;
	}

	public function actifs()
	{
		$ligne = $this->connexion->fetchRow("SELECT pourcentage_bonus, pourcentage_normal FROM parametres_salaire WHERE date_effet <= date('now') ORDER BY date_effet DESC LIMIT 1");
		if ($ligne) {
			return [(float)$ligne['pourcentage_bonus'], (float)$ligne['pourcentage_normal']];
		}
		return [20.0, 6.0];
	}

	public function modifier($tauxBonus, $tauxNormal)
	{
		$this->connexion->executerRequete("INSERT INTO parametres_salaire (pourcentage_bonus, pourcentage_normal, date_effet) VALUES (?, ?, date('now'))", [$tauxBonus, $tauxNormal]);
		return $this->connexion->dernierIdInsertion();
	}
}