<?php
require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/models/categorie.php';
require_once __DIR__ . '/../app/models/produit.php';
use app\models\categorie;
use app\models\produit;

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::set('flight.debug', true);

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

function page($vue, $donnees = [], $titre = 'Accueil') {
    // $model = new categorie(Flight::db());
    // $cat = $model->getListCategorie();
    Flight::render('partials/header', [], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}


Flight::route('/', function () {
    page('home', [], 'Accueil');
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $cat = categorie::parId($id);
    if (!$cat) { Flight::notFound(); return; }

    page('produits', [
        'titre'    => $cat['nom'],
        'produits' => produit::parCategorie($id),
    ], $cat['nom']);
});

Flight::route('/produits', function () {
    page('produits', [
        'titre'    => 'Tous les produits',
        'produits' => produit::tous(),
    ], 'Tous les produits');
});
Flight::start();