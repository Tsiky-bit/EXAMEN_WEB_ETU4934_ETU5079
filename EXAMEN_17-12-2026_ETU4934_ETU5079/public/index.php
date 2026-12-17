<?php
// public/index.php — point d'entrée unique (Hexashop, TD E-commerce FlightPHP partie 1)
// Remarque : le vendor flightphp/core requiert PHP >= 7.4. Ce projet utilise un
// core maison (app/Core/) compatible avec la version de PHP installée (7.3).

$ds = DIRECTORY_SEPARATOR;
require __DIR__ . $ds . '..' . $ds . 'app' . $ds . 'Core' . $ds . 'App.php';
require __DIR__ . $ds . '..' . $ds . 'app' . $ds . 'Core' . $ds . 'Router.php';

// Connexion à la base SQLite (disponible dans les vues via $db)
$db = new PDO('sqlite:' . __DIR__ . $ds . '..' . $ds . 'data' . $ds . 'shop.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// Chargement des modèles
require __DIR__ . $ds . '..' . $ds . 'app' . $ds . 'models' . $ds . 'categorie.php';
require __DIR__ . $ds . '..' . $ds . 'app' . $ds . 'models' . $ds . 'produit.php';

// Instancie l'application et le routeur
$app = new \app\Core\App();
$router = $app->router();

// Fonction de rendu commune (comme suggéré dans le TD)
function page($vue, $donnees = [])
{
    global $app, $db, $router;
    $categories = \app\models\liste_categories();
    $donnees['categories'] = $categories;
    $donnees['db'] = $db;
    // Rend le header et le footer une seule fois
    ob_start();
    extract($donnees);
    require $app->viewsPath . '/partials/header.php';
    $header = ob_get_clean();

    ob_start();
    extract($donnees);
    require $app->viewsPath . '/partials/footer.php';
    $footer = ob_get_clean();

    ob_start();
    extract($donnees);
    require $app->viewsPath . '/' . $vue . '.php';
    $contenu = ob_get_clean();

    echo $app->render('layout', [
        'titre' => $donnees['titre'] ?? 'Hexashop',
        'header' => $header,
        'contenu' => $contenu,
        'footer' => $footer,
    ]);
}

// --- Routes ---

$router->get('/', function () use ($app, $db) {
    $cats = \app\models\liste_categories();
    $nouveautes = [];
    foreach ($cats as $cat) {
        $nouveautes[$cat['id']] = \app\models\derniers_produits($cat['id'], 3);
    }
    page('home', [
        'titre' => 'Accueil',
        'active_page' => 'home',
        'categories' => $cats,
        'nouveautes' => $nouveautes,
    ]);
});

$router->get('/produits', function () use ($app) {
    $produits = \app\models\tous_les_produits();
    page('produits', [
        'titre' => 'Produits',
        'active_page' => 'produits',
        'active' => null,
        'produits' => $produits,
    ]);
});

$router->get('/categorie/@id:[0-9]+', function ($id) use ($app) {
    $produits = \app\models\produits_par_categorie((int) $id);
    page('produits', [
        'titre' => 'Produits',
        'active_page' => 'produits',
        'active' => (int) $id,
        'produits' => $produits,
    ]);
});

$router->get('/produit/@id:[0-9]+', function ($id) use ($app) {
    $produit = \app\models\fiche_produit((int) $id);
    if (!$produit) {
        http_response_code(404);
        echo '<h1>404 Produit introuvable.</h1>';
        return;
    }
    $autres = \app\models\produits_similaires((int) $id, $produit['categorie_id'], 3);
    page('fiche', [
        'titre' => $produit['nom'],
        'active_page' => 'produits',
        'produit' => $produit,
        'autres' => $autres,
    ]);
});

// Lance le dispatch
if (!$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI'])) {
    http_response_code(404);
    echo '<h1>404 Route introuvable.</h1>';
}
