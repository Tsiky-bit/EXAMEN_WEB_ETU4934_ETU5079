# Journal de travail : ETU5079

- **Nom et prénom** : ANDRIANAVALONA Lucas Tahiry Hajaina
- **Numéro d'étudiant** : ETU5079
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/Tsiky-bit/EXAMEN_WEB_ETU4934_ETU5079.git
- **Binôme** : ANDRIANARIMALALA Tsiky Fifaliana (ETU4934)

## Journal des tâches

| Date             | Tâche                                                                                   | Hash du commit | Jeux d'essai vérifiés (numéros)                                | Relecture croisée (qui a relu, remarque)                                                                     |
| ---------------- | --------------------------------------------------------------------------------------- | -------------- | -------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------ |
| 2026-12-18 14:05 | Clonage du dépôt, `composer install` et `php bin/init-db.php`                           | ed91675        | Page d'accueil affichée, 10 réservations                       | Tsiky a vérifié que le dépôt public se clone sans `vendor/` ni base                                          |
| 2026-12-18 14:07 | T3 : délai R3 et disponibilité R4 dans `Disponibilite.php`                              | 1584954        | N1-15 à N1-24 (10/10)                                          | Relu par Tsiky : N1-19 (121 refusé), N1-22 (annulée non comptée), N1-23 (période sur plusieurs réservations) |
| 2026-12-18 14:08 | T4 : jeux d'essai du niveau 1 sur le code de Tsiky (R1 et R2) et réponses aux questions | f5656c2        | N1-01 à N1-14 (14/14) ; total niveau 1 : 24/24                 | Relu par Tsiky : N1-11 (`2026-02-30`), N1-12 (format) et N1-13 (6 jours) refusés avec R2                     |
| 2026-12-18 14:10 | T5 : calcul du montant R5, R6 et R7 dans `Prix.php`                                     | 8d95287        | N2-01 à N2-09 (9/9)                                            | Relu par Tsiky : ordre base → majoration → remise → arrondi, N2-05 et N2-08 vérifiés                         |
| 2026-12-18 14:12 | T7 : jeux d'essai du niveau 2 sur le code de Tsiky (R8) et réponses aux questions       | 5372b88 (T6)   | N2-10 à N2-19 (10/10) ; total niveau 2 : 19/19                 | Relu par Tsiky : N2-12 (6 jours → 50 %), N2-18 (déjà annulée refusée)                                        |
| 2026-12-18 16:10 | T8 : journaux, étiquette niveau-2 et vérification finale                                | ad4b018        | 47/47 cas (N1-01→N1-24, N2-01→N2-09, N2-10→N2-19, B1-01→B1-04) | Relecture croisée avec Tsiky : tous les jeux d'essai passent, tag niveau-2 posé                              |

## Difficultés rencontrées

- **R4 et réservations annulées.** La somme SQL devait filtrer `statut = 'confirmee'` ; sans ce filtre, N1-22 (80 + 40 avec une annulation de 50 couverts) était refusé à tort.
- **Période sur plusieurs jours.** Une seule journée en dépassement suffit pour refuser : la boucle parcourt chaque jour de `date_debut` à `date_fin` et s'arrête au premier dépassement (N1-23).
- **Délai de préparation.** L'écart est calculé entre la date du jour et le premier jour : 1 jour → refusé (N1-16), 2 jours → accepté (N1-17).

## Apprentissages

Une réservation annulée ne doit jamais compter dans la disponibilité : c'est le filtre `statut = 'confirmee'` qui applique cette règle, vérifié par N1-22. J'ai aussi retenu que la date du jour est un paramètre de test et non l'horloge du serveur.
