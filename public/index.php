<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Disponibilite;
use App\Validation;
use Flight;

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

    // R1, R2, R3 puis R4 : le premier refus s'affiche seul et rien n'est enregistré.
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

    $stmt = $pdo->prepare(
        "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation, date_annulation, remboursement)
         VALUES
            (:client, :menu, :couverts, :date_debut, :date_fin, 0, 'confirmee', :date_reservation, NULL, 0)"
    );
    $stmt->execute([
        ':client' => trim($saisie['client']),
        ':menu' => $saisie['menu'],
        ':couverts' => $couverts,
        ':date_debut' => $saisie['date_debut'],
        ':date_fin' => $saisie['date_fin'],
        ':date_reservation' => $dateJour,
    ]);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => 'Réservation enregistrée. Montant : 0 Ar.',
        'type' => 'succes',
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();
