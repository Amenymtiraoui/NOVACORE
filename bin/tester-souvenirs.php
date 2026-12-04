<?php

declare(strict_types=1);

/**
 * Contrôle de la page « Les souvenirs qui s'effacent » et de ses données (étape 7).
 *
 * Usage : php bin/tester-souvenirs.php
 *
 * Vérifie :
 *  - en HTTP réel : la page /souvenirs répond 200, affiche les 18 questions,
 *    les 18 œuvres voilées, le compteur, la case « tout révéler » et les liens
 *    de retour vers les œuvres réelles ;
 *  - sur les données : 18 questions, 4 propositions chacune, index de bonne
 *    réponse valide, 18 souvenirs distincts, correspondance exacte avec les
 *    œuvres futures et réelles présentes en base.
 *
 * Prérequis : le serveur de développement tourne sur http://127.0.0.1:8000.
 */

require dirname(__DIR__).'/vendor/autoload.php';

use App\Entity\Oeuvre;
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

function requete(string $url): array
{
    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTPHEADER => [
            'Sec-Fetch-Site: same-origin',
            'Accept: text/html',
        ],
    ]);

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

echo "\n=== Test des souvenirs qui s'effacent ===\n\n";

// --- 1. Contrôles HTTP sur /souvenirs --------------------------------------
echo "Page /souvenirs (HTTP)\n";

$reponse = requete($base.'/souvenirs');
$html = $reponse['body'];

verifier(
    'La page /souvenirs repond 200 sans erreur serveur',
    200 === $reponse['status'] && !str_contains($html, 'Internal Server Error')
);
verifier(
    'Le titre de la page mentionne Les souvenirs qui s\'effacent',
    str_contains($html, 'Les souvenirs qui s\'effacent')
);
verifier(
    'Les 18 questions du quiz sont presentes dans le document',
    18 === substr_count($html, 'class="mh-quiz__etape"')
);
verifier(
    'Les 18 oeuvres futures sont presentes avec l\'etat voile',
    18 === substr_count($html, 'data-souvenirs-target="memory"')
    && 18 === substr_count($html, 'mh-fuzzy')
);
verifier(
    'Le compteur des souvenirs restaures est affiche',
    str_contains($html, 'data-souvenirs-target="compteur"')
    && str_contains($html, 'Aucun souvenir restauré pour l\'instant.')
);
verifier(
    'La case a cocher « tout reveler » est presente',
    str_contains($html, 'id="mh-tout-reveler"')
    && str_contains($html, 'Tout révéler d\'un coup')
);
verifier(
    'Chaque question comporte un lien de retour vers une oeuvre reelle',
    18 === preg_match_all('#<p class="mh-quiz__origine">.*?href="/oeuvres/[^"]+"#s', $html)
);

// --- 2. Contrôles sur les données et la base ------------------------------
echo "\nDonnees du quiz et base\n";

/** @var list<array<string, mixed>> $questions */
$questions = require $racine.'/src/Data/souvenirs.php';
$oeuvresRepo = $em->getRepository(Oeuvre::class);
$futures = $oeuvresRepo->findImaginees();
$toutes = $oeuvresRepo->findByFiltres();

$futuresParSlug = [];
foreach ($futures as $oeuvre) {
    $futuresParSlug[$oeuvre->getSlug()] = $oeuvre;
}

$reellesParTitre = [];
foreach ($toutes as $oeuvre) {
    if (!$oeuvre->isImagine()) {
        $reellesParTitre[$oeuvre->getTitre()] = $oeuvre;
    }
}

verifier('Le fichier src/Data/souvenirs.php contient 18 questions', 18 === count($questions));
verifier('La base contient 18 oeuvres futures (Imagine)', 18 === count($futures));

$toutesQuatreReponses = true;
$tousIndexValides = true;
$tousSouvenirsEnBase = true;
$toutesReellesEnBase = true;
$souvenirsVus = [];

foreach ($questions as $entree) {
    $reponses = $entree['reponses'] ?? [];
    if (!is_array($reponses) || 4 !== count($reponses)) {
        $toutesQuatreReponses = false;
    }

    $index = $entree['bonneReponse'] ?? null;
    if (!is_int($index) || $index < 0 || $index >= count($reponses)) {
        $tousIndexValides = false;
    }

    $slug = (string) ($entree['souvenir'] ?? '');
    if ('' !== $slug) {
        $souvenirsVus[$slug] = true;
    }
    if (!isset($futuresParSlug[$slug])) {
        $tousSouvenirsEnBase = false;
    }

    $titreReel = (string) ($entree['oeuvreReelle'] ?? '');
    if (!isset($reellesParTitre[$titreReel])) {
        $toutesReellesEnBase = false;
    }
}

verifier('Chaque question propose exactement quatre reponses', $toutesQuatreReponses);
verifier('Chaque index de bonne reponse est compris dans les bornes', $tousIndexValides);
verifier('Les 18 souvenirs restaures sont tous distincts', 18 === count($souvenirsVus));
verifier('Chaque souvenir correspond a une oeuvre future presente en base', $tousSouvenirsEnBase);
verifier('Chaque oeuvre reelle citee existe en base comme fait reel', $toutesReellesEnBase);

echo "\n=== Resultat : $verifications verifications, ".count($echecs)." echec(s) ===\n\n";

exit(count($echecs) > 0 ? 1 : 0);
