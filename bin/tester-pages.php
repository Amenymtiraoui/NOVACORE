<?php

declare(strict_types=1);

/**
 * Contrôle des pages publiques du musée (étape 6).
 *
 * Usage : php bin/tester-pages.php
 *
 * Vérifie que chaque page du musée répond, que les filtres de la recherche et
 * de la frise produisent l'effet attendu, et que le dépôt d'un témoignage
 * dans le livre d'or fonctionne — le témoignage de test est supprimé à la fin,
 * la base reste dans son état d'origine.
 *
 * Prérequis : le serveur de développement tourne sur http://127.0.0.1:8000.
 */

require dirname(__DIR__).'/vendor/autoload.php';

use App\Entity\Temoignage;
use Symfony\Component\Dotenv\Dotenv;

$racine = dirname(__DIR__);
$base = 'http://127.0.0.1:8000';

(new Dotenv())->bootEnv($racine.'/.env');

$kernel = new App\Kernel($_SERVER['APP_ENV'] ?? 'dev', (bool) ($_SERVER['APP_DEBUG'] ?? false));
$kernel->boot();
$conteneur = $kernel->getContainer();
$em = $conteneur->get('doctrine')->getManager();

$verifications = 0;
$echecs = [];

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

function compter(string $html, string $motif): int
{
    return substr_count($html, $motif);
}

echo "\n=== Test des pages publiques du musee ===\n\n";

// --- 1. Toutes les pages repondent ----------------------------------------
echo "Pages\n";

$salles = $em->getRepository(App\Entity\Salle::class)->findAll();
$expositions = $em->getRepository(App\Entity\Exposition::class)->findAll();
$visites = $em->getRepository(App\Entity\Visite::class)->findAll();
$oeuvre = $em->getRepository(App\Entity\Oeuvre::class)->findOneBy(['annee' => 2012]) ?? $em->getRepository(App\Entity\Oeuvre::class)->findOneBy([], ['annee' => 'ASC']);

$pages = [
    '/' => 'l\'accueil',
    '/salles' => 'la liste des salles',
    '/salles/'.$salles[0]->getSlug() => 'une salle',
    '/oeuvres/'.$oeuvre->getSlug() => 'une oeuvre',
    '/frise' => 'la frise chronologique',
    '/visites' => 'la liste des visites',
    '/visites/'.$visites[0]->getSlug() => 'une visite guidee',
    '/expositions' => 'la liste des expositions',
    '/expositions/'.$expositions[0]->getSlug() => 'une exposition',
    '/insolite' => 'la collection insolite',
    '/recherche' => 'la recherche',
    '/livre-dor' => 'le livre d\'or',
    '/a-propos' => 'la page a propos',
];

foreach ($pages as $url => $libelle) {
    $reponse = requete($base.$url);
    verifier(
        sprintf('%s (%s) repond 200 sans erreur serveur', $libelle, $url),
        200 === $reponse['status'] && !str_contains($reponse['body'], 'Internal Server Error')
    );
}

// --- 2. Les adresses inconnues repondent 404 ------------------------------
echo "\nAdresses inconnues\n";

foreach (['/salles/inconnue', '/oeuvres/inconnue', '/visites/inconnue', '/expositions/inconnue'] as $url) {
    $reponse = requete($base.$url);
    verifier("$url repond 404", 404 === $reponse['status']);
}

// --- 3. La frise ----------------------------------------------------------
echo "\nFrise chronologique\n";

$frise = requete($base.'/frise');
$nombreOeuvres = compter($frise['body'], 'class="mh-timeline__item');
$total = (int) $em->getRepository(App\Entity\Oeuvre::class)->count([]);

verifier("La frise liste les $total oeuvres", $nombreOeuvres === $total);
verifier('La frise separe les faits reels et les souvenirs', str_contains($frise['body'], 'Souvenirs de 2046'));
verifier('La frise propose un filtre par salle', str_contains($frise['body'], 'name="salle"'));
verifier('La frise annonce la periode 2006-2046', str_contains($frise['body'], '2006') && str_contains($frise['body'], '2046'));

$salle = $salles[0];
$friseFiltre = requete($base.'/frise?salle='.$salle->getSlug());
$nombreFiltre = compter($friseFiltre['body'], 'class="mh-timeline__item');
$oeuvresDeLaSalle = $em->getRepository(App\Entity\Oeuvre::class)->count(['salle' => $salle]);

verifier(
    'Le filtre par salle ne garde que les oeuvres de la salle ('.$nombreFiltre.' contre '.$total.')',
    $nombreFiltre === $oeuvresDeLaSalle && $nombreFiltre < $total
);

// --- 4. La recherche -------------------------------------------------------
echo "\nRecherche\n";

$recherche = requete($base.'/recherche');
verifier('La recherche affiche la collection complete', compter($recherche['body'], 'mh-card mh-oeuvre-carte') === 12);
verifier('La recherche propose des filtres', str_contains($recherche['body'], 'name="type"') && str_contains($recherche['body'], 'name="origine"'));
verifier('La pagination est affichee', str_contains($recherche['body'], 'mh-pagination'));

$rechercheMot = requete($base.'/recherche?q=proteine');
$nombreMot = compter($rechercheMot['body'], 'mh-card mh-oeuvre-carte');
verifier("La recherche par mot-clic restreint la selection ($nombreMot resultats)", $nombreMot > 0 && $nombreMot < 12);

$rechercheSalle = requete($base.'/recherche?salle='.$salle->getSlug());
verifier(
    'La recherche par salle restreint la selection',
    compter($rechercheSalle['body'], 'mh-card mh-oeuvre-carte') <= $oeuvresDeLaSalle
);

$rechercheVide = requete($base.'/recherche?q=zzzzintrouvable');
verifier('Une recherche sans resultat propose une aide', str_contains($rechercheVide['body'], 'mh-empty'));

$rechercheInvalide = requete($base.'/recherche?anneeMin=abc&type=inexistant');
verifier('Une recherche avec des filtres invalides ne fait pas echouer la page', 200 === $rechercheInvalide['status']);

// --- 5. Le livre d'or ------------------------------------------------------
echo "\nLivre d'or\n";

$livre = requete($base.'/livre-dor');
verifier('Le livre d\'or affiche les temoignages publies', str_contains($livre['body'], 'mh-temoignage__citation'));
verifier('Le livre d\'or propose un formulaire de depot', str_contains($livre['body'], 'name="temoignage[pseudo]"'));
verifier('Le formulaire porte un jeton CSRF', str_contains($livre['body'], 'name="temoignage[_token]"'));

$jar = tempnam(sys_get_temp_dir(), 'mhjar');
$page = requete($base.'/livre-dor', null, $jar);
preg_match('#<input[^>]*name="temoignage\[_token\]"[^>]*value="([^"]*)"#', $page['body'], $jeton);
$valeurJeton = html_entity_decode($jeton[1] ?? '');

// Un depot incomplet doit etre refuse, et ne rien creer.
$avant = (int) $em->getRepository(Temoignage::class)->count([]);
$invalide = requete($base.'/livre-dor', [
    'temoignage[pseudo]' => '',
    'temoignage[message]' => '',
    'temoignage[_token]' => $valeurJeton,
], $jar, true);
$apres = (int) $em->getRepository(Temoignage::class)->count([]);

verifier('Un depot incomplet est refuse avec un message d\'erreur', str_contains($invalide['body'], 'mh-form-error'));
verifier('Un depot incomplet ne cree aucun temoignage', $avant === $apres);

// Un depot complet doit aboutir a une file de moderation.
$depot = requete($base.'/livre-dor', [
    'temoignage[pseudo]' => 'Testeur du musee',
    'temoignage[message]' => 'Message de verification automatique, supprime a la fin du test.',
    'temoignage[_token]' => $valeurJeton,
], $jar);

verifier('Un depot complet est accepte et redirige', 302 === $depot['status']);

$em->clear();
$nouveaux = $em->getRepository(Temoignage::class)->findBy(['pseudo' => 'Testeur du musee']);
verifier('Le temoignage depose entre en file de moderation', 1 === count($nouveaux));
verifier(
    'Le temoignage depose attend la relecture',
    isset($nouveaux[0]) && false === $nouveaux[0]->isValide()
);

// Nettoyage : la base doit retrouver son etat d'origine.
if ([] !== $nouveaux) {
    foreach ($nouveaux as $temoignage) {
        $em->remove($temoignage);
    }
    $em->flush();
}

$final = (int) $em->getRepository(Temoignage::class)->count([]);
verifier('Le temoignage de test a ete supprime', $final === $avant);

if ('' !== $jar && file_exists($jar)) {
    unlink($jar);
}

echo "\n=== Resultat : $verifications verifications, ".count($echecs)." echec(s) ===\n\n";

exit(count($echecs) > 0 ? 1 : 0);
