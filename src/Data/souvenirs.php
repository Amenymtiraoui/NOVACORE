<?php

/**
 * Le quiz « Souvenirs qui s'effacent ».
 *
 * Le musée montre deux collections : les faits réels de 2006 à 2026, et les
 * fictions de 2027 à 2046. Les fictions sont floues tant que le visiteur ne
 * les a pas restaurées.
 *
 * Chaque question porte sur une œuvre réelle de la collection. Une bonne
 * réponse restaure un souvenir : le voile qui le recouvre se lève, et le
 * compteur du musée avance d'une unité.
 *
 * Structure d'une question :
 *   - `question`     : l'énoncé, tel qu'il est lu à l'écran ;
 *   - `reponses`     : quatre propositions, la première n'est pas forcément
 *                      la bonne ;
 *   - `bonneReponse` : l'index de la bonne proposition dans `reponses` ;
 *   - `explication`  : la réponse expliquée, lue après le choix du visiteur ;
 *   - `souvenir`     : le slug de l'œuvre future restaurée par cette question ;
 *   - `oeuvreReelle` : le titre de l'œuvre réelle sur laquelle la question
 *                      s'appuie, pour le lien de retour.
 */

declare(strict_types=1);

return [
    [
        'question' => 'En 2012, Jennifer Doudna et Emmanuelle Charpentier montrent qu\'un mécanisme de défense des bactéries peut être transformé en outil. Quel outil est né de ces travaux ?',
        'reponses' => [
            'Un outil de coupure précise de l\'ADN, CRISPR-Cas9',
            'Un microscope capable de filmer une molécule en mouvement',
            'Un accélérateur de particules pour faire collide des atomes',
            'Un séquenceur capable de lire un million de génomes par jour',
        ],
        'bonneReponse' => 0,
        'explication' => 'CRISPR-Cas9 est d\'abord un système de défense des bactéries contre les virus. En 2012, deux chercheuses montrent qu\'on peut le rediriger vers un gène choisi. Publié dans Science, le travail ouvre l\'ère de l\'édition génique.',
        'souvenir' => 'le-vaccin-polygenique-unique',
        'oeuvreReelle' => 'CRISPR-Cas9 : le molécule qui devient ciseaux',
    ],
    [
        'question' => 'En 2020, une équipe de DeepMind publie une méthode qui prédit la forme de deux cents millions de protéines. Quelle technique rend cela possible ?',
        'reponses' => [
            'L\'apprentissage automatique, par comparaison de structures connues',
            'La cristallographie par rayons X, avec un détecteur plus puissant',
            'La microscopie électronique, appliquée à chaque protéine',
            'La simulation sur un seul supercalculateur',
        ],
        'bonneReponse' => 0,
        'explication' => 'AlphaFold utilise l\'apprentissage automatique : le modèle compare des millions de structures connues avant de prédire la suivante. Ses résultats sont publiés dans Nature en 2021 et mis à disposition de tous, gratuitement.',
        'souvenir' => 'le-jumeau-numerique-du-corps',
        'oeuvreReelle' => 'AlphaFold : la forme de deux cents millions de protéines',
    ],
    [
        'question' => 'En 2020, des vaccins sont mis à disposition qui ne contiennent pas le virus, mais seulement une instruction de fabrication. Comment appelle-t-on cette technique ?',
        'reponses' => [
            'L\'ARN messager',
            'L\'ARN interférent',
            'Le vecteur viral',
            'La protéine recombinante',
        ],
        'bonneReponse' => 0,
        'explication' => 'Un vaccin à ARN messager transporte une instruction que la cellule lit pour fabriquer elle-même la substance qui déclenche la réponse immunitaire. Aucune tête de virus n\'est nécessaire.',
        'souvenir' => 'l-imprimante-de-tissus-sur-mesure',
        'oeuvreReelle' => 'Les vaccins à ARN messager : la biologie dans la poste',
    ],
    [
        'question' => 'En 2006, Nicholas Stern chiffre le coût de l\'attente face au changement climatique. Quelle conclusion fait-il ressortir ?',
        'reponses' => [
            'Agir maintenant coûte dix à vingt fois moins cher qu\'attendre',
            'Le changement climatique ne peut pas être chiffré',
            'L\'adaptation coûtera plus cher que la prévention',
            'Les États-Unis devraient financer seuls la recherche',
        ],
        'bonneReponse' => 0,
        'explication' => 'Le rapport Stern a changé la langue du débat climatique : il a fait du chiffre un argument, et non plus une simple projection. Le rapport spécial du GIEC de 2018 prolongera cette démarche.',
        'souvenir' => 'la-feuille-qui-fabrique-son-oxygene',
        'oeuvreReelle' => 'Le rapport Stern : le prix du changement climatique chiffré',
    ],
    [
        'question' => 'En Andalousie, une centrale mise en service en 2011 range la chaleur du jour pour la relâcher la nuit. Quelle technique y est employée ?',
        'reponses' => [
            'Le stockage thermique à concentration, avec des sels fondus',
            'Les cellules photovoltaïques à couche mince',
            'Les turbines à gaz à cycle combiné',
            'La production d\'hydrogène par électrolyse de l\'eau',
        ],
        'bonneReponse' => 0,
        'explication' => 'Gemasolar, près de Séville, est l\'une des premières centrales solaires à concentration à fonctionner la nuit grâce à un stockage de sels fondus. Une année d\'énergie tient dans un bassin de plusieurs milliers de tonnes.',
        'souvenir' => 'le-sable-qui-stocke-l-energie',
        'oeuvreReelle' => 'Gemasolar : le soleil qui se stocke',
    ],
    [
        'question' => 'En décembre 2022, une réaction de fusion dans un tokamak produit pour la première fois plus d\'énergie qu\'elle n\'en consomme. Sur quel combustible reposait-on ?',
        'reponses' => [
            'L\'hydrogène, et ses isotopes',
            'Le lithium, riche en isotopes',
            'Le bore, isotope 11',
            'L\'hélium 3 uniquement',
        ],
        'bonneReponse' => 0,
        'explication' => 'L\'ignition a été atteinte par la National Ignition Facility, aux États-Unis, en décembre 2022 : la fusion produit alors plus d\'énergie qu\'elle n\'en absorbe. La route vers un réacteur commercial reste longue.',
        'souvenir' => 'la-centrale-de-fusion-de-quartier',
        'oeuvreReelle' => 'L\'ignition : la fusion nucléaire atteinte',
    ],
    [
        'question' => 'En juillet 2022, un télescope spatial livre ses premières images. De quelle longueur d\'onde lui a-t-il besoin pour voir à travers la poussière ?',
        'reponses' => [
            'De l\'infrarouge',
            'Des rayons X',
            'Des ondes radio',
            'Des ultraviolets',
        ],
        'bonneReponse' => 0,
        'explication' => 'Le télescope spatial James Webb a livré ses premières images en juillet 2022. Son miroir de 6,5 mètres capte l\'infrarouge, une longueur d\'onde que les poussières laissent passer.',
        'souvenir' => 'le-telescope-de-la-face-cachee-de-la-lune',
        'oeuvreReelle' => 'Le regard de l\'infrarouge : les premières images du James Webb',
    ],
    [
        'question' => 'En avril 2021, un petit hélicoptère se pose sur Mars et prend son envol. Quel programme l\'a rendu possible ?',
        'reponses' => [
            'Le programme d\'exploration de Mars de la NASA',
            'Le programme ExoMars de l\'agence spatiale européenne',
            'La mission Chang\'e de la Chine',
            'Le projet de télescope spatial Euclid',
        ],
        'bonneReponse' => 0,
        'explication' => 'Ingenuity, livré par la NASA avec le rover Perseverance, a réussi en avril 2021 le premier vol motorisé sur une autre planète : soixante-neuf secondes, à trois kilomètres d\'altitude.',
        'souvenir' => 'le-premier-village-permanent-sur-mars',
        'oeuvreReelle' => 'Ingenuity : un hélicoptère sur Mars',
    ],
    [
        'question' => 'En septembre 2008, le premier faisceau circule dans un tunnel de 27 kilomètres, à la frontière franco-suisse. Quel accélérateur est-ce ?',
        'reponses' => [
            'Le Grand collisionneur de particules du CERN',
            'Le collisionneur du Fermilab, aux États-Unis',
            'L\'accélérateur de protons de l\'institut de Tokyo',
            'Le collisionneur de Hefei, en Chine',
        ],
        'bonneReponse' => 0,
        'explication' => 'Le LHC a été mis en service en 2008. C\'est dans ses détecteurs ATLAS et CMS que le boson de Higgs a été observé en 2012, après quarante-huit ans de recherche.',
        'souvenir' => 'l-ascenseur-spatial-orbital',
        'oeuvreReelle' => 'Le LHC s’allume',
    ],
    [
        'question' => 'En 2012, un réseau de neurones artificiels gagne un célèbre concours de reconnaissance d\'images et déclenche l\'essor de l\'apprentissage profond. Comment s\'appelle-t-il ?',
        'reponses' => [
            'AlexNet',
            'AlphaGo',
            'Deep Blue',
            'Watson',
        ],
        'bonneReponse' => 0,
        'explication' => 'AlexNet a battu les meilleures méthodes de vision par ordinateur de l\'époque. L\'apprentissage profond est devenu la voie dominante en quelques années, puis a débordé vers la langue et la génération d\'images.',
        'souvenir' => 'l-ia-souveraine-du-quartier',
        'oeuvreReelle' => 'AlexNet : l\'ordinateur qui apprend à voir',
    ],
    [
        'question' => 'En 2020, un modèle de langage écrit des textes si convaincants que ses lecteurs ne les distinguent pas d\'un texte humain. Combien de paramètres compte-t-il ?',
        'reponses' => [
            '175 milliards',
            '1,5 milliard',
            '70 milliards',
            '1 000 milliards',
        ],
        'bonneReponse' => 0,
        'explication' => 'GPT-3 compte 175 milliards de paramètres. Sa mise à disposition par une interface de programmation en juin 2020 a changé l\'usage de l\'écrit machine ; le premier texte de ChatGPT, en 2022, n\'est qu\'une de ses conséquences.',
        'souvenir' => 'la-console-sans-ecran',
        'oeuvreReelle' => 'GPT-3 : une machine qui écrit',
    ],
    [
        'question' => 'En mars 2016, une machine bat le champion du monde de go. Quel principe lui permet de surpasser les méthodes de calcul précédentes ?',
        'reponses' => [
            'L\'apprentissage par renforcement, combiné à la recherche d\'arbres',
            'La force brute, en explorant tous les coups possibles',
            'La reconnaissance de formes sur les photos des parties',
            'La table de toutes les parties jouées depuis mille ans',
        ],
        'bonneReponse' => 0,
        'explication' => 'AlphaGo combine l\'apprentissage par renforcement et la recherche d\'arbres. Ses victoires, et la partie qu\'il a perdue contre Lee Sedol, sont devenues un objet d\'étude pour les deux camps : les machines et leurs adversaires.',
        'souvenir' => 'le-reseau-neuronal-quantique',
        'oeuvreReelle' => 'AlphaGo : la machine qui joue',
    ],
    [
        'question' => 'En 2011, un jeu vidéo en trois dimensions demande à ses joueurs de replier une protéine. Pourquoi cette expérience compte-t-elle ?',
        'reponses' => [
            'Parce que des joueurs ont trouvé une structure que l\'algorithme du jeu ne trouvait pas',
            'Parce qu\'il a permis de simuler un million de parties à la fois',
            'Parce qu\'il a remplacé tous les laboratoires de cristallographie',
            'Parce qu\'il a appris aux machines à jouer aux échecs',
        ],
        'bonneReponse' => 0,
        'explication' => 'Foldit a montré que des humains et une machine résolvent ensemble un problème que ni l\'un ni l\'autre ne résout bien seul. Des énigmes conçues pour le jeu ont ensuite été publiées dans la littérature scientifique.',
        'souvenir' => 'le-concours-mondial-de-l-invention-utile',
        'oeuvreReelle' => 'Foldit : jouer pour résoudre une énigme',
    ],
    [
        'question' => 'En 2007, faute de temps, des astronomes demandent au public de classer des galaxies à la main. Qu\'ont-ils obtenu, en plus du temps gagné ?',
        'reponses' => [
            'Des galaxies que personne n\'avait repérées auparavant',
            'La preuve que les galaxies n\'existent pas',
            'Un télescope beaucoup plus puissant',
            'Une nouvelle théorie de l\'expansion de l\'Univers',
        ],
        'bonneReponse' => 0,
        'explication' => 'Galaxy Zoo a mobilisé plus de soixante-dix mille volontaires, qui ont classé des millions de galaxies et découvert des objets que les chaînes de traitement automatiques avaient manqués.',
        'souvenir' => 'la-loterie-du-savoir',
        'oeuvreReelle' => 'Galaxy Zoo : des amateurs qui dessinent des galaxies',
    ],
    [
        'question' => 'Einstein@Home utilise les ordinateurs dormants de volontaires pour traquer des ondes gravitationnelles. Comment appelle-t-on cette façon de faire ?',
        'reponses' => [
            'Le calcul participatif',
            'L\'observation directe',
            'La simulation scientifique',
            'La théorie unifiée de champ',
        ],
        'bonneReponse' => 0,
        'explication' => 'Einstein@Home, lancé en 2004, est l\'un des plus grands projets de calcul participatif : des centaines de milliers d\'ordinateurs dispersés dans le monde entier partagent leur temps de calcul inutilisé.',
        'souvenir' => 'le-musee-des-trouvailles',
        'oeuvreReelle' => 'Einstein@Home : des ordinateurs dormants partout dans le monde',
    ],
    [
        'question' => 'En 2016, la France adopte la loi pour la République numérique. Quelle garantie y trouve-t-on pour les personnes concernées par une décision automatisée ?',
        'reponses' => [
            'Le droit d\'être informé et de contester',
            'L\'obligation de publier le code de l\'algorithme',
            'L\'interdiction de toute décision automatisée',
            'Le droit de choisir son fournisseur de calcul',
        ],
        'bonneReponse' => 0,
        'explication' => 'La loi pour la République numérique encadre les décisions fondées sur des algorithmes : information, explication et voies de recours. Elle a été prolongée par le règlement européen sur l\'intelligence artificielle.',
        'souvenir' => 'le-tribunal-de-l-algorithme',
        'oeuvreReelle' => 'La loi pour la République numérique',
    ],
    [
        'question' => 'En 2020 puis 2021, COVAX organise l\'accès des pays les plus pauvres aux vaccins contre la COVID-19. Sur quel principe repose-t-il ?',
        'reponses' => [
            'Le partage : les pays qui le peuvent financent des doses pour les autres',
            'L\'autarcie : chaque pays produit son propre vaccin',
            'La concurrence : les laboratoires les plus rapides sont récompensés',
            'L\'ordre alphabétique : les doses sont livrées pays par pays',
        ],
        'bonneReponse' => 0,
        'explication' => 'COVAX a été cofondé par le Gavi, la CEPI et l\'OMS. Son principe tient en une phrase : les pays qui ont les moyens financent des doses pour ceux qui n\'en ont pas.',
        'souvenir' => 'le-revenu-universel-de-la-donnee',
        'oeuvreReelle' => 'COVAX : le vaccin pour tout le monde',
    ],
    [
        'question' => 'Adoptée en février 2020, la loi AGEC vise à réduire le gaspillage. Quel est son cœur ?',
        'reponses' => [
            'La gestion des déchets et l\'économie circulaire',
            'La réforme du logement social',
            'La taxation des technologies de l\'information',
            'Le statut des intermittents du spectacle',
        ],
        'bonneReponse' => 0,
        'explication' => 'La loi AGEC, du 10 février 2020, vise la réduction des déchets et le développement de l\'économie circulaire : tri, réemploi, réparation, et la fin progressive des emballages non recyclables.',
        'souvenir' => 'le-budget-participatif-permanent',
        'oeuvreReelle' => 'La loi AGEC : l\'an anti-gaspillage',
    ],
];
