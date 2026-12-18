<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use DateTimeZone;
use PDO;

/**
 * R3 et R4 : délai de préparation et disponibilité de la cuisine.
 */
final class Disponibilite
{
    public const CAPACITE_JOUR = 120;

    /**
     * R3 : le premier jour doit tomber au moins 2 jours après la date du jour.
     */
    public static function verifierR3(string $dateJour, string $dateDebut): ?string
    {
        if (Dates::ecart($dateJour, $dateDebut) < 2) {
            return 'R3 : le premier jour doit être au moins 2 jours après la date du jour.';
        }

        return null;
    }

    /**
     * R4 : pour chaque jour de la période, couverts déjà réservés (statut confirmée)
     * + couverts demandés doivent être inférieurs ou égaux à 120.
     */
    public static function verifierR4(PDO $pdo, string $dateDebut, string $dateFin, int $couverts): ?string
    {
        $requete = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour
               AND date_fin >= :jour"
        );

        $duree = Dates::ecart($dateDebut, $dateFin);
        $fuseau = new DateTimeZone('UTC');
        $premierJour = new DateTimeImmutable($dateDebut, $fuseau);

        for ($i = 0; $i <= $duree; $i++) {
            $jour = $premierJour->modify("+{$i} day")->format('Y-m-d');
            $requete->execute([':jour' => $jour]);
            $dejaReserves = (int) $requete->fetchColumn();

            if ($dejaReserves + $couverts > self::CAPACITE_JOUR) {
                return "R4 : capacité insuffisante le {$jour} "
                    . "({$dejaReserves} couverts déjà réservés sur " . self::CAPACITE_JOUR . ').';
            }
        }

        return null;
    }

    /**
     * B1 : un même client ne doit pas avoir deux réservations confirmées qui se chevauchent.
     * Le nom est comparé sans tenir compte des majuscules/minuscules ni des espaces autour.
     * Contrôle effectué après R4 ; les réservations annulées ne bloquent pas.
     */
    public static function verifierB1(PDO $pdo, string $client, string $dateDebut, string $dateFin): ?string
    {
        $requete = $pdo->prepare(
            "SELECT client
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :date_fin
               AND date_fin >= :date_debut"
        );
        $requete->execute([
            ':date_fin' => $dateFin,
            ':date_debut' => $dateDebut,
        ]);

        $nom = mb_strtolower(trim($client), 'UTF-8');
        foreach ($requete->fetchAll(PDO::FETCH_COLUMN) as $clientExistant) {
            if (mb_strtolower(trim((string) $clientExistant), 'UTF-8') === $nom) {
                return 'B1 : ce client a déjà une réservation confirmée qui chevauche cette période.';
            }
        }

        return null;
    }
}
