<?php

/**
 * Les visites guidées du musée.
 *
 * Chaque étape référence le titre exact d'une œuvre et le texte que le guide
 * lit au visiteur. La position est implicite : l'ordre du tableau.
 */

declare(strict_types=1);

return [
    [
        'titre' => 'Le tour des six salles',
        'description' => "Le parcours de référence : une œuvre par salle, du corps humain aux ondes gravitationnelles. Quarante-cinq minutes, six arrêts, une question à chaque étape.",
        'duree' => 45,
        'etapes' => [
            [
                'oeuvre' => 'CRISPR-Cas9 : le molécule qui devient ciseaux',
                'texteGuide' => "Bienvenue. Commençons par le corps, parce que tout le reste en découle. Une bactérie se défend très simplement : en conservant un fragment de virus dans son propre ADN. En 2012, Jennifer Doudna et Emmanuelle Charpentier comprennent que ce fragment peut être transformé en instructions, et que la machine qui l'exécute est une seule protéine. Ce qui était une défense devient un stylo. Voici la première question du parcours : quelle connaissance de base, dans votre métier, attend d'être transformée en outil ?",
            ],
            [
                'oeuvre' => 'Le rapport Stern : le prix du changement climatique chiffré',
                'texteGuide' => "Deuxième arrêt : une question économique. En 2006, Nicholas Stern demande ce que coûte l'attente. Sa réponse, qui est dix à vingt fois plus cher que l'action, change la langue du débat. Gardez cette méthode pour la suite du parcours : chaque salle pose le même genre de question, sous une autre forme.",
            ],
            [
                'oeuvre' => 'Le boson de Higgs : la particule qui donne la masse',
                'texteGuide' => "Troisième arrêt, l'espace. Pendant que l'humanité attend, elle mesure. En 1964, un physicien propose une particule qui manque au modèle ; en 2012, deux expériences indépendantes la voient, et annoncent leur résultat le même jour, à deux heures d'intervalle. Cette obstination a duré quarante-huit ans. Demandez-vous ce qui, dans votre vie, attend ce même délai.",
            ],
            [
                'oeuvre' => 'AlphaFold : la forme de deux cents millions de protéines',
                'texteGuide' => "Quatrième arrêt, le numérique. Un problème de biologie computationnelle résiste depuis cinquante ans. En 2020, une équipe le résout presque entièrement, puis met les résultats à disposition de tous, gratuitement. Notez le geste : ce n'est pas l'exploit qui compte le plus, c'est la mise à disposition.",
            ],
            [
                'oeuvre' => 'Le microcrédit : le prêt de la dernière chance',
                'texteGuide' => "Cinquième arrêt, la solidarité. En 1976, un économiste observe que les plus pauvres n'empruntent pas : ils n'empruntent pas, tout simplement. Ce n'est pas un problème de confiance, c'est un problème d'accès. À vous de jouer : quelle personne de votre entourage est aujourd'hui invisible pour les dispositifs existants ?",
            ],
            [
                'oeuvre' => 'Galaxy Zoo : des amateurs qui dessinent des galaxies',
                'texteGuide' => "Dernier arrêt, le hasard. Des astronomes n'ont pas le temps de classer des milliers de galaxies. Ils demandent à internet. Soixante-dix mille personnes répondent, et au passage découvrent des galaxies que personne n'avait repérées. La question finale du parcours est la plus simple : que se passe-t-il, dans votre métier, si vous allongiez le délai et laissiez plus de monde répondre ?",
            ],
        ],
    ],
    [
        'titre' => 'Cinquante ans de biologie',
        'description' => "Une visite courte et dense dans la salle Santé : comment la biologie est passée du livre à l'expérimentation, puis à l'ingénierie. Pour celles et ceux qui soignent, écrivent ou enseignent.",
        'duree' => 25,
        'etapes' => [
            [
                'oeuvre' => "L'ARN interférent : le silence comme outil",
                'texteGuide' => "Nous-Ne-grands commencement par le silence. En 1998, un champignon parasite et un ver de dix millimètres suffisent à révéler un mécanisme qui fera Nobel dix-huit ans plus tard. Retenez la méthode : une observation banale, un outil nouveau, une question bien posée.",
            ],
            [
                'oeuvre' => 'Les vaccins à ARN messager : la biologie dans la poste',
                'texteGuide' => "Le geste le plus rentable de la biologie moderne : une molécule instable, que le corps lit, recopie et détruit, et une industrie qui a su la produire à l'échelle du monde en quelques semaines. Ce qui a pris trente ans à devenir crédible a été déployé en deux cents jours. Notez le contraste : la crédibilité se gagne lentement, la mobilisation se fait vite.",
            ],
            [
                'oeuvre' => 'Les lymphocytes CAR-T : des soldats cellulaires contre le cancer',
                'texteGuide' => "Ici, la médecine devient de l'ingénierie : on fabrique un médicament à partir de cellules vivantes. Le prix reste élevé, l'accès reste limité. Gardez cette tension : une réussite technique est aussi une question de justice.",
            ],
            [
                'oeuvre' => 'CRISPR-Cas9 : le molécule qui devient ciseaux',
                'texteGuide' => "Le moment le plus probable pour trouver le geste le plus utile : un stylo qui réécrit le texte d'une cellule. Le musée l'expose comme une réussite parce qu'elle est à la portée d'un laboratoire de taille moyenne.",
            ],
            [
                'oeuvre' => 'La drépanocytose : le premier traitement par édition génique',
                'texteGuide' => "On termine par la première autorisation d'une édition génique pour une maladie humaine. Elle est récente, elle est coûteuse, et elle est réelle. Vous quittez cette salle avec une question : sur quoi voulez-vous être jugés dans cinq ans ?",
            ],
        ],
    ],
    [
        'titre' => 'Les chemins du hasard',
        'description' => "La salle des hasards heureux en cinq étapes : ce qui arrive quand on ouvre un problème au plus grand nombre, et ce que la science gagne en acceptant de ne pas tout prévoir.",
        'duree' => 20,
        'etapes' => [
            [
                'oeuvre' => 'Galaxy Zoo : des amateurs qui dessinent des galaxies',
                'texteGuide' => "Le point de départ est un manque : pas assez de bras pour classer des galaxies. La solution n'est pas un algorithme, c'est un tutoriel de trois questions. Souvent, l'innovation commence par rendre un problème simple à expliquer.",
            ],
            [
                'oeuvre' => 'Foldit : jouer pour résoudre une énigme',
                'texteGuide' => "Un jeu, trois dimensions, et des joueurs qui replient une protéine mieux que l'algorithme de référence. Retenez l'idée : l'intuition humaine et la machine ne se remplacent pas, elles se complètent.",
            ],
            [
                'oeuvre' => 'Le Materials Project : chercher un matériau parmi des millions',
                'texteGuide' => "Chercher avant de fabriquer. Quand on calcule au lieu d'expérimenter, on explore des millions de candidats au lieu de quelques dizaines. C'est une inversion de méthode, et elle change tout.",
            ],
            [
                'oeuvre' => 'Gravity Spy : écouter les ondes gravitationnelles',
                'texteGuide' => "L'astrophysique a un problème de tri : trop de signaux, trop peu de temps. Un jeu encore, et des volontaires qui finissent par voir ce que les algorithmes ne reconnaissaient pas.",
            ],
            [
                'oeuvre' => 'Einstein@Home : des ordinateurs dormants partout dans le monde',
                'texteGuide' => "Dernière étape : votre ordinateur, quand il ne fait rien. Des milliers de machines ordinaires ont contribué à la découverte des ondes gravitationnelles. Le musée vous demande de ne pas jeter ce temps perdu : il est peut-être déjà en train de travailler.",
            ],
        ],
    ],
    [
        'titre' => 'Le futur en construction',
        'description' => "Une visite dans le futur : dix-huit œuvres marquées « Imaginé », de 2027 à 2046. On y répond à la question centrale du musée : et vous, que construisez-vous ?",
        'duree' => 35,
        'etapes' => [
            [
                'oeuvre' => 'Le vaccin polygénique unique',
                'texteGuide' => "Première station : on ne vise plus un variant, on couvre un spectre. Trois mois gagnés, une industry's réponse qui change de nature. La question du musée : quel prix accepteriez-vous pour gagner trois mois ?",
            ],
            [
                'oeuvre' => 'La centrale de fusion de quartier',
                'texteGuide' => "Deuxième station : la fusion sort du laboratoire et entre dans le quartier. Ce n'est plus une énergie lointaine, c'est un service de proximité, avec sa chaleur, ses serres et son école.",
            ],
            [
                'oeuvre' => 'Le premier village permanent sur Mars',
                'texteGuide' => "Troisième station : on ne demande plus si l'on peut aller sur Mars, mais si l'on peut y vivre. Crèche, école, cuisine : la liste des besoins d'une communauté ne change pas, même quand la planète change.",
            ],
            [
                'oeuvre' => "L'IA souveraine du quartier",
                'texteGuide' => "Quatrième station : l'intelligence artificielle quitte le cloud. Chaque quartier garde la main sur ses données. La question n'est plus morale ou technique : elle est architecturale, et elle se décide dans les plans.",
            ],
            [
                'oeuvre' => 'Le budget participatif permanent',
                'texteGuide' => "Dernière station, et peut-être la plus importante : un budget, annuel, décentralisé, Indexé. La participation coûte cher en temps et en attention. C'est précisément pour cela qu'elle doit être protégée. Sortez du musée avec une dépense, pas seulement avec une idée.",
            ],
        ],
    ],
];
