<?php $page = 'salaire'; $titre = 'Salaire journalier'; ob_start(); ?>
<div class="card">
<h2>Salaire journalier par chauffeur</h2>
<form method="GET" action="/salaire" style="margin-bottom: 1rem;">
<label>Date :</label>
<input type="date" name="date" value="<?= htmlspecialchars($date) ?>">
<button type="submit" class="bouton">Voir les salaires</button>
</form>
<?php if (!empty($message)): ?>
<div class="alerte <?= $typeMessage ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<?php if (empty($salaires)): ?>
<p>Aucune intervention trouvée pour cette date.</p>
<?php else: ?>
<table>
<thead>
<tr>
<th>Chauffeur</th>
<th>Tracteur</th>
<th class="texte-droite">Recette jour (Ar)</th>
<th class="texte-droite">Recette min (Ar)</th>
<th class="texte-droite">Taux (%)</th>
<th class="texte-droite">Salaire (Ar)</th>
</tr>
</thead>
<tbody>
<?php foreach ($salaires as $salaire): ?>
<tr>
<td><?= htmlspecialchars($salaire['chauffeur']) ?></td>
<td><?= htmlspecialchars($salaire['tracteur']) ?></td>
<td class="texte-droite"><?= number_format($salaire['recette'], 2) ?></td>
<td class="texte-droite"><?= number_format($salaire['recette_min'], 2) ?></td>
<td class="texte-droite"><?= number_format($salaire['taux'], 0) ?>%</td>
<td class="texte-droite"><strong><?= number_format($salaire['salaire'], 2) ?></strong></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
</div>
<div class="card">
<h2>Modifier les pourcentages de salaire</h2>
<form method="POST" action="/salaire">
<div class="rangee">
<div>
<label>Pourcentage bonus (recette ≥ min)</label>
<input type="number" step="0.01" name="pourcentage_bonus" value="<?= number_format($tauxBonus, 2) ?>" min="0" required>
</div>
<div>
<label>Pourcentage normal (recette < min)</label>
<input type="number" step="0.01" name="pourcentage_normal" value="<?= number_format($tauxNormal, 2) ?>" min="0" required>
</div>
</div>
<input type="hidden" name="modifier_pourcentages" value="1">
<button type="submit" class="bouton">Enregistrer</button>
</form>
<p>Les nouveaux pourcentages s'appliquent aux nouvelles interventions.</p>
</div>
<?php $contenu = ob_get_clean(); require __DIR__ . '/structure.php'; ?>