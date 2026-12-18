<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * R8 : annulation d'une réservation avec remboursement selon le temps restant.
 */
final class Annulation
{
    /**
     * Pourcentage de remboursement selon l'écart (en jours) avant le début.
     * Retourne null si l'annulation est refusée (réservation déjà commencée).
     */
    public static function pourcentage(int $ecart): ?int
    {
        if ($ecart < 0) {
            return null;
        }
        if ($ecart >= 7) {
            return 100;
        }
        if ($ecart >= 3) {
            return 50;
        }

        return 0;
    }

    /**
     * Applique R8 à la réservation $id pour la date du jour $dateJour.
     * Retourne ['ok' => bool, 'message' => string].
     */
    public static function annuler(PDO $pdo, string $id, string $dateJour): array
    {
        if (!Dates::estValide($dateJour)) {
            return ['ok' => false, 'message' => 'R8 : la date du jour est invalide (format attendu AAAA-MM-JJ).'];
        }
        if (!ctype_digit($id)) {
            return ['ok' => false, 'message' => 'R8 : réservation inconnue.'];
        }

        $requete = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $requete->execute([':id' => (int) $id]);
        $reservation = $requete->fetch();

        if ($reservation === false) {
            return ['ok' => false, 'message' => 'R8 : réservation inconnue.'];
        }
        if ($reservation['statut'] === 'annulee') {
            return ['ok' => false, 'message' => 'R8 : cette réservation est déjà annulée.'];
        }

        $ecart = Dates::ecart($dateJour, (string) $reservation['date_debut']);
        $pourcentage = self::pourcentage($ecart);
        if ($pourcentage === null) {
            return ['ok' => false, 'message' => 'R8 : annulation refusée, la réservation a déjà commencé.'];
        }

        $montant = (int) $reservation['montant'];
        $remboursement = intdiv($montant * $pourcentage, 100);

        $miseAJour = $pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :date_annulation, remboursement = :remboursement
             WHERE id = :id"
        );
        $miseAJour->execute([
            ':date_annulation' => $dateJour,
            ':remboursement' => $remboursement,
            ':id' => (int) $id,
        ]);

        $message = sprintf(
            'Réservation n° %d annulée. Remboursement : %s Ar (%d %%).',
            (int) $reservation['id'],
            number_format($remboursement, 0, '', ' '),
            $pourcentage
        );

        return ['ok' => true, 'message' => $message];
    }
}
