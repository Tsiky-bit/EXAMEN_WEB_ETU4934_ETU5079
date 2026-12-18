# Journal IA : ETU5079

- **Nom et prénom** : ANDRIANAVALONA Lucas Tahiry Hajaina
- **Numéro d'étudiant** : ETU5079

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 14:07 | OpenCode (agent IA, DeepSeek V4.1 Flash) | Implémenter R3 et R4 dans `Disponibilite.php` (T3) | **Gardée après vérification.** R3 : écart ≥ 2 jours. R4 : boucle sur chaque jour, somme `COALESCE(SUM(couverts), 0)` filtrée sur `statut = 'confirmee'`. | N1-15 à N1-24 : 10/10, dont N1-22 (annulée ignorée) et N1-23 (période multi-jours) | 1584954 |
| 2 | 2026-12-18 14:08 | OpenCode (agent IA, DeepSeek V4.1 Flash) | Tester le code R1/R2 de Tsiky (T4) et rédiger les réponses aux questions du niveau 1 | **Gardée après vérification.** Aucun changement du code R1/R2 ; réponses relues contre `Validation.php`. | N1-01 à N1-14 : 14/14 ; total 24/24 | 3e1c06a (T2) |

## Bilan personnel

- **Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :** une première idée de requête R4 sans filtre sur le statut aurait compté les réservations annulées ; le cas limite N1-22 (80 + 40 = 120 avec une annulation de 50 couverts) a permis de vérifier que le filtre `statut = 'confirmee'` est bien présent.
- **Une partie de mon code que je sais expliquer sans l'aide de l'IA :** R3 et R4 : l'écart entre la date du jour et le premier jour doit être ≥ 2, et chaque jour de la période doit laisser au plus 120 couverts confirmés au total.
