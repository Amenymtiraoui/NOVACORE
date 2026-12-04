<?php

/**
 * Les six salles du musée.
 *
 * Chaque salle porte une couleur d'ambiance, reprise dans la fiche des œuvres
 * et dans les illustrations générées.
 */

declare(strict_types=1);

return [
    [
        'slug' => 'sante',
        'nom' => 'Santé',
        'couleur' => '#7BE3C0',
        'description' => "Ce que l'humanité a appris à faire du corps humain et de la molécule : de l'édition génique à la biologie de synthèse, en passant par les vaccins qui ont changé d'échelle. Une salle où la recherche devient soin, et le soin devient culture.",
    ],
    [
        'slug' => 'climat-et-energie',
        'nom' => 'Climat et énergie',
        'couleur' => '#86E1FC',
        'description' => "Les décisions collectives qui ont changé le climat, les technologies qui ont changé la source, et les accidents qui ont changé de trajectoire. Une salle où l'on voit que la transition énergétique est autant une histoire humaine qu'une affaire d'ingénieurs.",
    ],
    [
        'slug' => 'espace',
        'nom' => 'Espace',
        'couleur' => '#C8B6FF',
        'description' => "Des radiotélescopes aux journeys vers Mars : tout ce que l'humanité a regardé au-delà de son atmosphère, et ce qu'elle a découvert en chemin. Une salle où l'on mesure l'échelle du possible.",
    ],
    [
        'slug' => 'numerique-et-ia',
        'nom' => 'Numérique et IA',
        'couleur' => '#FF9ECD',
        'description' => "La machine qui apprend, le réseau qui relie, l'écran qui devient le monde. Une salle sur les inventions qui transforment la façon dont on pense, on travaille et on se soigne.",
    ],
    [
        'slug' => 'solidarite-et-societe',
        'nom' => 'Solidarité et société',
        'couleur' => '#FFB38A',
        'description' => "Les lois, les conventions et les mouvements qui ont élargi le cercle de ceux qui comptent. Une salle sur ce qui se décide ensemble : les luttes, les grandes réformes et les gestes collectifs.",
    ],
    [
        'slug' => 'hasards-heureux',
        'nom' => 'Hasards heureux',
        'couleur' => '#D9F99D',
        'description' => "Les découvertes que personne n'attendait : le hasard qui frappe, la science ouverte, les gens ordinaires qui résolvent des problèmes extraordinaires. Une salle qui fait confiance à l'inattendu.",
    ],
];
