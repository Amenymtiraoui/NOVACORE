# Le livre d'or — `templates/livre-dor/index.html.twig`

> Route : `/livre-dor` (GET et POST)
> Contrôleur : `App\Controller\LivreDorController`
> Formulaire : `App\Form\TemoignageType`
> Thème : `templates/form/_theme.html.twig`

## Intention

La **parole aux visiteurs**. C'est la seule page du musée qui s'écrit
seulement : les témoignages publiés à gauche, le formulaire de dépôt à droite.

## Structure

1. Fil d'Ariane.
2. En-tête de page : titre, accroche, badge du nombre de témoignages publiés.
3. Message de confirmation (`.mh-alert--success`, `role="status"`) après un
   dépôt accepté.
4. Deux colonnes (`.mh-livre-dor`) :
   - la liste des témoignages publiés (`.mh-temoignages`) ;
   - le formulaire de dépôt, dans un panneau accentué.
5. Mention sous le formulaire : le message est relu avant publication.

## Le formulaire

| Champ | Type | Règles |
|---|---|---|
| Pseudo | texte | obligatoire, 2 à 80 caractères, `autocomplete="nickname"` |
| Message | zone de texte | obligatoire, 2 000 caractères maximum |
| Œuvre concernée | liste déroulante | facultative, les 55 œuvres par année décroissante |

- La date **et** le statut de publication ne sont pas des champs de formulaire :
  c'est le musée qui horodate et qui décide.
- Un témoignage déposé entre dans la file de modération : il n'est visible
  qu'après validation dans l'administration.
- Le dépôt suit le motif **PRG** : on redirige après l'envoi, donc recharger la
  page ne rejoue pas le dépôt.

## Thème de formulaire

`templates/form/_theme.html.twig` remplace le thème par défaut de Symfony, qui
ignore les attributs passés à `form_errors()` et `form_help()` :

- `form_row` produit un `.mh-field` et relie le champ à son aide et à ses
  erreurs par `aria-describedby`, avec `aria-invalid="true"` en cas d'erreur ;
- `form_label` pose la classe `.mh-form-label` (et `required` pour les champs
  obligatoires) ;
- `form_help` pose la classe `.mh-form-help` ;
- `form_errors` pose la classe `.mh-form-error` sur une liste `role="alert"`.

Les classes des champs (`mh-form-control`, `mh-form-select`) sont déclarées
dans le type de formulaire : le thème ne les écrase pas.

## Règles

- Le message d'erreur du serveur (dépôt refusé, échec du jeton) apparaît dans
  une `.mh-alert--success` ou `--error` selon le cas, avec `role="status"` ou
  `role="alert"`.
- Les entités acceptent `null` dans leurs setters : Symfony convertit un champ
  texte vide en `null`, et un setter typé `string` provoquerait une erreur 500
  au lieu d'un message de validation.

## Accessibilité

- Un seul `h1` : « Le livre d'or ».
- Les témoignages sont une `<ul>` de `<li>`, chacun avec une citation en
  `<blockquote>`.
- Le message de confirmation est annoncé (`role="status"`).
- Les erreurs de champ sont dans une liste `role="alert"`, reliée au champ par
  `aria-describedby`.

## Jetons

`--page-head-*`, `--panel-accent-*`, `--alert-*`, `--form-*`, `--badge-*`,
`--color-accent`, `--radius-lg`.
