<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Annulation;
use App\Database;
use App\Dates;
use App\Disponibilite;
use App\Prix;
use App\Validation;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Enregistre une réservation (montant 0 pour l'instant) et réaffiche la page.
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();
    $lire = static fn (string $cle): string => isset($donnees[$cle]) && is_string($donnees[$cle]) ? $donnees[$cle] : '';

    $saisie = [
        'client' => $lire('client'),
        'menu' => $lire('menu'),
        'couverts' => $lire('couverts'),
        'date_debut' => $lire('date_debut'),
        'date_fin' => $lire('date_fin'),
        'date_jour' => $lire('date_jour'),
    ];
    $dateJour = $saisie['date_jour'] !== '' ? $saisie['date_jour'] : '2026-03-02';

    // R1, R2, R3, R4 puis B1 : le premier refus s'affiche seul et rien n'est enregistré.
    $couverts = (int) trim($saisie['couverts']); // validé par R1
    $erreur = Validation::verifierR1($pdo, $saisie['client'], $saisie['couverts'], $saisie['menu']);
    if ($erreur === null) {
        $erreur = Validation::verifierR2($dateJour, $saisie['date_debut'], $saisie['date_fin']);
    }
    if ($erreur === null) {
        $erreur = Disponibilite::verifierR3($dateJour, $saisie['date_debut']);
    }
    if ($erreur === null) {
        $erreur = Disponibilite::verifierR4($pdo, $saisie['date_debut'], $saisie['date_fin'], $couverts);
    }
    if ($erreur === null) {
        $erreur = Disponibilite::verifierB1($pdo, $saisie['client'], $saisie['date_debut'], $saisie['date_fin']);
    }
    if ($erreur !== null) {
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message' => $erreur,
            'type' => 'erreur',
            'saisie' => $saisie,
            'dateJour' => $dateJour,
        ]);
        return;
    }

    // Le menu existe (R1) : on récupère son prix pour calculer le montant.
    $requetePrix = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
    $requetePrix->execute([':code' => $saisie['menu']]);
    $prixMenu = (int) $requetePrix->fetchColumn();

    $nombreJours = Dates::ecart($saisie['date_debut'], $saisie['date_fin']) + 1;
    $ecart = Dates::ecart($dateJour, $saisie['date_debut']);
    $montant = Prix::calculerMontant($couverts, $nombreJours, $prixMenu, $ecart);

    $stmt = $pdo->prepare(
        "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation, date_annulation, remboursement)
         VALUES
            (:client, :menu, :couverts, :date_debut, :date_fin, :montant, 'confirmee', :date_reservation, NULL, 0)"
    );
    $stmt->execute([
        ':client' => trim($saisie['client']),
        ':menu' => $saisie['menu'],
        ':couverts' => $couverts,
        ':date_debut' => $saisie['date_debut'],
        ':date_fin' => $saisie['date_fin'],
        ':montant' => $montant,
        ':date_reservation' => $dateJour,
    ]);

    $message = sprintf(
        'Réservation enregistrée. Montant : %s Ar.',
        number_format($montant, 0, '', ' ')
    );

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => 'succes',
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
});

// Annule une réservation existante (R8) et réaffiche la page.
Flight::route('POST /annuler/@id', function (string $id) {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();
    $lire = static fn (string $cle): string => isset($donnees[$cle]) && is_string($donnees[$cle]) ? $donnees[$cle] : '';

    $dateJour = $lire('date_jour');
    if ($dateJour === '') {
        $dateJour = '2026-03-02';
    }

    $resultat = Annulation::annuler($pdo, $id, $dateJour);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $resultat['message'],
        'type' => $resultat['ok'] ? 'succes' : 'erreur',
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();
