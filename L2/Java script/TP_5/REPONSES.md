# 05-TP JavaScript — Réponses

Nom :
Prénom :

Pour chaque étape, collez le code JavaScript de l'étape dans le bloc `js`, puis répondez à la question en deux ou trois phrases. Ne modifiez pas les titres (`### 1.1`, `### 2.1a`…).

---

## Exercice 1 — Lancer de dés

### 1.1

*Lancer un dé*

```js

```

**Question :** Quelle expression utilisez-vous pour obtenir un entier entre 1 et 6 ? Pourquoi faut-il ajouter 1, et pourquoi après `Math.floor` plutôt qu'avant ?

Réponse :


### 1.2

*Lancer deux dés*

```js

```

**Question :** Pourquoi faut-il tirer les deux dés séparément, au lieu de tirer directement une somme entre 2 et 12 ? Pensez à la fréquence de la somme 7 et de la somme 2.

Réponse :


---

## Exercice 2 — Tirage d'une tombola

### 2.1a

*Rendre les champs obligatoires*

```js

```

**Question :** Pourquoi utiliser `every` ici, et pas `some` ? Que se passerait-il avec `some` ?

Réponse :


### 2.1b

*Tirer et afficher les tickets gagnants*

```js

```

**Question :** Pourquoi faut-il convertir la valeur des champs avec `Number()` ? Que donnerait `"100" + 5` sans conversion ?

Réponse :


### 2.2

*Un ticket ne gagne qu'une fois*

```js

```

**Question :** Que se passe-t-il si l'on demande 10 gagnants parmi les tickets 1 à 8 sans votre contrôle ? Quelle condition avez-vous écrite pour l'empêcher ?

Réponse :


---

## Exercice 3 — Cartes à jouer

### 3.1a

*Construire le paquet*

```js

```

**Question :** Pourquoi faut-il réaffecter le résultat de `concat` à la variable `paquet` ? Pourquoi `paquet[13]` vaut-il `A♥` ?

Réponse :


### 3.1b

*Distribuer et afficher les cartes*

```js

```

**Question :** Pourquoi tirer avec `splice` garantit-il des cartes différentes ? Pourquoi tirer dans une copie faite avec `slice` plutôt que dans le paquet lui-même ?

Réponse :


### 3.2

*Détecter les doublons*

```js

```

**Question :** Pour `["7♥", "R♠", "7♥"]`, que vaut `indexOf` pour chacun des trois éléments ? Expliquez pourquoi la fonction renvoie alors `true`.

Réponse :


### 3.3

*Défausser une carte*

```js

```

**Question :** Pourquoi faut-il tirer la nouvelle carte avant de remettre l'ancienne dans la pioche ? Pourquoi le nombre de cartes restantes dans la pioche ne change-t-il pas ?

Réponse :
