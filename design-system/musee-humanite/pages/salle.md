# Les salles — `templates/salle/*.html.twig`

> Routes : `/salles` et `/salles/{slug}`
> Contrôleurs : `App\Controller\SalleController`
> Gabarits : `templates/salle/index.html.twig`, `templates/salle/show.html.twig`

## Intention

Le **parcours en six étapes** du musée. Chaque salle est une famille de
réussites humaines et porte sa propre couleur : c'est le fil conducteur
visuel du site.

## Liste des salles (`/salles`)

1. Fil d'Ariane.
2. En-tête de page (`.mh-page-head`) : titre, accroche, deux badges
   (nombre total d'œuvres, nombre de salles).
3. Grille `.mh-grid--2` des six cartes de salle (partial
   `salle/_carte.html.twig`).
4. Panneau « Comment visiter ? » qui renvoie vers les visites guidées et la
   frise.

## Détail d'une salle (`/salles/{slug}`)

1. Fil d'Ariane à trois niveaux.
2. En-tête de page **accentué par la salle** : `.mh-page-head--salle` pose
   un liseré de 4 px à gauche, dans la couleur de la salle.
3. Les œuvres de la salle, **classées par année croissante** : les faits réels
   d'abord, jusqu'à 2026, puis les souvenirs de 2046.
4. Panneau « Continuer la visite ».

## Règles

- La couleur de la salle vient de la base (`Salle::getCouleur()`), mais elle
  est **revérifiée par une expression régulière** avant d'être injectée dans
  l'attribut `style` : `salle.couleur matches '/^#[0-9A-Fa-f]{6}$/'`. Twig
  échappe de toute façon la valeur ; la regex ferme la porte à un slug
  corrompu.
- La couleur transite par la variable CSS `--salle-color` : jamais de couleur
  en dur dans une classe.
- L'illustration de salle est **décorative** (`alt=""`) : le nom de la salle
  est juste à côté.

## Accessibilité

- Un seul `h1` par page, le nom de la salle.
- La liste des œuvres est une grille d'`article` : chaque carte porte un `h3`
  dont le lien contient le titre complet (la carte entière est cliquable via
  le pseudo-élément `::after`, mais le nom accessible reste le titre).
- Le fil d'Ariane est une `<nav aria-label="Fil d'Ariane">` avec
  `aria-current="page"` sur la dernière entrée.

## Jetons

`--page-head-*`, `--salle-accent-width`, `--salle-accent-fallback`,
`--card-*`, `--badge-salle-mix`, `--badge-*`.
