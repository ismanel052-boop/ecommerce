<?php
require __DIR__ . '/../vendor/autoload.php';
use app\controller;
use app\models\categorie;

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::set('flight.debug', true);

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

function page($vue, $donnees = [], $titre = 'Accueil') {
    Flight::render('partials/header', [], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}
function header(){
        $model = new categorie(Flight::db());
        $cat = $model->getListCategorie();
        Flight::render('header.php',['categorie'=> $cat]);   
}

Flight::route('/', function () {
    page('home', [], 'Accueil');
});

Flight::start();