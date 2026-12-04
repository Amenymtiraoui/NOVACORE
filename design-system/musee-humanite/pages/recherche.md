# La recherche — `templates/recherche/*.html.twig`

> Route : `/recherche`
> Contrôleur : `App\Controller\RechercheController`
> Données : `OeuvreRepository::findByFiltres()`, `countByFiltres()`

## Intention

Le **moteur du musée**. On arrive à une œuvre par un mot, une salle, un type, une
période. Les filtres se combinent et l'adresse de la recherche est
partageable.

## Structure

1. Fil d'Ariane.
2. En-tête de page : titre, accroche.
3. Formulaire `.mh-filters` (méthode `GET`) :
   - ligne 1 : mot-clé (champ large) et salle ;
   - ligne 2 : type, origine, année minimale, année maximale ;
   - ligne 3 : collection (toutes / pièces insolites / pièces principales),
     bouton « Rechercher », lien « Effacer les filtres » si un filtre est actif.
4. Titre de résultats : « 12 résultats » ou « Les 55 œuvres du musée ».
5. Grille `.mh-grid--3` des cartes d'œuvre.
6. Pagination `.mh-pagination` quand il y a plus d'une page.

## Règles

- Douze œuvres par page : `RechercheController::PAR_PAGE`.
- Les filtres sont **tolérants** : une valeur inconnue (`type=inexistant`,
  `anneeMin=abc`) est ignorée, jamais fatale. Un lien forgé ne peut pas faire
  tomber la page.
- Les filtres conservés sont **réinjectés** dans le formulaire et dans les
  liens de pagination, pour que la recherche reste partageable.
- Une recherche sans résultat propose une aide et un lien de retour, plutôt
  qu'une page vide.

## Accessibilité

- Un seul `h1` : « Rechercher une œuvre ».
- Chaque champ a une étiquette liée par `for` / `id` ; les groupes de filtres
  sont des `div`, pas des `fieldset`, car chaque champ est déjà étiqueté.
- La pagination est une `<nav aria-label="Pagination des résultats">` ; la
  page courante porte `aria-current="page"`.
- Le nombre de résultats est annoncé dans le titre de la section : « 12
  résultats ».

## Jetons

`--page-head-*`, `--color-surface`, `--color-border`, `--color-accent`,
`--color-accent-soft`, `--color-on-accent`, `--radius-sm`, `--form-*`.
