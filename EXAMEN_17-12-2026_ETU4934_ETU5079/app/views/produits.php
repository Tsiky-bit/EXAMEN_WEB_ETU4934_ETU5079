<section style="max-width:1280px;margin:0 auto;padding:40px 40px 24px">
<div class="container">
<div style="font-size:13px;letter-spacing:.1em;text-transform:uppercase;color:#6B6358;margin-bottom:28px"><a href="/">Accueil</a> &nbsp;/&nbsp; <span style="color:#1F1B16;font-weight:700">Produits</span></div>
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:20px 48px">
<h1 style="margin:0;font-family:'Fraunces',Georgia,serif;font-weight:400;font-size:92px;line-height:1;letter-spacing:-.03em">Tous nos <em style="color:#B4472B">produits.</em></h1>
<p style="margin:0;max-width:340px;color:#4A433A;font-size:17px">Découvrez l'ensemble de nos pièces pour femmes, hommes et enfants.</p>
</div>
<div style="display:flex;flex-wrap:wrap;gap:10px 32px;margin-top:48px;padding:14px 0;border-top:1.5px solid #1F1B16;border-bottom:1px solid #CFC5B5;font-size:15px;font-weight:500">
<a href="/produits" style="padding:8px 0<?= $active === null ? ';font-weight:700;border-bottom:2px solid #B4472B;color:#B4472B' : '' ?>">Tout</a>
<?php foreach ($categories ?? [] as $cat): ?>
<a href="/categorie/<?= $cat['id'] ?>" style="padding:8px 0<?= $active === $cat['id'] ? ';font-weight:700;border-bottom:2px solid #B4472B;color:#B4472B' : '' ?>"><?= htmlspecialchars($cat['nom']) ?></a>
<?php endforeach; ?>
</div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(300px,100%),1fr));gap:48px 28px;margin-top:48px">
<?php foreach ($produits ?? [] as $p): ?>
<a href="/produit/<?= $p['id'] ?>" style="display:flex;flex-direction:column;gap:12px<?= in_array(array_search($p, $produits), [1, 4, 7]) ? ';margin-top:56px' : '' ?>">
<img src="/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>" style="width:100%;aspect-ratio:370/390;object-fit:cover;border-radius:6px">
<span style="display:flex;justify-content:space-between;gap:12px;align-items:baseline"><span style="font-family:'Fraunces',Georgia,serif;font-size:24px"><?= htmlspecialchars($p['nom']) ?></span><span style="font-weight:700">$<?= number_format($p['prix'], 2) ?></span></span>
</a>
<?php endforeach; ?>
</div>

<nav style="display:flex;justify-content:center;gap:12px;margin-top:80px;font-weight:700">
<a href="#" style="width:48px;height:48px;border-radius:50%;background:#1F1B16;color:#F5EFE6;display:flex;align-items:center;justify-content:center">1</a>
<a href="#" style="width:48px;height:48px;border-radius:50%;border:1.5px solid #1F1B16;display:flex;align-items:center;justify-content:center">2</a>
<a href="#" style="width:48px;height:48px;border-radius:50%;border:1.5px solid #1F1B16;display:flex;align-items:center;justify-content:center">3</a>
<a href="#" style="width:48px;height:48px;border-radius:50%;border:1.5px solid #1F1B16;display:flex;align-items:center;justify-content:center">4</a>
<a href="#" aria-label="Page suivante" style="width:48px;height:48px;border-radius:50%;border:1.5px solid #1F1B16;display:flex;align-items:center;justify-content:center">→</a>
</nav>
</section>
