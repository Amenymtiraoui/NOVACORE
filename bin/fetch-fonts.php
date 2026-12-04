<?php

/**
 * Script de telechargement des polices Google (sous-ensembles latin / latin-ext)
 * et generation de assets/styles/fonts.css avec des chemins locaux.
 *
 * Usage : php bin/fetch-fonts.php
 * Les fichiers .woff2 sont stockes dans assets/styles/fonts/ et versionnes par AssetMapper.
 */

$root = dirname(__DIR__);
$ua = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0 Safari/537.36';
$url = 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap';

$fontDir = $root . '/assets/styles/fonts';
$cssFile = $root . '/assets/styles/fonts.css';

if (!is_dir($fontDir) && !mkdir($fontDir, 0775, true) && !is_dir($fontDir)) {
    fwrite(STDERR, "Impossible de creer $fontDir\n");
    exit(1);
}

$ctx = stream_context_create(['http' => ['header' => "User-Agent: $ua\r\n", 'timeout' => 45]]);
$css = @file_get_contents($url, false, $ctx);
if ($css === false) {
    fwrite(STDERR, "Telechargement de la CSS Google Fonts impossible.\n");
    exit(1);
}

// Decoupe en sous-ensembles : /* latin */ ... /* latin-ext */ ...
$parts = preg_split('#/\*\s*([a-z0-9\-\[\]]+)\s*\*/#i', $css, -1, PREG_SPLIT_DELIM_CAPTURE);

$out = "/* Polices auto-hebergees : Cormorant Garamond (titres) + Montserrat (textes).\n";
$out .= "   Sous-ensembles latin + latin-ext uniquement, pour rester leger.\n";
$out .= "   Genere par bin/fetch-fonts.php - aucune requete externe a l'execution. */\n\n";

$kept = 0;
for ($i = 1; $i < count($parts) - 1; $i += 2) {
    $subset = strtolower($parts[$i]);
    $block = $parts[$i + 1];

    if (!in_array($subset, ['latin', 'latin-ext'], true)) {
        continue;
    }

    if (!preg_match('#url\((https://[^)]+\.woff2)\)#', $block, $m)) {
        continue;
    }

    $remoteUrl = $m[1];
    $family = preg_match("#font-family:\s*'([^']+)'#", $block, $fm) ? $fm[1] : 'font';
    $weight = preg_match('#font-weight:\s*(\d+)#', $block, $wm) ? $wm[1] : '400';
    $style = preg_match('#font-style:\s*(\w+)#', $block, $sm) ? $sm[1] : 'normal';
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $family)) . '-' . $weight . '-' . $style . '-' . $subset . '.woff2';

    $target = $fontDir . '/' . $slug;
    if (!is_file($target)) {
        $data = @file_get_contents($remoteUrl, false, $ctx);
        if ($data === false) {
            fwrite(STDERR, "Echec du telechargement : $remoteUrl\n");
            continue;
        }
        file_put_contents($target, $data);
        printf("  %-60s %6.1f Ko\n", $slug, strlen($data) / 1024);
    }

    $block = str_replace($remoteUrl, './fonts/' . $slug, $block);
    $out .= trim($block) . "\n\n";
    ++$kept;
}

file_put_contents($cssFile, $out);

printf("\n%d polices ecrites dans assets/styles/fonts.css\n", $kept);
