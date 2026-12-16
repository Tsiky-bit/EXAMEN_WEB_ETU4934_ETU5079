# 05-TP JavaScript — Dés, tombola et cartes à jouer

| | |
|---|---|
| **Objectif** | Générer des nombres et des cartes au hasard, les ranger dans des tableaux et les afficher dans la page. |
| **Prérequis** | TP 01 à 03 (bases de JavaScript) et TP 04 (manipulation du DOM). |
| **Ressource** | Document « How to Manipulate Arrays in JavaScript » : gardez-le ouvert pendant tout le TP. |
| **Rendu** | Le fichier `REPONSES.md` complété, par commit et push. |

## Comment travailler

Faites le TP normalement, dans des fichiers HTML que vous testez dans le navigateur. Ces fichiers ne sont pas notés : **seul `REPONSES.md` est évalué.**

Pour chaque étape, `REPONSES.md` vous demande :

1. **le code JavaScript** de l'étape, copié depuis votre fichier HTML ;
2. **la réponse à une question** sur ce code, en deux ou trois phrases.

Ne modifiez pas les titres de `REPONSES.md` (`### 1.1`, `### 2.1a`…) : les réponses sont dépouillées automatiquement.

**Règle du TP.** Quand une étape indique des méthodes imposées, votre code doit les utiliser. Une boucle `for` qui fait le même travail n'est pas acceptée pour cette étape.

**Commits.** Faites un commit à la fin de chaque exercice, avec les messages `Exercice 1`, `Exercice 2` et `Exercice 3`, puis un push :

```
git add REPONSES.md
git commit -m "Exercice 1"
git push
```

---

## Rappel : Math.random et Math.floor

```js
// Math.random() renvoie un nombre décimal dans l'intervalle [0, 1[ :
// 0 peut sortir, 1 ne sort jamais.
console.log(Math.random());     // par exemple 0.7302…

// Math.floor(x) renvoie le plus grand entier inférieur ou égal à x.
console.log(Math.floor(5.95));  // 5
console.log(Math.floor(5.05));  // 5
console.log(Math.floor(5));     // 5
console.log(Math.floor(-5.05)); // -6
```

---

## Exercice 1 — Lancer de dés

La page contient un bouton **Lancer** et une zone d'affichage en dessous.

### 1.1 Lancer un dé

Au clic sur **Lancer**, affichez sous le bouton le résultat d'un dé à six faces : un entier entre 1 et 6, bornes incluses.

**Résultat attendu :** chaque clic remplace le résultat affiché. 1 et 6 doivent pouvoir sortir, 0 et 7 jamais.

> **Indice.** `Math.floor(Math.random() * 6)` donne un entier entre 0 et 5. Comment décaler cet intervalle ?

### 1.2 Lancer deux dés

Modifiez le bouton pour lancer deux dés à chaque clic. Affichez les deux résultats et leur somme, par exemple `3 + 5 = 8`. Si les deux dés sont identiques, affichez en plus le message **Double !** en vert.

**Résultat attendu :** la somme est toujours comprise entre 2 et 12, et « Double ! » n'apparaît que lorsque les deux dés sont égaux.

---

## Exercice 2 — Tirage d'une tombola

Une association tire au sort les gagnants de sa tombola. Les tickets vendus portent des numéros qui se suivent, par exemple du ticket 100 au ticket 150.

La page contient un formulaire avec trois champs et un bouton **Tirer** :

| Champ | Exemple |
|---|---|
| Nombre de gagnants | 4 |
| Premier ticket | 100 |
| Dernier ticket | 150 |

### 2.1 Tirer les gagnants

#### a) Rendre les champs obligatoires

Au clic sur **Tirer**, lisez les trois champs. Si l'un d'eux est vide, affichez un message d'erreur sous le formulaire et ne tirez rien.

**Méthodes imposées :** `every`

> **Indice.** Placez les trois valeurs dans un tableau, puis vérifiez avec `every` qu'aucune n'est la chaîne vide `""`.

#### b) Tirer et afficher les tickets gagnants

Tirez le nombre demandé de numéros de tickets, entre le premier et le dernier ticket inclus, et rangez-les dans un tableau. Affichez-les dans une liste `<ul>`, chaque ticket dans un `<li>` sous la forme `Ticket n° 117`.

**Méthodes imposées :** `push`, `map`, `join`

**Résultat attendu :** « 4 gagnants, tickets 100 à 150 » affiche une liste de quatre tickets dont les numéros sont compris entre 100 et 150.

> **Indice.** La valeur d'un champ est une chaîne de caractères : convertissez-la avec `Number()` avant de calculer.

### 2.2 Un ticket ne gagne qu'une fois

Un même ticket ne peut pas gagner deux fois. Avant d'ajouter un numéro au tableau, vérifiez qu'il n'y est pas déjà.

Ajoutez aussi deux contrôles, avant le tirage : refusez un premier ticket plus grand que le dernier, et refusez une demande impossible.

**Méthodes imposées :** `includes`

**Résultat attendu :** « 5 gagnants, tickets 1 à 5 » affiche les tickets 1, 2, 3, 4 et 5 dans un ordre quelconque. « 10 gagnants, tickets 1 à 8 » affiche un message d'erreur et la page ne se bloque pas.

---

## Exercice 3 — Cartes à jouer

On veut tirer des cartes d'un jeu de 52 cartes. Les cartes sont affichées sous forme de texte, sans image : une valeur suivie d'un symbole de couleur, par exemple `7♥` ou `R♠`.

La page contient un champ « Nombre de cartes », un bouton **Distribuer** et une zone d'affichage.

### 3.1 Distribuer les cartes

#### a) Construire le paquet

Créez deux tableaux :

```js
let valeurs = ["A", "2", "3", "4", "5", "6", "7", "8", "9", "10", "V", "D", "R"];
let couleurs = ["♠", "♥", "♦", "♣"];
```

Construisez ensuite le paquet de 52 cartes : pour chaque couleur, `map` transforme le tableau des valeurs en cartes (`"A♠"`, `"2♠"`…), et `concat` ajoute ces 13 cartes au paquet.

**Méthodes imposées :** `forEach`, `map`, `concat`

**Résultat attendu :** `console.log(paquet.length)` affiche 52, et `console.log(paquet[13])` affiche `A♥`.

> **Indice.** `concat` ne modifie pas le paquet : elle renvoie un nouveau tableau, qu'il faut réaffecter à la variable.

#### b) Distribuer et afficher les cartes

Au clic sur **Distribuer**, tirez le nombre de cartes demandé (entre 1 et 52). Le tirage se fait dans une copie du paquet, qu'on appelle la **pioche** : chaque carte tirée est retirée de la pioche, elle ne peut donc plus sortir.

Affichez chaque carte dans un `<div>` encadré. Les cartes de cœur et de carreau s'affichent en rouge, les autres en noir. Sous les cartes, affichez le nombre de cartes qui restent dans la pioche.

**Méthodes imposées :** `slice`, `splice`, `map`, `join`

**Résultat attendu :** en distribuant 5 cartes, on voit 5 cartes différentes et le message « Cartes restantes dans la pioche : 47 ».

> **Indice.** `slice()` sans argument copie tout le tableau. `splice(i, 1)` retire l'élément de position `i` et le renvoie dans un tableau d'un seul élément. Pour la couleur, `includes` fonctionne aussi sur une chaîne de caractères.

### 3.2 Détecter les doublons

Écrivez une fonction `aDesDoublons(main)` qui renvoie `true` si au moins une carte apparaît plusieurs fois dans le tableau `main`, et `false` sinon.

**Méthodes imposées :** `some`, `indexOf`

**Résultat attendu :** `aDesDoublons(main)` renvoie `false` après une distribution. Testée sur `["7♥", "R♠", "7♥"]`, elle renvoie `true`.

> **Indice.** La fonction passée à `some` reçoit l'élément et son indice. Si la première position où l'on trouve un élément n'est pas sa propre position, que peut-on en déduire ?

### 3.3 Défausser une carte

Ajoutez un bouton **Défausser** sous chaque carte. Au clic, la carte est remplacée, à la même place, par une nouvelle carte tirée au hasard dans la pioche, puis elle retourne dans la pioche. La nouvelle carte doit toujours être différente de la carte défaussée.

**Méthodes imposées :** `splice`, `push`

**Résultat attendu :** seule la carte défaussée change, et le nombre de cartes restantes dans la pioche ne bouge pas. Après plusieurs défausses, `aDesDoublons(main)` renvoie toujours `false`.

> **Indice.** `splice(i, 1, nouvelle)` remplace l'élément de position `i` par `nouvelle`.

---

## Avant de rendre

- [ ] Chaque étape de `REPONSES.md` contient du code et une réponse à la question.
- [ ] Chaque méthode imposée apparaît dans le code de l'étape correspondante.
- [ ] Les titres de `REPONSES.md` n'ont pas été modifiés.
- [ ] Trois commits (`Exercice 1`, `Exercice 2`, `Exercice 3`) ont été poussés.
