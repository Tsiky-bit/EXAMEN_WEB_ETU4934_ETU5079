# Journal de travail : ETU4934

- **Nom et prénom** : ANDRIANARIMALALA Tsiky Fifaliana
- **Numéro d'étudiant** : ETU4934
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/Tsiky-bit/EXAMEN_WEB_ETU4934_ETU5079.git
- **Binôme** : ANDRIANAVALONA Lucas Tahiry Hajaina (ETU5079)

## Journal des tâches

| Date             | Tâche                                                                                                  | Hash du commit | Jeux d'essai vérifiés (numéros)                                | Relecture croisée (qui a relu, remarque)                                                       |
| ---------------- | ------------------------------------------------------------------------------------------------------ | -------------- | -------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- |
| 2026-12-18 14:05 | Dépôt créé, premier commit « Projet de départ »                                                        | ed91675        | Page d'accueil : 10 réservations de démonstration affichées    | Lucas a relu : le kit est intact, `vendor/` et `data/` sont ignorés                            |
| 2026-12-18 14:06 | T1 : route `POST /reserver`, lecture du formulaire, enregistrement avec montant 0, message de résultat | 1edd983        | N1-09 (saisie valide acceptée, ligne visible, montant 0)       | Relu par Lucas : la date du jour vient bien du champ `date_jour`                               |
| 2026-12-18 14:07 | T2 : R1 (nom, couverts, menu) et R2 (dates, durée) dans `Validation.php` et `Dates.php`                | 3e1c06a        | N1-01 à N1-14 (14/14)                                          | Relu par Lucas : N1-11 (`2026-02-30`) refusé avec R2, N1-13 (6 jours) refusé                   |
| 2026-12-18 14:08 | T4 : jeux d'essai du niveau 1 sur le code de Lucas (R3 et R4) et réponses aux questions                | f5656c2        | N1-15 à N1-24 (10/10) ; total niveau 1 : 24/24                 | Relu par Lucas : N1-22 vérifie que la réservation annulée n'est pas comptée                    |
| 2026-12-18 14:11 | T6 : route `POST /annuler/@id` et règle R8 dans `Annulation.php`                                       | 5372b88        | N2-10 à N2-19 (10/10)                                          | Relu par Lucas : N2-14 (date du jour 2026-03-06, 5 jours → 50 %), N2-17 (écart négatif refusé) |
| 2026-12-18 14:12 | T7 : jeux d'essai du niveau 2 sur le code de Lucas (R5 à R7) et réponses aux questions                 | 8d95287 (T5)   | N2-01 à N2-09 (9/9) ; total niveau 2 : 19/19                   | Relu par Lucas : N2-05 (4 950 → 5 000) et N2-09 (467 775 → 467 800)                            |
| 2026-12-18 16:10 | T8 : journaux, étiquette niveau-2 et vérification finale                                               | ad4b018        | 47/47 cas (N1-01→N1-24, N2-01→N2-09, N2-10→N2-19, B1-01→B1-04) | Relecture croisée avec Lucas : tous les jeux d'essai passent, tag niveau-2 posé                |

## Difficultés rencontrées

- **Validation des dates.** `DateTime::createFromFormat()` peut accepter `2026-02-30` en la transformant en 2 mars. J'ai préféré découper la date avec une expression régulière puis utiliser `checkdate()` : N1-11 est refusé.
- **Nombre de couverts en texte libre.** `12,5`, `abc` ou `50abc` sont rejetés par `ctype_digit()` avant la conversion en entier ; les bornes 1 et 50 sont vérifiées après.
- **Ordre des refus.** Si on teste R2 avant R1, un nom vide accompagné d'une date fausse afficherait R2 au lieu de R1. Le route appelle toujours R1 puis R2 puis R3 puis R4.

## Apprentissages

Les cas limites (date inexistante, 50 couverts acceptés / 51 refusés, 110 + 10 = 120 accepté / 111 + 10 = 121 refusé) révèlent des erreurs que les cas ordinaires ne montrent pas. J'ai aussi compris que la validation serveur est indispensable même quand le formulaire HTML semble déjà guider la saisie.
