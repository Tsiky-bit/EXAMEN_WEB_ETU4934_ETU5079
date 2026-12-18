<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * R1 et R2 : validation des saisies et des dates d'une demande de réservation.
 */
final class Validation
{
    /**
     * R1 : nom du client (1 à 40 caractères après trim), couverts (entier 1 à 50),
     * menu existant dans la table menus. Retourne le message d'erreur ou null.
     */
    public static function verifierR1(PDO $pdo, string $client, string $couverts, string $menu): ?string
    {
        $nom = trim($client);
        $longueur = mb_strlen($nom, 'UTF-8');
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit contenir entre 1 et 40 caractères.';
        }

        $couvertsTexte = trim($couverts);
        if ($couvertsTexte === '' || !ctype_digit($couvertsTexte)) {
            return 'R1 : le nombre de couverts doit être un entier compris entre 1 et 50.';
        }
        $nombre = (int) $couvertsTexte;
        if ($nombre < 1 || $nombre > 50) {
            return 'R1 : le nombre de couverts doit être un entier compris entre 1 et 50.';
        }

        $requete = $pdo->prepare('SELECT 1 FROM menus WHERE code = :code');
        $requete->execute([':code' => $menu]);
        if ($requete->fetchColumn() === false) {
            return "R1 : le menu choisi n'existe pas.";
        }

        return null;
    }

    /**
     * R2 : les deux dates sont valides (AAAA-MM-JJ), la fin n'est pas avant le début,
     * et la durée est d'au plus 5 jours premier et dernier compris.
     */
    public static function verifierR2(string $dateJour, string $dateDebut, string $dateFin): ?string
    {
        if (!Dates::estValide($dateJour)) {
            return 'R2 : la date du jour est invalide (format attendu AAAA-MM-JJ).';
        }
        if (!Dates::estValide($dateDebut) || !Dates::estValide($dateFin)) {
            return 'R2 : les dates doivent exister et être au format AAAA-MM-JJ.';
        }
        if ($dateFin < $dateDebut) {
            return 'R2 : la date de fin ne doit pas être avant la date de début.';
        }

        $duree = Dates::ecart($dateDebut, $dateFin) + 1;
        if ($duree > 5) {
            return 'R2 : la réservation ne peut pas dépasser 5 jours.';
        }

        return null;
    }
}
