# La collection insolite — `templates/insolite/index.html.twig`

> Route : `/insolite`
> Contrôleur : `App\Controller\InsoliteController`
> Données : `OeuvreRepository::findInsolites()`

## Intention

La galerie qui déconcerne. Un musée des réussites expose normalement des
découvertes marquantes ; celle-ci expose aussi les détours : une enzyme qui
éteint un gène, un jeu vidéo qui bat un algorithme, des ordinateurs qui
dorment dans des salons, une loi qui donne droit au soleil. Ces pièces
comptent dans l'histoire, et c'est le chemin par lequel elles sont arrivées qui
les rend insolites.

## Structure

1. Fil d'Ariane.
2. En-tête de page (`.mh-page-head`) : l'accroche, la phrase de cadrage, puis
   deux badges — le nombre de pièces insolites et la période couverte.
3. La grille des pièces (`.mh-grid--3`), qui réutilise la carte d'œuvre
   existante (`oeuvre/_card.html.twig`) : aucune carte à redessiner.
4. Un état vide explicite, jamais une grille vide.
5. Un panneau de renvoi vers la frise et la recherche, pour ceux qui préfèrent
   le « sérieux ».

## Règles

- La page ne trie pas, ne filtre pas : elle montre la collection telle
  qu'elle est classée en base. Un tri ici déplacerait la hiérarchie des salles
  et ferait perdre le sens de la galerie.
- Le badge « Insolite » est déjà porté par la carte d'œuvre : l'en-tête ne le
  répète pas article par article.
- Le liseré de couleur vient de la salle d'appartenance de la pièce, comme
  partout ailleurs dans le musée.
- La période affichée est calculée à partir des œuvres présentes, pas écrite en
  dur : le bandeau suit la base.

## Accessibilité

- Un seul `h1` : « La collection insolite ».
- Le titre de la section qui contient la grille est `visually-hidden` : la
  grille ne double pas le titre de page, mais elle reste nommée pour les
  lecteurs d'écran.
- La grille est une liste de liens : chaque carte mène à une fiche d'œuvre.
- L'état vide est un paragraphe texte, pas une image ou une icône.
- Les deux boutons de renvoi sont des liens, pas des boutons d'action : ils
  naviguent.

## Jetons

`--color-accent`, `--color-surface`, `--color-border`, `--badge-insolite-color`,
`--badge-insolite-bg`, `--salle-color`.
