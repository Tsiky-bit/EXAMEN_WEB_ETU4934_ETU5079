<section style="max-width:1280px;margin:0 auto;padding:40px 40px 96px">
<div style="font-size:13px;letter-spacing:.1em;text-transform:uppercase;color:#6B6358;margin-bottom:32px"><a href="/">Accueil</a> &nbsp;/&nbsp; <a href="/produits">Produits</a> &nbsp;/&nbsp; <span style="color:#1F1B16;font-weight:700"><?= htmlspecialchars($produit['nom']) ?></span></div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(520px,100%),1fr));gap:64px;align-items:start">
<div style="display:flex;flex-direction:column;gap:16px">
<img src="/<?= htmlspecialchars($produit['photo']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>" style="width:100%;aspect-ratio:770/400;object-fit:cover;border-radius:6px">
<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px">
<img src="/assets/images/single-product-02.jpg" alt="Basket portée avec un pantalon beige" style="width:100%;aspect-ratio:1/1;object-fit:cover;border-radius:6px">
<img src="/assets/images/men-02.jpg" alt="Homme en veste en jean et baskets blanches" style="width:100%;aspect-ratio:1/1;object-fit:cover;border-radius:6px">
</div>
</div>

<div style="display:flex;flex-direction:column;gap:24px">
<span style="font-size:13px;letter-spacing:.14em;text-transform:uppercase;color:#B4472B;font-weight:700"><?= htmlspecialchars($produit['categorie_nom'] ?? $produit['nom']) ?></span>
<h1 style="margin:0;font-family:'Fraunces',Georgia,serif;font-weight:400;font-size:72px;line-height:1;letter-spacing:-.025em"><?= htmlspecialchars($produit['nom']) ?></h1>
<span style="font-family:'Fraunces',Georgia,serif;font-size:36px;color:#B4472B">$<?= number_format($produit['prix'], 2) ?></span>
<p style="margin:0;font-size:18px;color:#4A433A;max-width:480px"><?= htmlspecialchars($produit['description']) ?></p>

<div style="border-top:1.5px solid #1F1B16;padding-top:28px;display:flex;flex-direction:column;gap:20px">
<div style="display:flex;flex-wrap:wrap;align-items:center;gap:16px 32px">
<span style="font-weight:700;font-size:15px">Quantité</span>
<div style="display:flex;align-items:center;gap:6px">
<button type="button" id="dec" aria-label="Diminuer la quantité" style="width:48px;height:48px;border-radius:50%;border:1.5px solid #1F1B16;background:transparent;font:inherit;font-size:22px;cursor:pointer;color:#1F1B16">−</button>
<span id="qty" style="min-width:48px;text-align:center;font-weight:700;font-size:20px">1</span>
<button type="button" id="inc" aria-label="Augmenter la quantité" style="width:48px;height:48px;border-radius:50%;border:1.5px solid #1F1B16;background:transparent;font:inherit;font-size:22px;cursor:pointer;color:#1F1B16">+</button>
</div>
</div>
<div style="display:flex;justify-content:space-between;align-items:baseline;font-size:18px"><span>Total</span><b style="font-family:'Fraunces',Georgia,serif;font-size:30px;font-weight:600" id="total">$<?= number_format($produit['prix'], 2) ?></b></div>
<button type="button" style="height:60px;background:#B4472B;color:#fff;border:0;border-radius:999px;font:inherit;font-weight:700;font-size:17px;cursor:pointer">Ajouter au panier</button>
</div>
</div>
</div>
</section>

<section style="max-width:1280px;margin:0 auto;padding:0 40px 112px">
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:16px 40px;padding-top:56px;border-top:1.5px solid #1F1B16;margin-bottom:40px">
<h2 style="margin:0;font-family:'Fraunces',Georgia,serif;font-weight:400;font-size:48px;letter-spacing:-.02em">Vous aimerez <em style="color:#B4472B">aussi.</em></h2>
<a href="/produits" style="font-weight:700;border-bottom:2px solid #1F1B16;padding:6px 0;font-size:14px">Tous les produits</a>
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(260px,100%),1fr));gap:28px">
<?php foreach ($autres ?? [] as $p): ?>
<a href="/produit/<?= $p['id'] ?>" style="display:flex;flex-direction:column;gap:12px"><img src="/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>" style="width:100%;aspect-ratio:370/390;object-fit:cover;border-radius:6px"><span style="display:flex;justify-content:space-between;gap:12px"><span style="font-family:'Fraunces',Georgia,serif;font-size:22px"><?= htmlspecialchars($p['nom']) ?></span><span style="font-weight:700">$<?= number_format($p['prix'], 2) ?></span></span></a>
<?php endforeach; ?>
</div>
</section>

<script>
(function(){
  var price = <?= (float) $produit['prix'] ?>;
  var qty = 1;
  var qtyEl = document.getElementById('qty');
  var totalEl = document.getElementById('total');
  function maj(){ qtyEl.textContent = qty; totalEl.textContent = '$' + (price * qty).toFixed(2); }
  document.getElementById('dec').addEventListener('click', function(){ qty = Math.max(1, qty - 1); maj(); });
  document.getElementById('inc').addEventListener('click', function(){ qty = Math.min(99, qty + 1); maj(); });
})();
</script>
