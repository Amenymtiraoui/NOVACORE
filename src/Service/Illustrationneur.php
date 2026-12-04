<?php

namespace App\Service;

/**
 * Générateur d'illustrations originales du musée.
 *
 * Chaque œuvre reçoit une illustration SVG générée à partir de son slug :
 * la composition est déterministe (même slug = même image), entièrement
 * originale et libre de droits, pesant quelques kilo-octets.
 *
 * Le crédit affiché dans le musée est toujours :
 * « Illustration originale — Musée de l'Humanité ».
 */
class Illustrationneur
{
    /** Motifs disponibles pour une œuvre. */
    public const MOTIF_INVENTION = 'invention';
    public const MOTIF_DECOUVERTE = 'decouverte';
    public const MOTIF_INNOVATION = 'innovation';
    public const MOTIF_AVENTURE = 'aventure';
    public const MOTIF_SALLE = 'salle';

    public const LARGEUR = 800;
    public const HAUTEUR = 500;

    public function __construct(
        private readonly string $dossierCible = 'public/media',
    ) {
    }

    /**
     * Crée l'illustration d'une œuvre et renvoie son chemin relatif (depuis public/).
     */
    public function genererOeuvre(string $slug, string $couleur, string $motif): string
    {
        $dossier = $this->dossierCible.'/oeuvres';

        if (!is_dir($dossier) && !mkdir($dossier, 0775, true) && !is_dir($dossier)) {
            throw new \RuntimeException("Impossible de créer le dossier d'illustrations : $dossier");
        }

        $fichier = $dossier.'/'.$slug.'.svg';
        file_put_contents($fichier, $this->composer($slug, $couleur, $motif, 800, 500));

        return 'media/oeuvres/'.$slug.'.svg';
    }

    /**
     * Crée l'illustration d'une salle et renvoie son chemin relatif (depuis public/).
     */
    public function genererSalle(string $slug, string $couleur): string
    {
        $dossier = $this->dossierCible.'/salles';

        if (!is_dir($dossier) && !mkdir($dossier, 0775, true) && !is_dir($dossier)) {
            throw new \RuntimeException("Impossible de créer le dossier d'illustrations : $dossier");
        }

        $fichier = $dossier.'/'.$slug.'.svg';
        file_put_contents($fichier, $this->composer($slug, $couleur, $this->motifPourSalle($slug), 800, 500));

        return 'media/salles/'.$slug.'.svg';
    }

    /**
     * Choisit un motif pour une salle, de façon déterministe.
     *
     * Sans cela, les six salles afficheraient toutes la même silhouette et ne
     * se distingueraient que par leur couleur. Le motif est tiré du slug :
     * la même salle a donc toujours la même illustration.
     */
    private function motifPourSalle(string $slug): string
    {
        $motifs = [
            self::MOTIF_INVENTION,
            self::MOTIF_DECOUVERTE,
            self::MOTIF_INNOVATION,
            self::MOTIF_AVENTURE,
        ];

        return $motifs[crc32($slug) % count($motifs)];
    }

    /**
     * Compose le SVG complet.
     */
    private function composer(string $slug, string $couleur, string $motif, int $largeur, int $hauteur): string
    {
        $graine = crc32($slug);
        $aleatoire = $this->generateur($graine);

        $cx = $largeur / 2;
        $cy = $hauteur / 2;

        $second = $this->assombrir($couleur, 0.55);
        $troisieme = $this->assombrir($couleur, 0.25);

        $svg = [];
        $svg[] = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '.$largeur.' '.$hauteur.'" width="'.$largeur.'" height="'.$hauteur.'" role="img">';
        $svg[] = '  <title>'.htmlspecialchars($this->titre($slug), ENT_XML1 | ENT_QUOTES, 'UTF-8').'</title>';
        $svg[] = '  <defs>';
        $svg[] = '    <linearGradient id="fond" x1="0" y1="0" x2="1" y2="1">';
        $svg[] = '      <stop offset="0%" stop-color="#0b1220"/>';
        $svg[] = '      <stop offset="100%" stop-color="'.$second.'"/>';
        $svg[] = '    </linearGradient>';
        $svg[] = '    <radialGradient id="halo" cx="50%" cy="50%" r="50%">';
        $svg[] = '      <stop offset="0%" stop-color="'.$couleur.'" stop-opacity="0.55"/>';
        $svg[] = '      <stop offset="100%" stop-color="'.$couleur.'" stop-opacity="0"/>';
        $svg[] = '    </radialGradient>';
        $svg[] = '    <clipPath id="cadre"><rect width="'.$largeur.'" height="'.$hauteur.'"/></clipPath>';
        $svg[] = '  </defs>';
        $svg[] = '  <g clip-path="url(#cadre)">';
        $svg[] = '    <rect width="'.$largeur.'" height="'.$hauteur.'" fill="url(#fond)"/>';
        $svg[] = '    <circle cx="'.$cx.'" cy="'.$cy.'" r="'.(int) ($hauteur * 0.42).'" fill="url(#halo)"/>';

        // Étoiles / poussières lumineuses, positionnées de façon déterministe.
        $svg[] = '    <g fill="#ffffff">';
        for ($i = 0; $i < 46; ++$i) {
            $x = round($aleatoire() * $largeur, 1);
            $y = round($aleatoire() * $hauteur, 1);
            $r = round(0.6 + $aleatoire() * 1.8, 2);
            $opacite = round(0.06 + $aleatoire() * 0.34, 2);
            $svg[] = '      <circle cx="'.$x.'" cy="'.$y.'" r="'.$r.'" opacity="'.$opacite.'"/>';
        }
        $svg[] = '    </g>';

        // Orbites concentriques, légèrement inclinées.
        $svg[] = '    <g fill="none" stroke="'.$couleur.'" stroke-linecap="round">';
        $svg[] = '      <ellipse cx="'.$cx.'" cy="'.$cy.'" rx="'.(int) ($largeur * 0.36).'" ry="'.(int) ($largeur * 0.19).'" stroke-width="1.5" opacity="0.30" transform="rotate('.round(-18 + $aleatoire() * 36, 1).' '.$cx.' '.$cy.')"/>';
        $svg[] = '      <ellipse cx="'.$cx.'" cy="'.$cy.'" rx="'.(int) ($largeur * 0.29).'" ry="'.(int) ($largeur * 0.27).'" stroke-width="1.2" opacity="0.20" transform="rotate('.round(20 + $aleatoire() * 60, 1).' '.$cx.' '.$cy.')"/>';
        $svg[] = '      <circle cx="'.$cx.'" cy="'.$cy.'" r="'.(int) ($largeur * 0.22).'" stroke-width="1" opacity="0.14"/>';
        $svg[] = '    </g>';

        // Motif central. L'échelle varie légèrement d'une œuvre à l'autre :
        // deux œuvres de même type ne produisent jamais la même image.
        $echelle = round(0.86 + $aleatoire() * 0.3, 3);
        $svg[] = '    <g transform="translate('.$cx.' '.$cy.') scale('.$echelle.')" stroke="'.$couleur.'" fill="none" stroke-linecap="round" stroke-linejoin="round">';
        $svg[] = $this->motif($motif, $couleur);
        $svg[] = '    </g>';

        // Vignette + trait de pied.
        $svg[] = '    <rect x="0" y="'.($hauteur - 3).'" width="'.$largeur.'" height="3" fill="'.$couleur.'" opacity="0.45"/>';
        $svg[] = '  </g>';
        $svg[] = '</svg>';

        return implode("\n", $svg)."\n";
    }

    /**
     * Dessine le motif central correspondant au type d'œuvre.
     */
    private function motif(string $motif, string $couleur): string
    {
        $trait = 'stroke-width="3"';

        return match ($motif) {
            self::MOTIF_INVENTION => <<<SVG
        <g {$trait}>
          <path d="M-38 -22 a38 38 0 0 1 76 0 c0 24 -16 30 -22 42 h-32 c-6 -12 -22 -18 -22 -42 Z" opacity="0.9"/>
          <path d="M-20 30 h40 M-16 40 h32" opacity="0.9"/>
          <path d="M-58 -30 l-16 -16 M58 -30 l16 -16 M0 -70 v-18" opacity="0.5"/>
        </g>
        SVG,

            self::MOTIF_DECOUVERTE => <<<SVG
        <g {$trait}>
          <path d="M-72 0 a72 46 0 0 1 144 0 a72 46 0 0 1 -144 0" opacity="0.9"/>
          <circle cx="0" cy="0" r="24" opacity="0.95"/>
          <circle cx="0" cy="0" r="9" fill="{$couleur}" stroke="none"/>
          <path d="M0 -84 v-18 M-62 -62 l-13 -13 M62 -62 l13 -13" opacity="0.5"/>
        </g>
        SVG,

            self::MOTIF_INNOVATION => <<<SVG
        <g {$trait}>
          <path d="M-64 0 a64 64 0 1 1 64 -64 a48 48 0 1 1 -48 48 a36 36 0 1 1 36 -36 a24 24 0 1 1 -24 24" opacity="0.92"/>
          <circle cx="0" cy="0" r="6" fill="{$couleur}" stroke="none"/>
        </g>
        SVG,

            self::MOTIF_AVENTURE => <<<SVG
        <g {$trait}>
          <path d="M-70 54 C -30 10 10 30 40 -14 C 56 -38 66 -46 76 -50" stroke-dasharray="8 10" opacity="0.75"/>
          <ellipse cx="-52" cy="40" rx="16" ry="9" transform="rotate(-18 -52 40)" opacity="0.9"/>
          <ellipse cx="-14" cy="14" rx="16" ry="9" transform="rotate(-18 -14 14)" opacity="0.9"/>
          <ellipse cx="24" cy="-12" rx="16" ry="9" transform="rotate(-18 24 -12)" opacity="0.9"/>
          <path d="M62 -54 l18 -14 -6 22" opacity="0.9"/>
        </g>
        SVG,

            default => <<<SVG
        <g {$trait}>
          <path d="M-86 58 L0 -50 L86 58" opacity="0.85"/>
          <path d="M-70 58 h140" opacity="0.9"/>
          <path d="M-40 58 v-38 M0 58 v-38 M40 58 v-38" opacity="0.5"/>
          <circle cx="0" cy="-50" r="8" opacity="0.9"/>
        </g>
        SVG,
        };
    }

    /**
     * Pseudo-générateur déterministe (LCG) : même graine, même suite.
     *
     * @return callable():float
     */
    private function generateur(int $graine): callable
    {
        $etat = $graine & 0x7FFFFFFF;

        return static function () use (&$etat): float {
            $etat = (int) (($etat * 1103515245 + 12345) & 0x7FFFFFFF);

            return $etat / 0x7FFFFFFF;
        };
    }

    /**
     * Assombrit une couleur hexadécimale.
     */
    private function assombrir(string $hex, float $facteur): string
    {
        $hex = ltrim($hex, '#');

        if (3 !== strlen($hex)) {
            $hex = str_pad(substr($hex, 0, 6), 6, '0');
        }

        $r = (int) hexdec(substr($hex, 0, 2));
        $v = (int) hexdec(substr($hex, 2, 2));
        $b = (int) hexdec(substr($hex, 4, 2));

        $r = (int) round($r * $facteur);
        $v = (int) round($v * $facteur);
        $b = (int) round($b * $facteur);

        return sprintf('#%02x%02x%02x', max(0, $r), max(0, $v), max(0, $b));
    }

    /**
     * Transforme un slug en une légende lisible pour le titre du SVG.
     */
    private function titre(string $slug): string
    {
        $mots = explode('-', $slug);

        return ucfirst(implode(' ', $mots));
    }
}
