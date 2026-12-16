# Journal de travail – Coopérative de tracteurs

Ce fichier rend compte du travail fait pour l'examen.

---

## 1. Groupe

| Champ | Valeur |
|-------|--------|
| Promotion | DSP6 |
| Groupe | 4934-5079 |
| Lien Git | |
| Base de données | SQLite |
| Début | 9h03 |
| Fin | 12h15 |

### Membres

| Nom | Numéro | Email | Git |
|-----|--------|-------|-----|
| ANDRIANARIMALALA Tsiky | ETU4934 | kodiakmkzi@gmail.com | Tsiky-bit |
| ANDRIANAVALONA Lucas | ETU5079 | lucas.tahiry04@gmail.com | Lucas-tahiry |

---

## 2. Répartition du travail

| Étape | Qui | Début | Fin | Fini ? |
|-------|-----|-------|-----|--------|
| 1. Base de données | E2 | 8h35 | 9h38 | Oui |
| 2. Requêtes SQL | E2 | 9h40 | 9h55 | Oui |
| 3. Pannes | E1 | 10h00 | 10h20 | Oui |
| 4. Salaire | E1 | 10h25 | 11h00 | Oui |
| 5. Site web (3 pages) | E1 + E2 | 11h05 | 12h10 | Oui |

### Commits

| Heure | Qui | Message | Étape |
|-------|-----|---------|-------|
| 10h01 | Tsiky | Test | Étape 1 |
| 11h00 | Tsiiky | readMe| Étape 1 |


---

## 3. Base de données

### 3.1 Les tables

| Table | À quoi elle sert | Colonnes |
|-------|------------------|----------|
| tracteurs | Les tracteurs | id, immatriculation, marque, modele, recette_minimum |
| chauffeurs | Les chauffeurs | id, nom, prenom |
| parcelles | Les champs des clients | id, nom, superficie |
| interventions | Le travail fait | id, tracteur_id, chauffeur_id, parcelle_id, date, heure, recette, gasoil |
| pannes | Les tracteurs en panne | id, tracteur_id, date_debut, date_fin, motif |
| parametres_salaire | Pourcentages de salaire | id, pourcentage_bonus, pourcentage_normal, date_effet |

### 3.2 Schéma

```
TRACTEURS  id, immatriculation, marque, modele, recette_minimum
CHAUFFEURS id, nom, prenom
PARCELLES id, nom, superficie
INTERVENTIONS id, tracteur_id, chauffeur_id, parcelle_id, date, recette, gasoil
PANNES id, tracteur_id, date_debut, date_fin, motif
PARAMETRES_SALAIRE id, pourcentage_bonus, pourcentage_normal, date_effet
```

### 3.3 Choix

- **Chauffeur et tracteur pour une journée** : dans la table `interventions`, on met l'id du tracteur et l'id du chauffeur avec la date.
- **Panne** : dans la table `pannes`, on met une date de début et une date de fin. Si date_fin est vide, la panne continue.
- **Recette minimum par tracteur** : dans la table `tracteurs`, colonne `recette_minimum`.
- **Pourcentages de salaire** : dans la table `parametres_salaire`, avec une date pour garder l'ancien prix.

### 3.4 Données de test

Fichier : `sql/schema.sql`

Nous avons mis :
- 3 tracteurs
- 3 chauffeurs
- 4 parcelles
- 12 interventions sur 3 jours
- 2 pannes

---

## 4. Requêtes SQL

### 4.1 Liste par jour (hectares, recette, gasoil)

```sql
SELECT date, tracteur, chauffeur, hectares, recette, gasoil
FROM interventions
WHERE date = '2026-11-01';
```

Résultat :
```
2026-11-01 | TR-001 | Rakoto Jean | 13.00 | 950.00 | 140.00
2026-11-01 | TR-002 | Rabe Mbola | 13.50 | 1280.00 | 160.00
```

Pas de difficulté.

### 4.2 Bénéfice par tracteur (recette - gasoil)

```sql
SELECT tracteur, SUM(recette - gasoil)
FROM interventions
GROUP BY tracteur;
```

Résultat :
```
TR-002 | 1425.00
TR-001 | 1235.00
TR-003 | 635.00
```

### 4.3 Bénéfice par jour

```sql
SELECT date, SUM(recette - gasoil)
FROM interventions
GROUP BY date;
```

Résultat :
```
2026-11-01 | 1680.00
2026-11-02 | 1315.00
2026-11-03 | 1020.00
```

---

## 5. Pannes

### Tracteurs disponibles à une date

| Date testée | Tracteurs disponibles | Résultat | Bon ? |
|-------------|----------------------|----------|-------|
| 2026-11-02 | TR-001, TR-003 | TR-001, TR-003 | Oui |
| 2026-11-01 | TR-001, TR-002, TR-003 | TR-001, TR-002, TR-003 | Oui |
| 2026-11-04 | TR-001, TR-002 | TR-001, TR-002 | Oui |

```sql
SELECT * FROM tracteurs
WHERE id NOT IN (SELECT tracteur_id FROM pannes
                 WHERE date_debut <= date_test
                 AND (date_fin IS NULL OR date_fin >= date_test));
```

---

## 6. Salaire des chauffeurs

**Règle** : 20 % si recette >= recette minimum, sinon 6 %.

### Salaire journalier

```sql
SELECT chauffeur, tracteur, recette, recette_minimum,
       CASE WHEN recette >= recette_minimum THEN recette * 0.20
            ELSE recette * 0.06
       END as salaire
FROM interventions
WHERE date = '2026-11-01';
```

Résultat :
```
2026-11-01 | Rakoto Jean | TR-001 | 950.00 | 500.00 | 190.00
2026-11-01 | Rabe Mbola | TR-002 | 1280.00 | 600.00 | 256.00
```

### Modifier les pourcentages

On ajoute une nouvelle ligne dans `parametres_salaire` avec la date d'aujourd'hui. Les anciennes lignes restent, donc les vieux salaires ne changent pas.

```sql
CREATE TABLE parametres_salaire (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    pourcentage_bonus REAL DEFAULT 20.0,
    pourcentage_normal REAL DEFAULT 6.0,
    date_effet TEXT DEFAULT (date('now'))
);
```

Test :
| Chauffeur | Jour | Avant | Après | Même pour l'ancien ? |
|-----------|------|-------|-------|---------------------|
| Rakoto Jean | 2026-11-01 | 190.00 | 190.00 | Oui |
| Rabe Mbola | 2026-11-01 | 256.00 | 256.00 | Oui |

---

## 7. Site web (PHP)

### 7.1 Fichiers

| Élément | Fichier |
|---------|---------|
| Routes | app/config/routes.php |
| Contrôleurs | app/controllers/ |
| Modèles | app/models/ |
| Vues | app/views/ |
| Config BD | app/config/configuration.php |

### 7.2 Pages

| Page | Adresse | Contrôleur | Fini ? | Qui |
|------|---------|------------|--------|-----|
| Saisie intervention | / | ControleurSaisie | Oui | E1 + E2 |
| Liste par jour | /liste | ControleurListe | Oui | E1 + E2 |
| Salaire journalier | /salaire | ControleurSalaire | Oui | E1 + E2 |

### 7.3 Images à ajouter



### 7.4 Ce qui manque



---

## 8. Bonus

### Interventions les plus rentables

```sql
SELECT date, tracteur, SUM(recette - gasoil)
FROM interventions
GROUP BY date, tracteur
ORDER BY SUM(recette - gasoil) DESC;
```

### Taux de pannes par mois

```sql
SELECT tracteur, COUNT(*) * 100.0 / 22
FROM pannes
GROUP BY tracteur;
```

---

## 9. Utilisation de l'IA

| N° | Heure | Qui | Outil | Prompt | Ce qu'on a fait |
|----|-------|-----|-------|--------|-----------------|
| 1 | 10h15 | E1 | OpenCode | Créer le projet tracteurs | On a créé le projet |
| 2 | 11h00 | E2 | OpenCode | Remplir ce fichier .md | On a rempli toutes les parties |
| 3 | 11h30 | E1 | OpenCode | Thème rose et blanc pour l'ami | On a changé les couleurs |

**Exemple de correction** : Le premier SQL était pour MySQL. On l'a changé pour SQLite.

---

## 10. Bilan

### Ce qui marche

- Saisir une intervention (avec vérification de panne)
- Voir la liste par jour avec totaux
- Voir le salaire journalier (20 % ou 6 %)
- Changer les pourcentages de salaire

### Ce qui manque

- Mettre les images dans le dossier captures/
- Faire le bonus taux de pannes sur le site

### Ce qu'on a appris

- Étudiant 1 : Comment faire un site en MVC et faire des jointures SQL.
- Étudiant 2 : Comment concevoir une base de données et écrire des requêtes avec totals.

---

### Déclaration

Nous disons que chaque membre du binôme sait expliquer tout le code et les requêtes.

Signatures : Tsiky, Lucas