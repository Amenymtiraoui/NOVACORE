# La page « À propos » — `templates/a-propos/index.html.twig`

> Route : `/a-propos`
> Contrôleur : `App\Controller\AProposController`
> Données : compteurs calculés sur la base, plus deux listes constantes
> (`REFERENCES` et `A_VERIFIER`)

## Intention

La page qui dit ce que le musée est, et ce qu'il ne prétend pas être. Elle
montre ses chiffres, explique comment lire une œuvre, cite ses références les
plus solides — et affiche les fiches dont la source demande encore une
relecture. Un musée qui prétend montrer des faits doit montrer ses propres
doutes.

## Structure

1. Fil d'Ariane.
2. En-tête de page (`.mh-page-head`) : la promesse du musée, en deux phrases.
3. « Le musée en chiffres » : six tuiles (`.mh-stat`) — œuvres exposées, faits
   réels sourcés, souvenirs de 2046, salles, pièces insolites, visites guidées.
4. « Comment lire une œuvre » : deux panneaux côte à côte, un pour les faits
   réels de 2006 à 2026, un pour les fictions marquées « Imaginé ».
5. « Les six salles » : une liste de puces (`.mh-chip`) qui mènent à chaque salle.
6. « Quelques références » : la liste des sources les plus solides, avec le DOI
   ou la référence complète de chaque publication.
7. « Ce qui reste à vérifier » : la liste des fiches à relire, avec le point
   précis qui pose question.
8. « Comment le musée est construit » : la liste technique (Symfony, Doctrine,
   Twig, Stimulus, EasyAdmin, illustrations).
9. Un panneau d'appel vers le livre d'or et la collection insolite.

## Règles

- Les chiffres sont calculés à partir de la base à chaque appel : aucune
  valeur en dur dans le gabarit. Une modification en administration change les
  chiffres immédiatement.
- Les références et les points à vérifier sont des constantes du contrôleur,
  volontairement lisibles et révisables en un seul endroit.
- La section « Ce qui reste à vérifier » ne peut pas être masquée ni réduite :
  elle fait partie de l'information du musée, au même titre que les fiches.
- Les noms d'œuvres en clair dans les listes de références et de points à
  vérifier servent de repère : ils reprennent le titre de la fiche, sans
  changer la casse ni le style.
- Aucun lien externe n'est ouvert depuis cette page : la visite reste
  entièrement dans le musée et se parcourt au clavier.

## Accessibilité

- Un seul `h1` : « Un musée des réussites, et de ce qu'il a coûté ».
- Les titres descendent sans sauter de niveau : `h1` → `h2` (section) → `h3`
  (panneau).
- Chaque section porte un `aria-labelledby` qui renvoie à son titre : un
  lecteur d'écran annonce la section en la parcourant.
- Les chiffres sont dans des paragraphes, pas dans des images : ils sont lus
  tels quels.
- Les listes de références et de points à vérifier sont des listes à puces
  sémantiques.
- Les puces de salle sont des liens, avec une cible d'au moins 44 px.

## Jetons

`--color-accent`, `--color-surface`, `--color-surface-raised`, `--color-border`,
`--chip-bg`, `--chip-border`, `--meta-color`.
