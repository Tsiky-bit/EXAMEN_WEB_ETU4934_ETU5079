<?php $page = 'saisie'; $titre = 'Saisie intervention'; ob_start(); ?>
<div class="card">
<h2>Saisie d'une intervention</h2>
<?php if (!empty($message)): ?>
<div class="alerte <?= $typeMessage ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<form method="POST" action="/">
<div class="rangee">
<div>
<label>Tracteur</label>
<select name="tracteur_id" required>
<option value="">-- Choisir --</option>
<?php foreach ($tracteurs as $ligne): ?>
<option value="<?= (int)$ligne['id'] ?>"><?= htmlspecialchars($ligne['immatriculation']) ?> - <?= htmlspecialchars($ligne['marque']) ?> <?= htmlspecialchars($ligne['modele']) ?></option>
<?php endforeach; ?>
</select>
</div>
<div>
<label>Chauffeur</label>
<select name="chauffeur_id" required>
<option value="">-- Choisir --</option>
<?php foreach ($chauffeurs as $ligne): ?>
<option value="<?= (int)$ligne['id'] ?>"><?= htmlspecialchars($ligne['nom']) ?> <?= htmlspecialchars($ligne['prenom']) ?></option>
<?php endforeach; ?>
</select>
</div>
<div>
<label>Parcelle</label>
<select name="parcelle_id" required>
<option value="">-- Choisir --</option>
<?php foreach ($parcelles as $ligne): ?>
<option value="<?= (int)$ligne['id'] ?>"><?= htmlspecialchars($ligne['nom']) ?> (<?= (float)$ligne['hectares'] ?> ha)</option>
<?php endforeach; ?>
</select>
</div>
<div>
<label>Date début</label>
<input type="date" name="date_debut" value="<?= date('Y-m-d') ?>" required>
</div>
<div>
<label>Heure début</label>
<input type="time" name="heure_debut" value="08:00" required>
</div>
<div>
<label>Date fin</label>
<input type="date" name="date_fin" value="<?= date('Y-m-d') ?>" required>
</div>
<div>
<label>Heure fin</label>
<input type="time" name="heure_fin" value="12:00" required>
</div>
<div>
<label>Recette (Ar)</label>
<input type="number" step="0.01" name="recette" min="0" value="0" required>
</div>
<div>
<label>Gasoil (Ar)</label>
<input type="number" step="0.01" name="gasoil" min="0" value="0" required>
</div>
</div>
<button type="submit" class="bouton">Enregistrer</button>
<a href="/liste" class="bouton bouton-secondaire">Voir la liste</a>
</form>
</div>
<?php $contenu = ob_get_clean(); require __DIR__ . '/structure.php'; ?>