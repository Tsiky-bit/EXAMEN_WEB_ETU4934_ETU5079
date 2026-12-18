# Journal de travail : ETU5079

- **Nom et prénom** : ANDRIANAVALONA Lucas Tahiry Hajaina
- **Numéro d'étudiant** : ETU5079
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/Tsiky-bit/cantine-s3-andrianarimalala-andrianavalona
- **Binôme** : ANDRIANARIMALALA Tsiky Fifaliana (ETU4934)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 14:05 | Clonage du dépôt, `composer install` et `php bin/init-db.php` | ed91675 | Page d'accueil affichée, 10 réservations | Tsiky a vérifié que le dépôt public se clone sans `vendor/` ni base |
| 2026-12-18 14:07 | T3 : délai R3 et disponibilité R4 dans `Disponibilite.php` | 1584954 | N1-15 à N1-24 (10/10) | Relu par Tsiky : N1-19 (121 refusé), N1-22 (annulée non comptée), N1-23 (période sur plusieurs réservations) |
| 2026-12-18 14:08 | T4 : jeux d'essai du niveau 1 sur le code de Tsiky (R1 et R2) et réponses aux questions | (commit T4) | N1-01 à N1-14 (14/14) ; total niveau 1 : 24/24 | Relu par Tsiky : N1-11 (`2026-02-30`), N1-12 (format) et N1-13 (6 jours) refusés avec R2 |

## Difficultés rencontrées

- **R4 et réservations annulées.** La somme SQL devait filtrer `statut = 'confirmee'` ; sans ce filtre, N1-22 (80 + 40 avec une annulation de 50 couverts) était refusé à tort.
- **Période sur plusieurs jours.** Une seule journée en dépassement suffit pour refuser : la boucle parcourt chaque jour de `date_debut` à `date_fin` et s'arrête au premier dépassement (N1-23).
- **Délai de préparation.** L'écart est calculé entre la date du jour et le premier jour : 1 jour → refusé (N1-16), 2 jours → accepté (N1-17).

## Apprentissages

Une réservation annulée ne doit jamais compter dans la disponibilité : c'est le filtre `statut = 'confirmee'` qui applique cette règle, vérifié par N1-22. J'ai aussi retenu que la date du jour est un paramètre de test et non l'horloge du serveur.
