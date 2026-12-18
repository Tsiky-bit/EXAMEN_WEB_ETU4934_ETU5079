<?php

declare(strict_types=1);

namespace App;

/**
 * R5, R6 et R7 : calcul du montant d'une réservation.
 * Tous les montants sont des entiers en Ariary (aucun flottant, aucun round()).
 */
final class Prix
{
    public const SEUIL_REMISE_REPAS = 100;

    /**
     * Ordre imposé : base → majoration express → remise → arrondi.
     *
     * @param int $couverts  nombre de couverts par jour
     * @param int $jours     nombre de jours de la réservation
     * @param int $prixMenu  prix d'un couvert pour le menu choisi
     * @param int $ecart     jours entre la date du jour et le premier jour
     */
    public static function calculerMontant(int $couverts, int $jours, int $prixMenu, int $ecart): int
    {
        $repas = $couverts * $jours;

        // R5 : prix de base, majoré de 10 % pour une préparation express (2 à 4 jours).
        $montant = $repas * $prixMenu;
        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant * 10, 100);
        }

        // R6 : remise de 10 % à partir de 100 repas (sur le montant après majoration).
        if ($repas >= self::SEUIL_REMISE_REPAS) {
            $montant -= intdiv($montant * 10, 100);
        }

        // R7 : arrondi à la centaine d'Ariary supérieure.
        return intdiv($montant + 99, 100) * 100;
    }
}
