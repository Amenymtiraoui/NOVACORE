# La frise chronologique — `templates/frise/index.html.twig`

> Route : `/frise`
> Contrôleur : `App\Controller\FriseController`
> Données : `OeuvreRepository::findFrise()`, regroupement par année

## Intention

La **vue d'ensemble** du musée : cinquante-cinq œuvres, de 2006 à 2046, lues
comme une seule chronologie. La frise est la page qui répond à la question
« qu'est-ce qui s'est passé ? » avant même la question « où est-ce ? ».

## Structure

1. Fil d'Ariane.
2. En-tête de page (`.mh-page-head`) : la période en titre, l'explication de la
   frontière réel / imaginaire, trois badges (faits réels sourcés, souvenirs de
   2046, nombre d'années).
3. Formulaire de filtre `.mh-filters` : une liste déroulante par salle, un
   bouton, et un rappel du filtre actif avec lien de retour.
4. Les années : chaque année est un `<section>` titré par un `h3`
   `.mh-frise__year`, contenant la liste `.mh-timeline` des œuvres de l'année.
5. Panneau « Lire la frise autrement » qui renvoie vers les visites, les
   expositions et la recherche.

## Règles

- L'ordre est strictement chronologique : `orderBy(o.annee, ASC)`, puis par
  titre pour que deux œuvres de la même année ne se déplacent pas.
- Le liseré de la frise porte la couleur de la salle de l'œuvre, via
  `--salle-color` — jamais une couleur en dur.
- Le badge « Imaginé » n'apparaît que sur les œuvres de 2027 à 2046. C'est la
  seule différence visuelle entre un fait et une fiction : le musée ne les
  distingue pas autrement.
- Le filtre est un formulaire `GET` : l'adresse de la frise filtrée est
  partageable et signable.

## Accessibilité

- Un seul `h1` : la période.
- L'arborescence des titres descend sans sauter de niveau : `h1` (page) →
  `h2` (catégorie) → `h3` (année) → `h4` (œuvre).
- Chaque année porte un `aria-labelledby` qui pointe vers son `h3` : un lecteur
  d'écran annonce « 2006, 5 œuvres ».
- La liste est un `<ol>` : l'ordre chronologique est donc transmis aux
  technologies d'assistance.
- Le champ de formulaire a une étiquette liée par `for` / `id`.

## Jetons

`--page-head-*`, `--color-accent`, `--color-border`, `--color-foreground-muted`,
`--badge-*`, `--salle-color`.
