# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | ANDRIANARIMALALA Tsiky Fifaliana | ETU4934 | Tsiky-bit |
| Étudiant B | ANDRIANAVALONA Lucas Tahiry Hajaina | ETU5079 | Lucas-tahiry |

Adresse du dépôt public : https://github.com/Tsiky-bit/cantine-s3-andrianarimalala-andrianavalona

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

Les règles sont réparties par thème dans `src/` : `Validation.php` (R1 et R2), `Disponibilite.php` (R3, R4 puis B1), `Prix.php` (R5, R6 et R7), `Annulation.php` (R8) et `Dates.php` (outils de dates AAAA-MM-JJ). `public/index.php` enchaîne les contrôles dans l'ordre R1 → R2 → R3 → R4 (puis B1) et s'arrête au premier refus, sans rien enregistrer.

Les choix importants :

- la date du jour vient toujours du champ `date_jour` du formulaire, jamais de l'horloge du serveur (`date()`, `time()`, `new DateTime()` sans argument sont absents) ;
- les montants sont des entiers en Ariary : pourcentages et arrondi à la centaine supérieure avec `intdiv()`, sans flottants ni `round()` ;
- toutes les requêtes SQL sont préparées (`prepare` + `execute`) ;
- une annulation modifie `statut`, `date_annulation` et `remboursement` sans supprimer la ligne ; les réservations annulées sont exclues partout (`statut = 'confirmee'` dans R4 et B1) ;
- les erreurs commencent par le numéro de la règle et la page est réaffichée avec `Flight::render('accueil', ...)`.

---

## Réponses aux questions de réflexion

### Niveau 1

1. **Pourquoi ne pas compter seulement sur les contrôles du navigateur ?** Les contrôles HTML/JavaScript s'exécutent côté client : n'importe qui peut modifier la page ou envoyer directement une requête HTTP (par exemple avec `curl`) en contournant le formulaire. Les champs du formulaire sont d'ailleurs en texte libre. Le serveur doit donc toujours revalider toutes les données avant de les enregistrer.
2. **Où les réservations annulées sont-elles exclues pour R4 ? Que verrait Mme Hanta sinon ?** Dans `Disponibilite::verifierR4()`, la requête qui somme les couverts déjà réservés filtre `WHERE statut = 'confirmee'` (et `verifierB1()` fait de même). Si on l'oubliait, les places libérées par une annulation resteraient comptées : Mme Hanta refuserait à tort des demandes qui tiennent dans la capacité de 120 (par exemple N1-22 : la réservation n° 4 annulée de 50 couverts le 10 mars ne doit pas bloquer 80 + 40 = 120).
3. **Pourquoi vérifier les règles dans un ordre fixe ?** Pour que le premier refus affiché soit toujours le même et pour ne pas évaluer une règle sur des données invalides. Exemple : un nom vide avec la date `2026-02-30` viole R1 et R2 à la fois ; comme R1 est contrôlée en premier, la page affiche « R1 : ... » et non R2.

### Niveau 2

1. 
2. 
3. 
