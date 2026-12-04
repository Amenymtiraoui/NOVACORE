<?php

/**
 * Carte d'importation AssetMapper.
 *
 * - "path" est un chemin dans le systeme AssetMapper (voir "php bin/console debug:asset-map").
 * - "entrypoint" (JavaScript uniquement) indique un module utilise via la fonction Twig importmap().
 *
 * Aucun Node.js n'est necessaire : AssetMapper compile et versionne les assets tout seul.
 */

return [
    // Point d'entree JavaScript (Stimulus + Bootstrap)
    'app' => [
        'path' => './assets/app.js',
        'entrypoint' => true,
    ],

    // Feuille de style principale : tokens + base + composants (Bootstrap 5 importe en tete)
    // "type" => "css" : Symfony rend une vraie balise <link rel="stylesheet">
    // (et non un import JS, qui poserait un probleme de MIME et de flash de style).
    'app-css' => [
        'path' => './assets/styles/app.css',
        'type' => 'css',
        'entrypoint' => true,
    ],

    // Bootstrap 5.3 (bundle JS avec Popper) servi localement, hors ligne
    'bootstrap' => [
        'path' => './assets/vendor/bootstrap/bootstrap.bundle.min.js',
        'entrypoint' => true,
    ],

    '@hotwired/stimulus' => [
        'version' => '3.2.2',
    ],
    '@symfony/stimulus-bundle' => [
        'path' => './vendor/symfony/stimulus-bundle/assets/dist/loader.js',
    ],
];
