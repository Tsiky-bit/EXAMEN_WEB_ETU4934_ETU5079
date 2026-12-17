<?php $page = 'liste'; $titre = 'Liste par jour'; ob_start(); ?>
<div class="card">
<h2>Liste des interventions par jour</h2>
<form method="GET" action="/liste" style="margin-bottom: 1rem;">
<label>Date :</label>
<input type="date" name="date" value="<?= htmlspecialchars($date) ?>">
<button type="submit" class="bouton">Filtrer</button>
<a href="/liste" class="bouton bouton-secondaire">Toutes</a>
</form>
<?php if (empty($interventions)): ?>
<p>Aucune intervention trouvée pour cette date.</p>
<?php else: ?>
<table>
<thead>
<tr>
<th>Date</th>
<th>Heure début</th>
<th>Heure fin</th>
<th>Tracteur</th>
<th>Chauffeur</th>
<th>Parcelle</th>
<th class="texte-droite">Hectares</th>
<th class="texte-droite">Recette (Ar)</th>
<th class="texte-droite">Gasoil (Ar)</th>
<th class="texte-droite">Bénéfice (Ar)</th>
</tr>
</thead>
<tbody>
<?php foreach ($interventions as $ligne): ?>
<tr>
<td><?= htmlspecialchars($ligne['date_debut']) ?></td>
<td><?= htmlspecialchars($ligne['heure_debut']) ?></td>
<td><?= htmlspecialchars($ligne['heure_fin']) ?></td>
<td><?= htmlspecialchars($ligne['immatriculation']) ?></td>
<td><?= htmlspecialchars($ligne['chauffeur_nom'] . ' ' . $ligne['chauffeur_prenom']) ?></td>
<td><?= htmlspecialchars($ligne['parcelle_nom']) ?></td>
<td class="texte-droite"><?= number_format((float)$ligne['parcelle_hectares'], 2) ?></td>
<td class="texte-droite"><?= number_format((float)$ligne['recette'], 2) ?></td>
<td class="texte-droite"><?= number_format((float)$ligne['gasoil'], 2) ?></td>
<td class="texte-droite"><?= number_format((float)$ligne['recette'] - (float)$ligne['gasoil'], 2) ?></td>
</tr>
<?php endforeach; ?>
<tr class="ligne-totaux">
<td colspan="6">Totaux</td>
<td class="texte-droite"><?= number_format($totaux['hectares'], 2) ?></td>
<td class="texte-droite"><?= number_format($totaux['recette'], 2) ?></td>
<td class="texte-droite"><?= number_format($totaux['gasoil'], 2) ?></td>
<td class="texte-droite"><?= number_format($totaux['recette'] - $totaux['gasoil'], 2) ?></td>
</tr>
</tbody>
</table>
<?php endif; ?>
</div>
<?php $contenu = ob_get_clean(); require __DIR__ . '/structure.php'; ?>