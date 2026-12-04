<?php

/**
 * Contrôle qualité des contenus du musée.
 *
 * Usage : php bin/verifier-contenu.php
 *
 * Vérifie chaque œuvre et chaque salle :
 *  - aucun caractère d'une écriture étrangère (chinois, cyrillique, arabe...) ;
 *  - aucune intrusion d'anglais dans les textes français ;
 *  - toutes les clés obligatoires sont présentes ;
 *  - les œuvres de 2006 à 2026 ont une source, les œuvres futures sont marquées
 *    « Imaginé » et n'ont pas de source ;
 *  - les années sont comprises entre 2006 et 2046 ;
 *  - les titres et les slugs sont uniques.
 */

declare(strict_types=1);

require dirname(__DIR__).'/vendor/autoload.php';

$racine = dirname(__DIR__);
$dossiers = [
    $racine.'/src/DataFixtures/data/salles.php',
    $racine.'/src/DataFixtures/data/oeuvres',
];

$erreurs = [];
$verifications = 0;

function echec(string $message): void
{
    global $erreurs;
    $erreurs[] = $message;
    echo "  [ECHEC] $message\n";
}

function ok(string $message): void
{
    global $verifications;
    ++$verifications;
    echo "  [OK]   $message\n";
}

// --- Expressions étrangères non autorisées --------------------------------
$ecrituresEtranger = [
    'chinois' => '/[\x{4E00}-\x{9FFF}\x{3400}-\x{4DBF}]/u',
    'japonais' => '/[\x{3040}-\x{30FF}]/u',
    'coreen' => '/[\x{AC00}-\x{D7AF}]/u',
    'cyrillique' => '/[\x{0400}-\x{04FF}]/u',
    'arabe' => '/[\x{0600}-\x{06FF}]/u',
    'hebreu' => '/[\x{0590}-\x{05FF}]/u',
    'devanagari' => '/[\x{0900}-\x{097F}]/u',
    'grec' => '/[\x{0370}-\x{03FF}]/u',
];

// --- Mots anglais frequent (controle cible) ------------------------------
$motsAnglais = [
    'the', 'and', 'with', 'from', 'that', 'this', 'have', 'will', 'become', 'team',
    'which', 'their', 'there', 'about', 'people', 'years', 'first', 'second', 'third',
    'after', 'before', 'during', 'while', 'where', 'world', 'life', 'works', 'study',
    'shows', 'made', 'find', 'using', 'based', 'called', 'known', 'used', 'new',
    'found', 'gives', 'becomes', 'means', 'enough', 'whole', 'until', 'again',
    'shaped', 'discover', 'discovery', 'today', 'simply', 'really', 'actually',
    'responsibilities', 'successes', 'credited', 'costado', 'doubts', 'oxides',
    'deadline', 'feedback', 'homepage', 'meeting', 'webinar', 'roadmap',
];

/**
 * Noms propres et denominations officielles legitimes en anglais :
 * ils sont retires du texte avant le controle des mots anglais.
 */
$nomsPropres = [
    'Between the Lines', 'DeepMind', 'OpenAI', 'Foldit', 'Zooniverse', 'Einstein@Home',
    'Gravity Spy', 'Galaxy Zoo', 'Big Bell', 'AskAP', 'ASKAP', 'BOINC', 'LIGO',
    'Virgo', 'NASA', 'ESA', 'CSA', 'JPL', 'CERN', 'COBE', 'SDSS', 'ATLAS', 'CMS',
    'ImageNet', 'NIPS', 'Nature', 'Science', 'Gavi', 'CEPI', 'COVAX', 'ACTS',
    'Applied', 'Intelligence', 'Institute', 'Bayes', 'Physics', 'Letters',
    'Monthly', 'Notices', 'Royal', 'Astronomical', 'Society', 'Proceedings',
    'National', 'Academy', 'Sciences', 'Proceedings', 'Physical', 'Review',
    'Classical', 'Quantum', 'Gravity', 'APL', 'Materials', 'Project',
];

// =====================================================================
echo "\n=== Verification des contenus du musee ===\n\n";

// --- Salles ----------------------------------------------------------------
echo "Salles\n";
$salles = require $racine.'/src/DataFixtures/data/salles.php';

if (6 !== count($salles)) {
    echec('Le musée doit compter 6 salles, '.count($salles).' trouvées.');
} else {
    ok('6 salles sont déclarées');
}

$clesSalle = ['slug', 'nom', 'couleur', 'description'];

foreach ($salles as $salle) {
    foreach ($clesSalle as $cle) {
        if (!array_key_exists($cle, $salle)) {
            echec('Salle '.$salle['nom'].' : clé manquante « '.$cle.' »');
        }
    }

    if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $salle['couleur'] ?? '')) {
        echec('Salle '.$salle['nom'].' : couleur hexadécimale invalide.');
    }
}

// --- Oeuvres ---------------------------------------------------------------
echo "\nOeuvres\n";
$fichiers = glob($racine.'/src/DataFixtures/data/oeuvres/*.php') ?: [];
sort($fichiers);

$oeuvres = [];
foreach ($fichiers as $fichier) {
    $nomFichier = basename($fichier, '.php');

    foreach (require $fichier as $oeuvre) {
        $oeuvre['_fichier'] = $nomFichier;
        $oeuvres[] = $oeuvre;
    }
}

ok(count($oeuvres).' œuvres chargées depuis '.count($fichiers).' fichier(s)');

$clesObligatoires = [
    'titre', 'annee', 'resume', 'histoire', 'auteur', 'type', 'origine',
    'texteAlternatif', 'source', 'actionProposee',
];

$titres = [];
$slugs = [];

foreach ($oeuvres as $index => $oeuvre) {
    $etiquette = ($oeuvre['titre'] ?? 'titre manquant').' ('.($oeuvre['_fichier'] ?? '?').')';

    foreach ($clesObligatoires as $cle) {
        if (!array_key_exists($cle, $oeuvre)) {
            echec("$etiquette : clé manquante « $cle »");
        }
    }

    // Année
    $annee = $oeuvre['annee'] ?? 0;
    if ($annee < 2006 || $annee > 2046) {
        echec("$etiquette : année $annee hors de la plage 2006-2046");
    }

    // Cohérence réel / imagination
    $estFuture = $annee > 2026;
    $imagine = (bool) ($oeuvre['imagine'] ?? false);
    $source = $oeuvre['source'] ?? null;

    if ($estFuture && !$imagine) {
        echec("$etiquette : œuvre future non marquée « Imaginé »");
    }

    if (!$estFuture && $imagine) {
        echec("$etiquette : œuvre réelle marquée « Imaginé »");
    }

    if (!$estFuture && (null === $source || '' === trim((string) $source))) {
        echec("$etiquette : œuvre réelle sans source");
    }

    if ($estFuture && null !== $source && '' !== trim((string) $source)) {
        echec("$etiquette : œuvre imaginée avec une source");
    }

    // Unicité
    $titre = $oeuvre['titre'] ?? '';
    if (isset($titres[$titre])) {
        echec("$etiquette : titre déjà utilisé");
    }
    $titres[$titre] = true;

    $slug = strtolower(iconv('UTF-8', 'ASCII//TRANSLIT', (string) $titre) ?: $titre);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
    $slug = trim($slug, '-');
    if (isset($slugs[$slug])) {
        echec("$etiquette : slug déjà utilisé ($slug)");
    }
    $slugs[$slug] = true;

    // Contrôle des écritures étrangères et des intrusions d'anglais
    foreach (['resume', 'histoire', 'actionProposee', 'texteAlternatif', 'titre', 'auteur'] as $cle) {
        $texte = (string) ($oeuvre[$cle] ?? '');

        foreach ($ecrituresEtranger as $nomEcriture => $motif) {
            if (preg_match($motif, $texte)) {
                echec("$etiquette : caractère d'écriture $nomEcriture dans « $cle »");
            }
        }

        if (preg_match('/[\x{2026}\x{2027}]/u', $texte)) {
            echec("$etiquette : caractère de remplacement dans « $cle »");
        }

        // Les mots anglais ne sont contrôlés que dans les textes rédigés :
        // les titres et les noms d'auteur peuvent légitimement contenir de l'anglais.
        if (!in_array($cle, ['resume', 'histoire', 'actionProposee', 'texteAlternatif'], true)) {
            continue;
        }

        $texteNettoye = $texte;
        foreach ($nomsPropres as $nomPropre) {
            $texteNettoye = str_ireplace($nomPropre, '', $texteNettoye);
        }

        foreach ($motsAnglais as $mot) {
            if (preg_match('/\b'.preg_quote($mot, '/').'\b/i', $texteNettoye)) {
                echec("$etiquette : mot anglais « $mot » dans « $cle »");
            }
        }
    }
}

// --- Expositions ----------------------------------------------------------
echo "\nExpositions\n";
$expositions = require $racine.'/src/DataFixtures/data/expositions.php';

if (count($expositions) < 4) {
    echec('Au moins 4 expositions sont attendues.');
} else {
    ok(count($expositions).' expositions déclarées');
}

foreach ($expositions as $exposition) {
    foreach (['titre', 'description', 'type', 'dateDebut', 'dateFin', 'oeuvres'] as $cle) {
        if (!array_key_exists($cle, $exposition)) {
            echec('Exposition '.($exposition['titre'] ?? '?').' : clé manquante « '.$cle.' »');
        }
    }

    foreach (['titre', 'description'] as $cle) {
        $texte = (string) ($exposition[$cle] ?? '');

        foreach ($ecrituresEtranger as $nomEcriture => $motif) {
            if (preg_match($motif, $texte)) {
                echec("Exposition ".($exposition['titre'] ?? '?')." : caractère d'écriture $nomEcriture");
            }
        }
    }
}

// --- Visites ---------------------------------------------------------------
echo "\nVisites\n";
$visites = require $racine.'/src/DataFixtures/data/visites.php';

if (count($visites) < 3) {
    echec('Au moins 3 visites guidées sont attendues.');
} else {
    ok(count($visites).' visites guidées déclarées');
}

foreach ($visites as $visite) {
    foreach (['titre', 'description', 'duree', 'etapes'] as $cle) {
        if (!array_key_exists($cle, $visite)) {
            echec('Visite '.($visite['titre'] ?? '?').' : clé manquante « '.$cle.' »');
        }
    }

    if (count($visite['etapes'] ?? []) < 3) {
        echec('Visite '.($visite['titre'] ?? '?').' : moins de 3 étapes');
    }

    foreach ($visite['etapes'] ?? [] as $etape) {
        foreach (['oeuvre', 'texteGuide'] as $cle) {
            if (!array_key_exists($cle, $etape)) {
                echec('Visite '.($visite['titre'] ?? '?').' : étape sans clé « '.$cle.' »');
            }
        }

        $texte = (string) ($etape['texteGuide'] ?? '');

        foreach ($ecrituresEtranger as $nomEcriture => $motif) {
            if (preg_match($motif, $texte)) {
                echec('Visite '.($visite['titre'] ?? '?')." : caractère d'écriture $nomEcriture dans un texte de guide");
            }
        }

        foreach ($motsAnglais as $mot) {
            if (preg_match('/\b'.preg_quote($mot, '/').'\b/i', $texte)) {
                echec('Visite '.($visite['titre'] ?? '?')." : mot anglais « $mot » dans un texte de guide");
            }
        }
    }
}

// --- Textes de l'interface ------------------------------------------------
echo "\nTextes de l'interface\n";

/**
 * Mots qui n'appartiennent pas au vocabulaire français du musée.
 *
 * La liste est volontairement courte et non ambiguë : on ne contrôle que les
 * mots qui n'ont pas de sens français, afin de ne pas crier au loup sur un
 * identifiant technique légitime.
 */
$vocabulaireEtranger = [
    'responsibilities' => 'responsabilités',
    'successes' => 'succès',
    'credited' => 'crédité',
    'costado' => 'coûté',
    'doubts' => 'doutes',
    'oxides' => 'inventé',
    'deadline' => 'échéance',
    'feedback' => 'retour',
    'homepage' => 'page d’accueil',
    'webinar' => 'webinaire',
    'roadmap' => 'feuille de route',
    'check-out' => 'départ',
];

/**
 * Ne contrôle que le texte visible d'un gabarit.
 *
 * Les expressions Twig ({{ ... }}, {% ... %}) et les commentaires sont retirés
 * : ils contiennent des identifiants techniques legitimes (app_login,
 * dashboard, manager...) qui ne sont pas du texte francais.
 */
function texteVisible(string $contenu): string
{
    $texte = preg_replace('/\{#.*?#\}/s', ' ', $contenu) ?? $contenu;
    $texte = preg_replace('/\{\{.*?\}\}/s', ' ', $texte) ?? $texte;
    $texte = preg_replace('/\{%.*?%\}/s', ' ', $texte) ?? $texte;
    $texte = strip_tags($texte);

    return html_entity_decode($texte, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

$erreursVocabulaire = 0;
$textesControles = 0;

$gabarits = [];
$iterateur = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($racine.'/templates', FilesystemIterator::SKIP_DOTS)
);
foreach ($iterateur as $fichier) {
    if ($fichier->isFile() && str_ends_with($fichier->getFilename(), '.twig')) {
        $gabarits[] = $fichier->getPathname();
    }
}
sort($gabarits);

foreach ($gabarits as $gabarit) {
    ++$textesControles;
    $texte = texteVisible((string) file_get_contents($gabarit));

    foreach ($vocabulaireEtranger as $mot => $suggestion) {
        if (preg_match('/\b'.preg_quote($mot, '/').'\b/i', $texte)) {
            echec('Gabarit '.basename($gabarit)." : mot « $mot » dans le texte visible (préférer « $suggestion »)");
            ++$erreursVocabulaire;
        }
    }
}

// Le README et le code PHP portent eux aussi du texte rédigé.
$autresTextes = [$racine.'/README.md'];
foreach (['src', 'bin'] as $dossier) {
    $iterateur = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($racine.'/'.$dossier, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($iterateur as $fichier) {
        if ($fichier->isFile() && str_ends_with($fichier->getFilename(), '.php')) {
            $autresTextes[] = $fichier->getPathname();
        }
    }
}

// La documentation du projet (dossier docs/) est rédigée elle aussi.
if (is_dir($racine.'/docs')) {
    $iterateur = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($racine.'/docs', FilesystemIterator::SKIP_DOTS)
    );
    foreach ($iterateur as $fichier) {
        if ($fichier->isFile() && str_ends_with($fichier->getFilename(), '.md')) {
            $autresTextes[] = $fichier->getPathname();
        }
    }
}

foreach ($autresTextes as $fichier) {
    // Le script qui contient lui-même la liste des mots bannis ne peut pas
    // être contrôlé : il les cite par définition.
    if (basename($fichier) === 'verifier-contenu.php') {
        continue;
    }

    ++$textesControles;
    $texte = (string) file_get_contents($fichier);

    foreach ($vocabulaireEtranger as $mot => $suggestion) {
        if (preg_match('/\b'.preg_quote($mot, '/').'\b/i', $texte)) {
            echec(basename($fichier)." : mot « $mot » (préférer « $suggestion »)");
            ++$erreursVocabulaire;
        }
    }
}

if (0 === $erreursVocabulaire) {
    ok("$textesControles textes d’interface exempts de vocabulaire étranger");
}

// --- Documentation du design system ---------------------------------------
echo "\nDocumentation du design system\n";

$dossierDesign = $racine.'/design-system';

if (!is_dir($dossierDesign)) {
    echec('Le dossier design-system/ est introuvable.');
} else {
    $fichesDesign = [];
    $iterateur = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dossierDesign, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($iterateur as $fichier) {
        if ($fichier->isFile() && str_ends_with($fichier->getFilename(), '.md')) {
            $fichesDesign[] = $fichier->getPathname();
        }
    }
    sort($fichesDesign);

    $erreursDesign = 0;

    foreach ($fichesDesign as $fichier) {
        $nom = basename($fichier);
        $texte = (string) file_get_contents($fichier);

        foreach ($ecrituresEtranger as $nomEcriture => $motif) {
            if (preg_match($motif, $texte)) {
                echec("$nom : caractère d'écriture $nomEcriture dans la documentation");
                ++$erreursDesign;
            }
        }

        foreach ($vocabulaireEtranger as $mot => $suggestion) {
            if (preg_match('/\b'.preg_quote($mot, '/').'\b/i', $texte)) {
                echec("$nom : mot « $mot » (préférer « $suggestion »)");
                ++$erreursDesign;
            }
        }

        // Les fragments de code sont des identifiants techniques (noms de
        // classes, pseudo-éléments CSS) : ils ne relèvent pas du vocabulaire.
        $prose = preg_replace('/```.*?```/s', ' ', $texte) ?? $texte;
        $prose = preg_replace('/`[^`]*`/', ' ', $prose) ?? $prose;

        foreach ($motsAnglais as $mot) {
            if (preg_match('/\b'.preg_quote($mot, '/').'\b/i', $prose)) {
                echec("$nom : mot anglais « $mot » dans la documentation");
                ++$erreursDesign;
            }
        }
    }

    if (0 === $erreursDesign) {
        ok(count($fichesDesign).' fiches de page exemptes de contamination');
    }

    // Chaque page du musée doit avoir sa fiche de conception.
    $pagesAttendues = [
        'accueil.md' => '/',
        'salle.md' => '/salles',
        'fiche-oeuvre.md' => '/oeuvres',
        'frise.md' => '/frise',
        'visite.md' => '/visites',
        'exposition.md' => '/expositions',
        'insolite.md' => '/insolite',
        'recherche.md' => '/recherche',
        'livre-dor.md' => '/livre-dor',
        'a-propos.md' => '/a-propos',
        'souvenirs.md' => '/souvenirs',
    ];

    foreach (array_keys($pagesAttendues) as $fiche) {
        if (file_exists($dossierDesign.'/musee-humanite/pages/'.$fiche)) {
            ok("Fiche de conception présente : $fiche");
        } else {
            echec("Fiche de conception manquante : $fiche");
        }
    }
}

// --- Contrôles globaux ----------------------------------------------------
echo "\nCouverture\n";

$parSalle = [];
foreach ($oeuvres as $oeuvre) {
    $parSalle[$oeuvre['_fichier']] = ($parSalle[$oeuvre['_fichier']] ?? 0) + 1;
}

foreach ($salles as $salle) {
    $attendu = $salle['slug'];
    $trouve = null;

    foreach (array_keys($parSalle) as $fichier) {
        if (str_replace('-', '_', $attendu) === str_replace('-', '_', $fichier)) {
            $trouve = $fichier;
        }
    }

    if (null === $trouve) {
        echec("Salle « {$salle['nom']} » : aucun fichier d'œuvres correspondant ({$attendu}.php)");
    } elseif (($parSalle[$trouve] ?? 0) < 8) {
        echec("Salle « {$salle['nom']} » : seulement {$parSalle[$trouve]} œuvres (8 minimum)");
    } else {
        ok("Salle « {$salle['nom']} » : {$parSalle[$trouve]} œuvres");
    }
}

$reelles = count(array_filter($oeuvres, fn ($o) => $o['annee'] <= 2026));
$imaginees = count($oeuvres) - $reelles;
$insolites = count(array_filter($oeuvres, fn ($o) => !empty($o['insolite'])));

echo "\n  Total        : ".count($oeuvres)." œuvres\n";
echo "  Faits réels  : $reelles (2006-2026, avec source)\n";
echo "  Fictions     : $imaginees (2027-2046, marquées « Imaginé »)\n";
echo "  Insolites    : $insolites\n";

if (count($oeuvres) < 30) {
    echec('Le musée doit compter au moins 30 œuvres.');
} else {
    ok(count($oeuvres).' œuvres : le minimum de 30 est atteint');
}

if ($reelles < 20) {
    echec('Au moins 20 œuvres réelles sourcées sont attendues.');
} else {
    ok("$reelles œuvres réelles sourcées");
}

if ($imaginees < 10) {
    echec('Au moins 10 œuvres imaginées sont attendues.');
} else {
    ok("$imaginees œuvres imaginées");
}

if ($insolites < 8) {
    echec('Au moins 8 œuvres insolites sont attendues.');
} else {
    ok("$insolites œuvres insolites");
}

echo "\n=== Resultat : $verifications verifications, ".count($erreurs)." echec(s) ===\n\n";

exit(count($erreurs) > 0 ? 1 : 0);
