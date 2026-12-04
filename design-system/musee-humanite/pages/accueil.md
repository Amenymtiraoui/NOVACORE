# Accueil — `templates/home/index.html.twig`

> Route : `/` · Contrôleur : `App\Controller\HomeController::index()`
> Gabarit : `templates/home/index.html.twig`

## Intention

Porter le **récit du voyage dans le temps** : nous avons voyagé en 2046, nous
sommes revenus en 2026, et nos souvenirs s'effacent. C'est la page qui doit
donner envie d'entrer dans les salles — et qui pose la question « et vous ? ».

## Structure (ordre de lecture imposé)

1. **Hero** — titre, accroche, deux appels à l'action, quatre statistiques
   (œuvres, salles, faits réels sourcés, souvenirs de 2046), puis l'orbite
   décorative (`aria-hidden="true"`).
2. **Le récit** — trois chapitres numérotés : *Le départ, 2046* → *Le retour,
   2026* → *L'oubli qui vient*. C'est le patron « storytelling » du design
   system : accroche → problème → voyage → solution.
3. **Les six salles** — six cartes, une par salle, avec la couleur de la salle.
4. **Les œuvres vedettes** — six faits réels (2006-2026), tous sourcés.
5. **Ce que nos souvenirs nous disent encore** — six œuvres « Imaginé ».
   Le voile violet de la section (`::before`) signale visuellement le futur.
6. **Appel final** — panneau accentué, deux boutons.

## Règles

- Le contenu du récit est **du texte rédactionnel**, pas du texte de donnée :
  il raconte. Ne pas le déplacer dans les fixtures.
- Les statistiques viennent de la base (`stats.oeuvres`, `stats.salles`,
  `stats.reelles`, `stats.imaginees`) — jamais en dur.
- Les « vedettes » sont choisies par slug dans
  `OeuvreRepository::findVedettes()` : c'est une sélection de curator,
  donc stable et relisible.
- Chaque carte d'œuvre vient du partial `oeuvre/_card.html.twig`.

## Accessibilité

- Un seul `h1` (le titre du hero). Les sections sont des `<section>`
  avec `aria-labelledby` pointant vers leur `h2`.
- Les numéros de chapitre (`1`, `2`, `3`) sont `aria-hidden="true"` : la
  liste `<ol>` porte déjà l'ordre.
- L'orbite est purely décorative : `aria-hidden="true"`.
- Le lien « Voir une œuvre » pointe vers CRISPR-Cas9, un fait réel : on ne
  commence jamais par une fiction.

## Jetons

`--color-accent`, `--color-surface`, `--card-bg`, `--badge-*`,
`--salle-accent-width`, `--recit-index-*`, `--panel-accent-*`.
