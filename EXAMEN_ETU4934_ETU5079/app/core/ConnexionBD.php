<?php
namespace app\core;

class ConnexionBD extends \PDO
{
	public function fetchAll($requete, $params = [])
	{
		if (empty($params)) {
			return $this->query($requete)->fetchAll();
		}
		$statement = $this->prepare($requete);
		$statement->execute($params);
		return $statement->fetchAll();
	}

	public function fetchRow($requete, $params = [])
	{
		if (empty($params)) {
			return $this->query($requete)->fetch();
		}
		$statement = $this->prepare($requete);
		$statement->execute($params);
		return $statement->fetch();
	}

	public function executerRequete($requete, $params = [])
	{
		$statement = $this->prepare($requete);
		return $statement->execute($params);
	}

	public function dernierIdInsertion($seqname = NULL)
	{
		return parent::lastInsertId($seqname);
	}
}