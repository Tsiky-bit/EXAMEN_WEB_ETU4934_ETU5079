<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use DateTimeZone;

/**
 * Outils de manipulation des dates AAAA-MM-JJ.
 * La date du jour est toujours un paramètre : on ne lit jamais l'horloge du serveur.
 */
final class Dates
{
    /** Vrai si la date est au format AAAA-MM-JJ et existe vraiment (ex. 2026-02-30 : faux). */
    public static function estValide(string $date): bool
    {
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $morceaux) !== 1) {
            return false;
        }

        return checkdate((int) $morceaux[2], (int) $morceaux[3], (int) $morceaux[1]);
    }

    /** Écart en jours entre $debut et $fin (négatif si $fin est avant $debut). */
    public static function ecart(string $debut, string $fin): int
    {
        $fuseau = new DateTimeZone('UTC');
        $dateDebut = new DateTimeImmutable($debut, $fuseau);
        $dateFin = new DateTimeImmutable($fin, $fuseau);

        return (int) $dateDebut->diff($dateFin)->format('%r%a');
    }
}
