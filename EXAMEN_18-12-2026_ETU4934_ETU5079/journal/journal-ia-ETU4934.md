# Journal IA : ETU4934

- **Nom et prénom** : ANDRIANARIMALALA Tsiky Fifaliana
- **Numéro d'étudiant** : ETU4934

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 14:06 | OpenCode (agent IA, DeepSeek V4.1 Flash) | Implémenter la route `POST /reserver` (T1) : lecture du formulaire, enregistrement avec montant 0, message de résultat | **Gardée après vérification.** Route et `INSERT` préparé avec `statut = 'confirmee'` et `date_reservation = date_jour`. | N1-09 : réservation acceptée, ligne visible dans la liste, montant 0 ; `php -l` sans erreur | 1edd983 |
| 2 | 2026-12-18 14:07 | OpenCode (agent IA, DeepSeek V4.1 Flash) | Écrire R1 et R2 (T2) ainsi que les helpers `Dates` et `Validation` | **Gardée après vérification.** Nom (trim + `mb_strlen` 1–40), couverts (`ctype_digit` + 1–50), menu (SELECT préparé), dates (`checkdate`), ordre et durée ≤ 5 jours. | N1-01 à N1-14 : 14/14 ; N1-11 (`2026-02-30`) bien refusé | 3e1c06a |
| 3 | 2026-12-18 14:08 | OpenCode (agent IA, DeepSeek V4.1 Flash) | Tester le code R3/R4 de Lucas (T4) et rédiger les réponses aux questions du niveau 1 | **Gardée après vérification.** Aucun changement du code R3/R4 ; réponses relues contre le code de `Disponibilite.php`. | N1-15 à N1-24 : 10/10 ; total 24/24 | 1584954 (T3) |
| 4 | 2026-12-18 14:11 | OpenCode (agent IA, DeepSeek V4.1 Flash) | Implémenter la route `POST /annuler/@id` et R8 dans `Annulation.php` (T6) | **Gardée après vérification.** Paliers 100 % / 50 % / 0 %, refus si écart négatif, réservation inconnue ou déjà annulée ; `UPDATE` sans suppression, montant d'origine conservé. | N2-10 à N2-19 : 10/10, dont N2-14 (date du jour 2026-03-06) et N2-17 (refus) | 5372b88 |
| 5 | 2026-12-18 14:12 | OpenCode (agent IA, DeepSeek V4.1 Flash) | Tester le calcul du prix de Lucas (T5) et rédiger les réponses aux questions du niveau 2 | **Gardée après vérification.** Aucun changement de `Prix.php` ; calcul refait à la main pour N2-05, N2-08 et N2-09. | N2-01 à N2-09 : 9/9 ; total niveau 2 : 19/19 | 8d95287 (T5) |
| 6 | 2026-12-18 16:10 | OpenCode (agent IA, DeepSeek V4.1 Flash) | Aide à la correction du code, aux structures et aux ajouts complexes (bonus B1, relecture croisée, mise en forme) | **Gardée après vérification.** L'IA a aidé à corriger et structurer le code ; chaque modification a été relue, testée sur les 47 cas et comprise par l'étudiant. | 47/47 cas réussis ; `php -l` sans erreur sur tous les fichiers | ad4b018 (B1) |

## Bilan personnel

- **Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :** la validation naïve avec `DateTime::createFromFormat()` seul aurait accepté `2026-02-30` (transformé en 2 mars). Le jeu d'essai N1-11 l'a montré ; la solution a été rejetée et remplacée par `checkdate()`.
- **Une partie de mon code que je sais expliquer sans l'aide de l'IA :** la validation R2 et l'ordre des contrôles : R1 puis R2 puis R3 puis R4, avec arrêt au premier refus et réaffichage de la page sans enregistrement.
