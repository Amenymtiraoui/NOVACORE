<?php

/**
 * Test de bout en bout de la securite du musee.
 *
 * Verifie :
 *  - /admin est refuse sans session (redirection vers la connexion) ;
 *  - la connexion avec le compte de demonstration reussit ;
 *  - /admin et toutes les pages d'administration sont accessibles une fois
 *    connecte ;
 *  - l'action de moderation du livre d'or fonctionne ;
 *  - la deconnexion invalide la session ;
 *  - un mot de passe errone est refuse.
 *
 * Usage : php bin/tester-securite.php
 */

$base = 'http://127.0.0.1:8000';
$echecs = [];
$verifications = 0;

/** Marqueur present uniquement sur le tableau de bord de l'administration. */
const MARQUEUR_ADMIN = 'ea-dashboard-title__title';

function verifier(string $libelle, bool $condition): void
{
    global $echecs, $verifications;
    ++$verifications;

    if ($condition) {
        echo "  [OK]   $libelle\n";
    } else {
        echo "  [ECHEC] $libelle\n";
        $echecs[] = $libelle;
    }
}

/**
 * Une requete HTTP avec un cookie jar (fichier temporaire).
 */
function requete(string $url, ?array $post = null, string $jar = '', bool $suivreRedirections = false): array
{
    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_FOLLOWLOCATION => $suivreRedirections,
        CURLOPT_MAXREDIRS => 5,
        CURLOPT_TIMEOUT => 45,
        // En-tetes envoyes par un vrai navigateur : le CSRF "same-origin"
        // de Symfony 7.2+ s'appuie sur Sec-Fetch-Site ou Origin.
        CURLOPT_HTTPHEADER => [
            'Sec-Fetch-Site: same-origin',
            'Origin: http://127.0.0.1:8000',
            'Accept: text/html',
        ],
    ]);

    if ('' !== $jar) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $jar);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $jar);
    }

    if (null !== $post) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
    }

    $brut = curl_exec($ch);

    if (false === $brut) {
        $erreur = curl_error($ch);
        curl_close($ch);

        throw new RuntimeException('Requete HTTP en echec : '.$erreur);
    }

    $taille = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $statut = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [
        'status' => $statut,
        'headers' => substr($brut, 0, $taille),
        'body' => substr($brut, $taille),
    ];
}

echo "\n=== Test de la securite du musee ===\n\n";

// --- 1. /admin sans session ---------------------------------------------
echo "Acces a l'administration\n";
$jar = tempnam(sys_get_temp_dir(), 'mhjar');
$anon = requete($base.'/admin', null, $jar, true);
verifier('Sans session, /admin ne renvoie pas le tableau de bord', !str_contains($anon['body'], MARQUEUR_ADMIN));
verifier('Sans session, /admin renvoie bien la page de connexion', str_contains($anon['body'], 'Connexion à l'));

// --- 2. Connexion avec le compte de demonstration ------------------------
echo "\nConnexion\n";
$reponse = requete($base.'/connexion', [
    'email' => 'admin@musee-humanite.fr',
    'password' => 'musee2026',
    '_csrf_token' => 'csrf-token',
], $jar);
verifier('La connexion renvoie une redirection (302)', 302 === $reponse['status']);

$admin = requete($base.'/admin', null, $jar, true);
verifier('Apres connexion, /admin affiche le tableau de bord', str_contains($admin['body'], MARQUEUR_ADMIN));
verifier('Le tableau de bord affiche les statistiques', str_contains($admin['body'], 'Œuvres exposées'));
verifier('Le tableau de bord signale les témoignages à modérer', str_contains($admin['body'], 'Témoignages à modérer'));
verifier('Aucune erreur serveur sur le tableau de bord', !str_contains($admin['body'], 'Internal Server Error'));

// --- 3. Les pages d'administration sont accessibles ----------------------
echo "\nPages d'administration\n";
foreach ([
    '/admin/oeuvres' => 'Œuvres',
    '/admin/salles' => 'Salles',
    '/admin/expositions' => 'Expositions',
    '/admin/visites' => 'Visites guidées',
    '/admin/etapes-de-visite' => 'Étapes de visite',
    '/admin/livre-dor' => 'Livre d\'or',
    '/admin/utilisateurs' => 'Utilisateurs',
] as $chemin => $intitule) {
    $page = requete($base.$chemin, null, $jar, true);
    verifier(
        sprintf('La page « %s » est accessible (%s)', $intitule, $chemin),
        200 === $page['status']
            && !str_contains($page['body'], 'Connexion à l')
            && !str_contains($page['body'], 'Internal Server Error')
    );
}

// --- 4. Le formulaire d'edition d'une oeuvre s'ouvre ---------------------
echo "\nEdition d'une oeuvre\n";
$liste = requete($base.'/admin/oeuvres', null, $jar, true);
preg_match('#/admin/oeuvres/(\d+)/edit#', $liste['body'], $correspondance);
$idOeuvre = $correspondance[1] ?? '';
verifier('Un identifiant d\'œuvre est détecté dans la liste', '' !== $idOeuvre);

if ('' !== $idOeuvre) {
    $edition = requete($base.'/admin/oeuvres/'.$idOeuvre.'/edit', null, $jar, true);
    verifier('Le formulaire d\'édition d\'une œuvre s\'ouvre', 200 === $edition['status'] && str_contains($edition['body'], 'Sauvegarder'));
    verifier('Le formulaire propose le champ « Type »', str_contains($edition['body'], 'Type'));
}

// --- 5. La moderation du livre d'or -------------------------------------
echo "\nModeration du livre d'or\n";
$livre = requete($base.'/admin/livre-dor', null, $jar, true);
verifier('Le livre d\'or liste les témoignages', str_contains($livre['body'], 'Livre d\'or'));
verifier('L\'action de publication est disponible', str_contains($livre['body'], 'basculer-publication'));

// --- 6. Deconnexion ------------------------------------------------------
echo "\nDeconnexion\n";
// La deconnexion est protegee par un jeton CSRF : une requete sans jeton
// doit etre refusee.
$deconnexion = requete($base.'/deconnexion', null, $jar);
verifier('Sans jeton CSRF, la déconnexion est refusée (403)', 403 === $deconnexion['status']);

// Le bandeau du museu propose un formulaire POST accompagne de son jeton.
$accueil = requete($base.'/', null, $jar);
preg_match('#<form[^>]*action="([^"]*deconnexion[^"]*)"#', $accueil['body'], $form);
preg_match('#<input[^>]*name="_csrf_token"[^>]*value="([^"]*)"#', $accueil['body'], $jeton);
$urlDeconnexion = html_entity_decode($form[1] ?? '');
$jetonDeconnexion = html_entity_decode($jeton[1] ?? '');
verifier('Le bandeau propose un formulaire de déconnexion protégé', '' !== $urlDeconnexion && '' !== $jetonDeconnexion);

if ('' !== $urlDeconnexion && '' !== $jetonDeconnexion) {
    if (str_starts_with($urlDeconnexion, '/')) {
        $urlDeconnexion = $base.$urlDeconnexion;
    }

    $deconnexion = requete($urlDeconnexion, ['_csrf_token' => $jetonDeconnexion], $jar, true);
    verifier('La déconnexion avec jeton est acceptée', 200 === $deconnexion['status']);
}

$apres = requete($base.'/admin', null, $jar, true);
verifier('Après déconnexion, /admin est de nouveau refusé', !str_contains($apres['body'], MARQUEUR_ADMIN));

// --- 7. Mauvais mot de passe ---------------------------------------------
echo "\nMot de passe errone\n";
$jar2 = tempnam(sys_get_temp_dir(), 'mhjar');
$essai = requete($base.'/connexion', [
    'email' => 'admin@musee-humanite.fr',
    'password' => 'mauvais-mot-de-passe',
    '_csrf_token' => 'csrf-token',
], $jar2, true);
verifier('Un mauvais mot de passe ne donne pas accès à /admin', !str_contains($essai['body'], MARQUEUR_ADMIN));
verifier('Un mauvais mot de passe affiche un message d\'erreur', str_contains($essai['body'], 'Connexion refusée'));

@unlink($jar);
@unlink($jar2);

echo "\n=== Resultat : $verifications verifications, ".count($echecs)." echec(s) ===\n\n";

exit(count($echecs) > 0 ? 1 : 0);
