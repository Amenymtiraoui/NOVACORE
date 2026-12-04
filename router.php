<?php

/**
 * Routeur du serveur de developpement PHP integre.
 *
 * Usage (sans Node.js, sans Apache) :
 *     php -S 127.0.0.1:8000 -t public router.php
 *
 * - les fichiers statiques existants dans public/ sont servis tels quels ;
 * - tout le reste est transmis a public/index.php (le front controller Symfony).
 *
 * Ce fichier n'est pas expose sur le web : il vit a la racine du projet.
 */

$publicDir = __DIR__ . '/public';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = urldecode($path);

// Fichier statique existant (assets compiles, images, robots.txt...) -> servi tel quel
$file = realpath($publicDir . $path);
if ($path !== '/' && $file !== false && is_file($file) && str_starts_with($file, realpath($publicDir))) {
    return false;
}

// Front controller Symfony
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = $publicDir . '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

require $publicDir . '/index.php';
