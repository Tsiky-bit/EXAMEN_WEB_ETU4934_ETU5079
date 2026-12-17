<section style="max-width:1280px;margin:0 auto;padding:48px 40px 96px;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(480px,100%),1fr));gap:48px;align-items:center">
<div style="display:flex;flex-direction:column;gap:28px">
<span style="font-size:13px;letter-spacing:.14em;text-transform:uppercase;color:#B4472B;font-weight:700">Boutique en ligne · Mode femme, homme, enfant</span>
<h1 style="margin:0;font-family:'Fraunces',Georgia,serif;font-weight:400;font-size:76px;line-height:1.02;letter-spacing:-.025em">Les détails font <em style="color:#B4472B;font-weight:400">toute la différence.</em></h1>
<p style="margin:0;font-size:19px;max-width:460px;color:#4A433A">Des pièces choisies une à une, des coupes simples et des matières qui durent. Bienvenue chez Hexashop.</p>
<div style="display:flex;flex-wrap:wrap;gap:16px 28px;align-items:center">
<a href="/produits" style="background:#B4472B;color:#fff;border-radius:999px;padding:16px 32px;font-weight:700;font-size:16px">Découvrir la collection</a>
<a href="#nouveautes" style="font-weight:700;border-bottom:2px solid #1F1B16;padding:6px 0">Voir les nouveautés</a>
</div>
</div>
<div style="position:relative;height:640px">
<img src="/assets/images/left-banner-image.jpg" alt="Femme en robe bordeaux avec des sacs de shopping" style="position:absolute;right:0;top:0;width:68%;height:600px;object-fit:cover;border-radius:999px 999px 0 0">
<img src="/assets/images/baner-right-image-01.jpg" alt="Femme avec lunettes et sac" style="position:absolute;left:0;bottom:0;width:230px;height:230px;object-fit:cover;border-radius:50%;border:8px solid #F5EFE6">
<img src="/assets/images/explore-image-01.jpg" alt="Sac matelassé et accessoires" style="position:absolute;left:6%;top:40px;width:150px;height:190px;object-fit:cover;border-radius:16px">
<div style="position:absolute;right:-4px;bottom:34px;width:128px;height:128px;border-radius:50%;background:#B4472B;color:#fff;display:flex;align-items:center;justify-content:center;text-align:center;font-family:'Fraunces',Georgia,serif;font-style:italic;font-size:19px;line-height:1.15;padding:12px;box-sizing:border-box;transform:rotate(-10deg)">Nouvelle collection</div>
</div>
</section>

<div style="background:#4F5B3A;color:#F5EFE6;overflow:hidden">
<div style="max-width:1280px;margin:0 auto;padding:34px 40px;display:flex;flex-wrap:wrap;justify-content:space-between;gap:12px 40px;font-family:'Fraunces',Georgia,serif;font-style:italic;font-size:40px">
<?php foreach ($categories ?? [] as $cat): ?>
<span><?= htmlspecialchars($cat['nom']) ?></span>
<?php endforeach; ?>
<span>Accessoires</span>
</div>
</div>

<section style="max-width:1280px;margin:0 auto;padding:112px 40px 40px">
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:16px 40px;margin-bottom:56px">
<h2 style="margin:0;font-family:'Fraunces',Georgia,serif;font-weight:400;font-size:52px;letter-spacing:-.02em;line-height:1.08">Quatre façons<br>de s'habiller.</h2>
<p style="margin:0;max-width:380px;color:#4A433A">Chaque univers a sa collection, ses coupes et ses nouveautés de la saison.</p>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(250px,100%),1fr));gap:28px;align-items:start">
<?php foreach ($categories ?? [] as $index => $cat): ?>
<a href="/categorie/<?= $cat['id'] ?>" style="display:flex;flex-direction:column;gap:14px<?= $index % 2 === 1 ? ';margin-top:56px' : '' ?>">
<img src="/assets/images/<?= htmlspecialchars($cat['image']) ?>" alt="<?= htmlspecialchars($cat['nom']) ?>" style="width:100%;aspect-ratio:3/4;object-fit:cover;border-radius:999px 999px 0 0">
<span style="display:flex;justify-content:space-between;align-items:baseline"><span style="font-family:'Fraunces',Georgia,serif;font-size:28px"><?= htmlspecialchars($cat['nom']) ?></span><span style="font-size:13px;color:#6B6358"><?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?></span></span>
</a>
<?php endforeach; ?>
</div>
</section>

<section id="nouveautes" style="max-width:1280px;margin:0 auto;padding:96px 40px 40px">
<h2 style="margin:0 0 56px;font-family:'Fraunces',Georgia,serif;font-weight:400;font-size:52px;letter-spacing:-.02em">Les nouveautés</h2>

<?php foreach ($categories ?? [] as $cat): ?>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(230px,100%),1fr));gap:24px;padding:40px 0;border-top:1.5px solid #1F1B16">
<div style="display:flex;flex-direction:column;gap:14px"><h3 style="margin:0;font-family:'Fraunces',Georgia,serif;font-style:italic;font-weight:400;font-size:40px"><?= htmlspecialchars($cat['nom']) ?></h3><p style="margin:0;color:#4A433A;font-size:15px"><?= htmlspecialchars($cat['description']) ?></p><a href="/categorie/<?= $cat['id'] ?>" style="font-weight:700;border-bottom:2px solid #1F1B16;align-self:flex-start;padding:6px 0;font-size:14px">Tout voir</a></div>
<?php foreach ($nouveautes[$cat['id']] ?? [] as $p): ?>
<a href="/produit/<?= $p['id'] ?>" style="display:flex;flex-direction:column;gap:10px"><img src="/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>" style="width:100%;aspect-ratio:370/390;object-fit:cover;border-radius:6px"><span style="display:flex;justify-content:space-between;gap:12px"><span style="font-family:'Fraunces',Georgia,serif;font-size:20px"><?= htmlspecialchars($p['nom']) ?></span><span style="font-weight:700">$<?= number_format($p['prix'], 2) ?></span></span></a>
<?php endforeach; ?>
</div>
<?php endforeach; ?>
</section>

<section style="max-width:1280px;margin:0 auto;padding:72px 40px">
<div style="background:#4F5B3A;color:#F5EFE6;border-radius:28px;padding:56px;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(380px,100%),1fr));gap:48px;align-items:center">
<div style="display:flex;flex-direction:column;gap:22px">
<span style="font-size:13px;letter-spacing:.14em;text-transform:uppercase;font-weight:700;color:#E9C9A8">Maroquinerie</span>
<h2 style="margin:0;font-family:'Fraunces',Georgia,serif;font-weight:400;font-size:52px;line-height:1.08;letter-spacing:-.02em">Sacs en cuir, <em>nouvelle collection.</em></h2>
<p style="margin:0;max-width:420px;font-size:17px">Plus de 304 produits, des modèles différents pour chaque occasion, du quotidien à la soirée.</p>
<a href="#" style="align-self:flex-start;background:#F5EFE6;color:#1F1B16;border-radius:999px;padding:15px 30px;font-weight:700">Découvrir</a>
</div>
<div style="display:flex;gap:20px">
<img src="/assets/images/explore-image-01.jpg" alt="Sac matelassé noir et accessoires" style="flex:1;min-width:0;aspect-ratio:3/4;object-fit:cover;border-radius:999px 999px 0 0">
<img src="/assets/images/explore-image-02.jpg" alt="Femme en combinaison bleue avec un sac" style="flex:1;min-width:0;aspect-ratio:3/4;object-fit:cover;border-radius:999px 999px 0 0;margin-top:48px">
</div>
</div>
</section>

<section style="max-width:1280px;margin:0 auto;padding:40px 40px 112px;text-align:center;display:flex;flex-direction:column;align-items:center;gap:24px">
<h2 style="margin:0;font-family:'Fraunces',Georgia,serif;font-weight:400;font-size:60px;line-height:1.05;letter-spacing:-.025em;max-width:760px">Abonnez-vous et recevez <em style="color:#B4472B">30 % de réduction.</em></h2>
<p style="margin:0;color:#4A433A;max-width:460px">Une lettre de temps en temps : nouveautés, ventes privées et coulisses de la boutique.</p>
<form style="display:flex;flex-wrap:wrap;gap:12px;justify-content:center;width:100%;max-width:560px">
<label for="mail-a" style="position:absolute;left:-9999px">Adresse e-mail</label>
<input id="mail-a" type="email" placeholder="votre@email.com" style="flex:1 1 280px;min-width:0;height:56px;box-sizing:border-box;border:1.5px solid #1F1B16;border-radius:999px;background:transparent;padding:0 24px;font:inherit;font-size:16px;color:#1F1B16">
<button type="button" style="height:56px;background:#1F1B16;color:#F5EFE6;border:0;border-radius:999px;padding:0 32px;font:inherit;font-weight:700;font-size:16px;cursor:pointer">Je m'abonne</button>
</form>
</section>
