<?php

/**
 * Les expositions du musée.
 *
 * Une exposition permanente reste exposée ; une exposition éphémère occupe la
 * galerie entre deux dates. Le titre «oeuvres» liste les titres exacts des
 * œuvres à exposer : ils sont reliés aux entités lors du chargement.
 */

declare(strict_types=1);

use App\Enum\TypeExposition;

return [
    [
        'titre' => 'Les fondations du musée',
        'description' => "L'exposition d'ouverture : ce que l'humanité a appris à faire du vivant entre 2006 et aujourd'hui. Six salles, une seule question : comment a-t-on appris à se soigner ?",
        'type' => TypeExposition::Permanente,
        'dateDebut' => '2026-01-01',
        'dateFin' => null,
        'oeuvres' => [
            "L'ARN interférent : le silence comme outil",
            'CRISPR-Cas9 : le molécule qui devient ciseaux',
            'Les lymphocytes CAR-T : des soldats cellulaires contre le cancer',
            'Les vaccins à ARN messager : la biologie dans la poste',
            'La drépanocytose : le premier traitement par édition génique',
        ],
    ],
    [
        'titre' => 'Ce que le ciel nous a appris',
        'description' => "Des ondes radio venues du commencement de l'Univers à un hélicoptère posé sur Mars : la salle Espace en version longue, pour comprendre que l'inconnu est une matière première.",
        'type' => TypeExposition::Permanente,
        'dateDebut' => '2026-01-01',
        'dateFin' => null,
        'oeuvres' => [
            'La photo du commencement',
            'Le LHC s’allume',
            'Le boson de Higgs : la particule qui donne la masse',
            "L'ombre de M87 : la première image d'un trou noir",
            'Ingenuity : un hélicoptère sur Mars',
            "Le regard de l'infrarouge : les premières images du James Webb",
        ],
    ],
    [
        'titre' => 'Les machines qui apprennent',
        'description' => "Du téléphone à écran tactile aux modèles qui écrivent : la salle Numérique et IA se visitée à hauteur d'homme, avec ses réussites, ses dépendances et ses questions ouvertes.",
        'type' => TypeExposition::Permanente,
        'dateDebut' => '2026-01-01',
        'dateFin' => null,
        'oeuvres' => [
            "L'iPhone : le téléphone qui devient ordinateur",
            "Le graphène : une feuille d'atoms",
            "AlexNet : l'ordinateur qui apprend à voir",
            'AlphaGo : la machine qui joue',
            'AlphaFold : la forme de deux cents millions de protéines',
            'GPT-3 : une machine qui écrit',
            'ChatGPT : la conversation avec une machine',
        ],
    ],
    [
        'titre' => 'Réussir ensemble',
        'description' => "Un rapport, une convention, une loi, un pacte, un mécanisme mondial : la salle Solidarité et société montre que le collectif sait produire des règles, à condition de les défendre.",
        'type' => TypeExposition::Permanente,
        'dateDebut' => '2026-01-01',
        'dateFin' => null,
        'oeuvres' => [
            'Le microcrédit : le prêt de la dernière chance',
            'La convention des droits des personnes handicapées',
            'Les 17 objectifs de développement durable',
            'La loi pour la République numérique',
            "Le Pacte de Versailles de l'économie sociale et solidaire",
            "La loi AGEC : l'an anti-gaspillage",
            'COVAX : le vaccin pour tout le monde',
        ],
    ],
    [
        'titre' => 'Les hasards heureux',
        'description' => "La salle des inattendus : des amateurs qui dessinent des galaxies, des joueurs qui replient des protéines, des ordinateurs dormants qui écoutent l'Univers. Le hasard comme méthode.",
        'type' => TypeExposition::Permanente,
        'dateDebut' => '2026-01-01',
        'dateFin' => null,
        'oeuvres' => [
            'Galaxy Zoo : des amateurs qui dessinent des galaxies',
            'Foldit : jouer pour résoudre une énigme',
            'Le Materials Project : chercher un matériau parmi des millions',
            'Big Bell : la sonnerie de l’univers',
            'Gravity Spy : écouter les ondes gravitationnelles',
            'Einstein@Home : des ordinateurs dormants partout dans le monde',
        ],
    ],
    [
        'titre' => 'Une énergie à reconstruire',
        'description' => "Exposition éphémère de la salle Climat et énergie : de Stern à l'ignition, ce que deux décennies ont changé dans la manière de compter, de prévoir et de décider.",
        'type' => TypeExposition::Ephemere,
        'dateDebut' => '2026-03-01',
        'dateFin' => '2026-12-20',
        'oeuvres' => [
            'Le rapport Stern : le prix du changement climatique chiffré',
            'Gemasolar : le soleil qui se stocke',
            "L'accord de Paris : 1,5 degré devient un cap",
            'Le rapport spécial du GIEC : le compte à rebours',
            "L'ignition : la fusion nucléaire atteinte",
            'La loi APER : le droit au soleil',
        ],
    ],
    [
        'titre' => 'Le corps augmenté',
        'description' => "Exposition éphémère consacrée aux trois fictions de la salle Santé : ce que nos souvenirs du futur nous disent du corps de demain, et les questions qu'ils ouvrent.",
        'type' => TypeExposition::Ephemere,
        'dateDebut' => '2026-06-15',
        'dateFin' => '2027-03-01',
        'oeuvres' => [
            'Le vaccin polygénique unique',
            'Le jumeau numérique du corps',
            "L'imprimante de tissus sur mesure",
        ],
    ],
    [
        'titre' => 'Après 2046 : ce que nos souvenirs nous disent',
        'description' => "L'exposition la plus personnelle du musée : les dix-huit œuvres marquées « Imaginé », celles que nous avons ramenées de 2046 et dont le souvenir s'efface. Restaurer une œuvre, c'est répondre à une question.",
        'type' => TypeExposition::Ephemere,
        'dateDebut' => '2027-01-10',
        'dateFin' => '2046-12-31',
        'oeuvres' => [
            'Le vaccin polygénique unique',
            'Le jumeau numérique du corps',
            "L'imprimante de tissus sur mesure",
            'La centrale de fusion de quartier',
            "Le sable qui stocke l'énergie",
            'La feuille qui fabrique son oxygène',
            'L’ascenseur spatial orbital',
            'Le premier village permanent sur Mars',
            'Le télescope de la face cachée de la Lune',
            "L'IA souveraine du quartier",
            'Le réseau neuronal quantique',
            'La console sans écran',
            'Le revenu universel de la donnée',
            'Le budget participatif permanent',
            'Le tribunal de l’algorithme',
            "Le concours mondial de l'invention utile",
            'La loterie du savoir',
            'Le musée des trouvailles',
        ],
    ],
];
