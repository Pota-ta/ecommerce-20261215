<?php

require __DIR__ . '/../vendor/autoload.php';

Flight::set(
    'flight.views.path',
    __DIR__ . '/../app/views'
);

// Connexion à la base de données MySQL
Flight::register('db', 'PDO', [
    'mysql:host=localhost;dbname=ecommerce;charset=utf8mb4',
    'root',
    ''
], function ($pdo) {

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

});

// Fonction commune d'affichage des pages
function page($vue, $donnees = [])
{
    $categories = [];

    Flight::render(
        'partials/header',
        ['categories' => $categories],
        'header'
    );

    Flight::render(
        'partials/footer',
        [],
        'footer'
    );

    Flight::render(
        $vue,
        $donnees,
        'contenu'
    );

    Flight::render(
        'layout',
        ['titre' => $donnees['titre'] ?? 'E-commerce']
    );
}

// Route accueil
Flight::route('/', function () {

    page('home', [
        'titre' => 'Accueil'
    ]);

});

Flight::start();