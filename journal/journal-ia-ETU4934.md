# Journal IA : ETU4934

- **Nom et prénom** : ANDRIANARIMALALA Tsiky Fifaliana
- **Numéro d'étudiant** : ETU4934

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 14:06 | OpenCode (agent IA, DeepSeek V4.1 Flash) | Implémenter la route `POST /reserver` (T1) : lecture du formulaire, enregistrement avec montant 0, message de résultat | **Gardée après vérification.** Route et `INSERT` préparé avec `statut = 'confirmee'` et `date_reservation = date_jour`. | N1-09 : réservation acceptée, ligne visible dans la liste, montant 0 ; `php -l` sans erreur | 1edd983 |
| 2 | 2026-12-18 14:07 | OpenCode (agent IA, DeepSeek V4.1 Flash) | Écrire R1 et R2 (T2) ainsi que les helpers `Dates` et `Validation` | **Gardée après vérification.** Nom (trim + `mb_strlen` 1–40), couverts (`ctype_digit` + 1–50), menu (SELECT préparé), dates (`checkdate`), ordre et durée ≤ 5 jours. | N1-01 à N1-14 : 14/14 ; N1-11 (`2026-02-30`) bien refusé | 3e1c06a |
| 3 | 2026-12-18 14:08 | OpenCode (agent IA, DeepSeek V4.1 Flash) | Tester le code R3/R4 de Lucas (T4) et rédiger les réponses aux questions du niveau 1 | **Gardée après vérification.** Aucun changement du code R3/R4 ; réponses relues contre le code de `Disponibilite.php`. | N1-15 à N1-24 : 10/10 ; total 24/24 | 1584954 (T3) |

## Bilan personnel

- **Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :** la validation naïve avec `DateTime::createFromFormat()` seul aurait accepté `2026-02-30` (transformé en 2 mars). Le jeu d'essai N1-11 l'a montré ; la solution a été rejetée et remplacée par `checkdate()`.
- **Une partie de mon code que je sais expliquer sans l'aide de l'IA :** la validation R2 et l'ordre des contrôles : R1 puis R2 puis R3 puis R4, avec arrêt au premier refus et réaffichage de la page sans enregistrement.
