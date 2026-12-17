<footer id="contact" style="background:#1F1B16;color:#E8E0D2">
<div style="max-width:1280px;margin:0 auto;padding:80px 40px 40px;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(220px,100%),1fr));gap:40px">
<div style="display:flex;flex-direction:column;gap:14px"><span style="font-family:'Fraunces',Georgia,serif;font-style:italic;font-weight:600;font-size:32px;color:#F5EFE6">Hexashop</span><p style="margin:0;font-size:14px;max-width:260px">16501 Collins Ave, Sunny Isles Beach, FL 33160, United States</p><p style="margin:0;font-size:14px">hexashop@company.com<br>010-020-0340</p></div>
<div style="display:flex;flex-direction:column;gap:10px;font-size:14px"><b style="color:#F5EFE6;font-size:15px">Boutique</b>
<?php foreach ($categories ?? [] as $cat): ?>
<a href="/categorie/<?= $cat['id'] ?>" style="padding:4px 0"><?= htmlspecialchars($cat['nom']) ?></a>
<?php endforeach; ?>
</div>
<div style="display:flex;flex-direction:column;gap:10px;font-size:14px"><b style="color:#F5EFE6;font-size:15px">Liens utiles</b><a href="/" style="padding:4px 0">Accueil</a><a href="#" style="padding:4px 0">À propos</a><a href="#" style="padding:4px 0">Aide</a><a href="#contact" style="padding:4px 0">Contact</a></div>
<div style="display:flex;flex-direction:column;gap:10px;font-size:14px"><b style="color:#F5EFE6;font-size:15px">Horaires</b><span>Tous les jours<br>07:30 - 21:30</span><span>North Miami Beach</span></div>
</div>
<div style="max-width:1280px;margin:0 auto;padding:0 40px 40px;font-size:13px;color:#B9B0A0">Copyright © 2022 HexaShop Co., Ltd. Tous droits réservés. Design d'origine : TemplateMo.</div>
</footer>
