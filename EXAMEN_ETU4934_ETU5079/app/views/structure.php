<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($titre) ? $titre : 'Coopérative de tracteurs' ?></title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: Arial, sans-serif; background: #f4f6f8; color: #333; line-height: 1.6; }
header { background: #2c3e50; color: #fff; padding: 1rem 2rem; }
header h1 { font-size: 1.5rem; }
nav { background: #34495e; padding: 0.5rem 2rem; }
nav a { color: #ecf0f1; text-decoration: none; margin-right: 1.5rem; padding: 0.5rem; border-radius: 4px; }
nav a:hover { background: #2c3e50; }
nav a.active { background: #e67e22; color: #fff; }
main { max-width: 1100px; margin: 1.5rem auto; padding: 0 1rem; }
.card { background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); padding: 1.5rem; margin-bottom: 1.5rem; }
.card h2 { margin-bottom: 1rem; font-size: 1.25rem; color: #2c3e50; border-bottom: 2px solid #e67e22; padding-bottom: 0.5rem; }
.bouton { display: inline-block; background: #e67e22; color: #fff; padding: 0.5rem 1rem; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 0.9rem; }
.bouton:hover { background: #d35400; }
.bouton-secondaire { background: #95a5a6; }
.bouton-secondaire:hover { background: #7f8c8d; }
table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
th, td { padding: 0.75rem; border: 1px solid #ddd; text-align: left; }
th { background: #ecf0f1; font-weight: 600; }
tr:nth-child(even) { background: #f9f9f9; }
.ligne-totaux { font-weight: bold; background: #ecf0f1 !important; }
.texte-droite { text-align: right; }
.alerte { padding: 1rem; border-radius: 4px; margin-bottom: 1rem; }
.alerte.succes { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
.alerte.danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
.alerte.attention { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
.alerte.info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
form label { display: block; margin-bottom: 0.25rem; font-weight: 600; }
form input, form select { width: 100%; padding: 0.5rem; margin-bottom: 1rem; border: 1px solid #ccc; border-radius: 4px; font-size: 0.9rem; }
form .rangee { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; }
</style>
</head>
<body>
<header>
<h1>Coopérative de tracteurs</h1>
</header>
<nav>
<a href="/" <?= ($page ?? '') === 'saisie' ? 'class="active"' : '' ?>>Saisie intervention</a>
<a href="/liste" <?= ($page ?? '') === 'liste' ? 'class="active"' : '' ?>>Liste par jour</a>
<a href="/salaire" <?= ($page ?? '') === 'salaire' ? 'class="active"' : '' ?>>Salaire journalier</a>
</nav>
<main>
<?= $contenu ?? '' ?>
</main>
</body>
</html>