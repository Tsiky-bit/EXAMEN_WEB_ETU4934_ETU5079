<?php
namespace app\models;

class Intervention
{
	protected $connexion;

	public function __construct($connexion)
	{
		$this->connexion = $connexion;
	}

	public function creer(array $donnees)
	{
		$this->connexion->executerRequete("INSERT INTO interventions (tracteur_id, chauffeur_id, parcelle_id, date_debut, heure_debut, date_fin, heure_fin, recette, gasoil) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)", [
			$donnees['tracteur_id'],
			$donnees['chauffeur_id'],
			$donnees['parcelle_id'],
			$donnees['date_debut'],
			$donnees['heure_debut'],
			$donnees['date_fin'],
			$donnees['heure_fin'],
			$donnees['recette'],
			$donnees['gasoil']
		]);
		return $this->connexion->dernierIdInsertion();
	}

	public function parJour($date)
	{
		return $this->connexion->fetchAll("SELECT i.*, t.immatriculation, t.marque, t.modele, t.recette_minimum, c.nom AS chauffeur_nom, c.prenom AS chauffeur_prenom, p.nom AS parcelle_nom, p.hectares AS parcelle_hectares FROM interventions i JOIN tracteurs t ON i.tracteur_id = t.id JOIN chauffeurs c ON i.chauffeur_id = c.id JOIN parcelles p ON i.parcelle_id = p.id WHERE i.date_debut = ? ORDER BY t.immatriculation", [$date]);
	}

	public function toutes($date = null)
	{
		if ($date) {
			return $this->connexion->fetchAll("SELECT i.*, t.immatriculation, t.marque, t.modele, t.recette_minimum, c.nom AS chauffeur_nom, c.prenom AS chauffeur_prenom, p.nom AS parcelle_nom, p.hectares AS parcelle_hectares FROM interventions i JOIN tracteurs t ON i.tracteur_id = t.id JOIN chauffeurs c ON i.chauffeur_id = c.id JOIN parcelles p ON i.parcelle_id = p.id WHERE i.date_debut = ? ORDER BY i.date_debut DESC, t.immatriculation", [$date]);
		}
		return $this->connexion->fetchAll("SELECT i.*, t.immatriculation, t.marque, t.modele, t.recette_minimum, c.nom AS chauffeur_nom, c.prenom AS chauffeur_prenom, p.nom AS parcelle_nom, p.hectares AS parcelle_hectares FROM interventions i JOIN tracteurs t ON i.tracteur_id = t.id JOIN chauffeurs c ON i.chauffeur_id = c.id JOIN parcelles p ON i.parcelle_id = p.id ORDER BY i.date_debut DESC, t.immatriculation");
	}

	public function beneficeParTracteur()
	{
		return $this->connexion->fetchAll("SELECT t.immatriculation, SUM(i.recette - i.gasoil) AS benefice_total FROM interventions i JOIN tracteurs t ON i.tracteur_id = t.id GROUP BY t.id ORDER BY benefice_total DESC");
	}

	public function beneficeParJour()
	{
		return $this->connexion->fetchAll("SELECT i.date_debut, SUM(i.recette - i.gasoil) AS benefice_jour FROM interventions i GROUP BY i.date_debut ORDER BY i.date_debut");
	}

	public function recetteJournalierParTracteur($date, $tracteurId)
	{
		$ligne = $this->connexion->fetchRow("SELECT SUM(i.recette) AS total_recette FROM interventions i WHERE i.date_debut = ? AND i.tracteur_id = ?", [$date, $tracteurId]);
		return $ligne ? (float)$ligne['total_recette'] : 0.0;
	}

	public function interventionsParJourParTracteur($date)
	{
		return $this->connexion->fetchAll("SELECT i.*, t.immatriculation, t.marque, t.modele, t.recette_minimum, c.nom AS chauffeur_nom, c.prenom AS chauffeur_prenom FROM interventions i JOIN tracteurs t ON i.tracteur_id = t.id JOIN chauffeurs c ON i.chauffeur_id = c.id WHERE i.date_debut = ? ORDER BY t.immatriculation, c.nom", [$date]);
	}
}