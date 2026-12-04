# Les visites guidées — `templates/visite/*.html.twig`

> Routes : `/visites` et `/visites/{slug}`
> Contrôleur : `App\Controller\VisiteController`
> Données : `VisiteRepository::findAllOrdered()`, `findOneWithEtapes()`

## Intention

Les **parcours**. Une visite est une suite d'étapes : chacune reprend un texte
de guide et une œuvre. C'est le format qui ressemble le plus à une visite
réelle — et c'est aussi le plus long à lire, donc le moins indiqué pour une
première découverte.

## Liste des visites (`/visites`)

1. Fil d'Ariane.
2. En-tête de page : titre, accroche.
3. Grille `.mh-grid--2` des cartes de visite (`.mh-visite-carte`) : durée,
   nombre d'étapes, première et dernière œuvre.
4. Panneau « Et si vous n'aviez pas le temps ? » vers la frise et la collection
   insolite.

## Détail d'une visite (`/visites/{slug}`)

1. Fil d'Ariane à trois niveaux.
2. En-tête de page : titre, description, badges (durée, nombre d'étapes).
3. Le parcours : une `<ol class="mh-visite__etapes">` d'éléments
   `.mh-etape`. Chacun porte un numéro, le titre de l'œuvre, ses badges, et le
   **texte de guide**.
4. Panneau « Poursuivre la visite ».

## Règles

- L'adresse d'une visite est son **titre**, pas son numéro :
  `/visites/le-tour-des-six-salles`. Le slug est généré à partir du titre et
  reste modifiable dans l'administration.
- Les étapes sont ordonnées par `position` (colonnes `OrderBy` sur la
  collection) : le numéro affiché est celui de l'étape, pas d'un compteur de
  boucle.
- La couleur de l'étape vient de la salle de l'œuvre, via `--salle-color`.
- La durée affichée est celle saisie dans l'administration : c'est une
  estimation, jamais une promesse.

## Accessibilité

- Un seul `h1` : le titre de la visite.
- Le parcours est une `<ol>` : la position de chaque étape est transmise aux
  lecteurs d'écran.
- Le numéro de l'étape est `aria-hidden="true"` : il fait doublon avec
  l'ordinal annoncé par la liste ordonnée.
- Le lien de l'étape porte le titre complet de l'œuvre : le contexte (quelle
  œuvre, dans quelle salle) est dans les badges qui l'entourent.

## Jetons

`--page-head-*`, `--color-surface`, `--color-border`, `--color-accent`,
`--color-accent-soft`, `--salle-color`, `--radius-md`, `--measure`.
