# Les souvenirs qui s'effacent — `templates/souvenirs/index.html.twig`

> Route : `/souvenirs`
> Contrôleur : `App\Controller\SouvenirController`
> Données : `src/Data/souvenirs.php` et `OeuvreRepository::findImaginees()`

## Intention

La page où le visiteur **restaure les dix-huit œuvres du futur** (de 2027 à
2046). Tant qu'elles n'ont pas été méritées, les cartes restent voilées. Chaque
question du quiz repose sur un fait réel et sourcé de la collection : la
connaissance de ce qui a déjà eu lieu lève le voile sur ce qui reste à
construire.

## Structure

1. Fil d'Ariane.
2. En-tête de page (`.mh-page-head`) : présentation de la règle du jeu et trois
   pastilles (18 souvenirs, 18 questions, période 2027 à 2046).
3. Enveloppe commune `[data-controller="souvenirs lecture"]` reliant le quiz
   et la grille :
   - compteur de souvenirs restaurés (`.mh-quiz__compteur`) et barre de
     progression (`<progress class="mh-quiz__progression">`) ;
   - case à cocher « Tout révéler d'un coup, sans passer le quiz »
     (`#mh-tout-reveler`) ;
   - bloc du quiz (`.mh-quiz`) : numéro de question, bouton de lecture audio
     (`Écouter la question`), une seule question active (`.mh-quiz__etape`),
     lien vers le fait réel associé, quatre propositions (`.mh-quiz__reponse`)
     et zone de retour explicatif (`.mh-quiz__retour`) ;
   - grille des dix-huit œuvres voilées (`.mh-grid--3`), chaque carte étant
     rendue via `templates/oeuvre/_card.html.twig` avec `flou: true`.
4. Panneau final `.mh-panel--accent` posant la question du musée :
   « Et vous, que construisez-vous ? ».

## Règles

- Le texte des dix-huit œuvres reste toujours présent dans le document : le
  voile est purement visuel (`filter: blur(var(--fuzzy-blur))` et
  `opacity: var(--fuzzy-opacity)`), jamais une suppression du contenu.
- Une seule question est visible à la fois ; les dix-sept autres portent
  l'attribut `hidden`.
- Les souvenirs restaurés sont mémorisés dans le navigateur sous la clé
  `mh.souvenirsRestaures` ; au rechargement, le quiz reprend à la première
  question encore sans réponse.
- Sans JavaScript, cocher `#mh-tout-reveler` lève tous les voiles grâce au
  sélecteur CSS `[data-controller~="souvenirs"]:has(#mh-tout-reveler:checked) .mh-fuzzy`.
- Le réglage global « Tout révéler » du panneau d'accessibilité (`data-souvenirs="off"`)
  lève le voile sur l'ensemble du site sans altérer la progression enregistrée.

## Accessibilité

- Le compteur (`.mh-quiz__compteur`), la zone de retour (`.mh-quiz__retour`) et
  le statut de lecture audio portent `role="status"` et `aria-live="polite"`.
- Chaque liste de réponses porte `role="group"` et `aria-labelledby` pointant
  vers le titre `h3` de la question ; chaque bouton expose en texte masqué
  « Réponse A : », « Réponse B : », etc.
- Tout est utilisable au clavier : navigation par `Tab` et `Entrée`, raccourcis
  `A`, `B`, `C`, `D` et `1`, `2`, `3`, `4`, et placement du focus sur le bouton
  « Question suivante » après une bonne réponse puis sur la première réponse
  de la question suivante.
- La hiérarchie des titres reste continue : `h1` (titre de page) → `h2`
  (quiz, grille, panneau final) → `h3` (question active et titres des cartes).
- Le bouton « Écouter la question » utilise la synthèse vocale du navigateur
  (`lecture_controller.js`) sans aucun envoi de données à l'extérieur.

## Jetons

`--fuzzy-blur`, `--fuzzy-opacity`, `--color-accent`, `--color-surface`,
`--color-surface-raised`, `--color-surface-sunken`, `--color-border-strong`,
`--badge-imagine-color`, `--badge-imagine-bg`, `--mh-vert-400`, `--mh-rouge-400`,
`--duration-slow`, `--ease-out`.
