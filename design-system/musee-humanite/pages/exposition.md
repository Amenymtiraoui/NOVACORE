# Les expositions — `templates/exposition/*.html.twig`

> Routes : `/expositions` et `/expositions/{slug}`
> Contrôleur : `App\Controller\ExpositionController`
> Données : `ExpositionRepository::findPermanentes()`, `findEphemeres()`,
> `findOneWithOeuvres()`

## Intention

Les **galeries**. Le musée n'a pas de salles fixes : ce sont les œuvres qui
font les salles. Les expositions regroupent les pièces par thème, et se
distinguent par leur durée de vie.

## Liste des expositions (`/expositions`)

1. Fil d'Ariane.
2. En-tête de page : titre, accroche.
3. Deux sections : « Expositions permanentes » puis « Expositions éphémères ».
   Chacune est une grille `.mh-grid--2` de cartes `.mh-expo-carte`.
4. Panneau « Commencer par une œuvre ».

## Détail d'une exposition (`/expositions/{slug}`)

1. Fil d'Ariane à trois niveaux.
2. En-tête de page : titre, description, badges (type, période, nombre
   d'œuvres).
3. Les œuvres de l'exposition, en grille `.mh-grid--3`.
4. Panneau « La suite de la visite ».

## Règles

- Le type d'exposition porte la couleur de la galerie : liseré jaune pour une
  exposition permanente, liseré violet pour une éphémère
  (`.mh-expo-carte--ephemere`).
- Les dates s'écrivent en français grâce au filtre `date_fr` :
  « 1er janvier 2026 ». Le filtre `date` de Twig, lui, ne connaît que les mois
  anglais.
- Une exposition sans œuvre affiche un état vide `.mh-empty` plutôt qu'une
  grille vide.

## Accessibilité

- Un seul `h1` : le titre de l'exposition.
- Les deux sections de la liste ont chacune un `h2` : la hiérarchie des titres
  reste lisible.
- Le type de l'exposition est écrit en toutes lettres dans le badge : il ne
  repose pas sur la seule couleur du liseré.

## Jetons

`--page-head-*`, `--color-accent`, `--mh-violet-400`, `--badge-imagine-*`,
`--badge-salle-*`, `--card-*`.
