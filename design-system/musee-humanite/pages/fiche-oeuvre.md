# Fiche d'œuvre — `templates/oeuvre/show.html.twig`

> Route : `/oeuvres/{slug}` · Contrôleur : `App\Controller\OeuvreController::show()`
> Partial partagé : `templates/oeuvre/_card.html.twig`

## Intention

La fiche est le cœur du musée. Elle doit répondre à quatre questions dans
l'ordre : **qu'est-ce que c'est ?** → **qu'est-ce qui s'est passé ?** →
**sur quoi je peux me fier ?** → **et moi, je fais quoi ?**

## Structure

1. **Fil d'Ariane** : Accueil → Les salles → *Salle* → *Œuvre*.
2. **En-tête** (`.mh-fiche__head`, 2 colonnes ≥ 900 px) :
   - à gauche, l'illustration + le crédit (`Illustration originale — Musée de
     l'Humanité`) ;
   - à droite, les badges (année, salle, type, origine, « Imaginé »,
     « Insolite »), le `h1`, le résumé, l'auteur, et le **bouton de lecture
     audio**.
3. **L'histoire** — le texte long, largeur de ligne `--measure`.
4. **La source** — encadré à filet cyan pour un fait réel, à filet violet pour
   une fiction. Pour une fiction, on écrit noir sur blanc qu'il s'agit d'une
   fiction et qu'aucune source ne s'y attache.
5. **Et vous ?** — panneau à filet jaune : l'action concrète à mener.
6. **Exposée dans** — les expositions qui présentent l'œuvre.
7. **Œuvres liées** — les autres œuvres de la même salle.

## Règles

- Le résumé est un `<p>` de classe `.mh-fiche__resume`, l'histoire un bloc
  `.mh-prose` : le résumé se lit d'un trait, l'histoire se lit.
- La mention « Imaginé » et la mention « Source » ne sont **jamais**
  interchangeables : une fiction n'affiche jamais de source.
- Le crédit d'image est obligatoire en bas de l'illustration.
- Le bouton de lecture audio est piloté par le contrôleur Stimulus
  `lecture` (`assets/controllers/lecture_controller.js`) : il utilise la
  synthèse vocale du navigateur, donc rien ne sort de la machine du visiteur.

## Lecture audio

- Cible `data-lecture-target="texte"` : un paragraphe
  `.mh-visually-hidden` qui contient titre + résumé + histoire.
- Le bouton porte `aria-pressed` et change de libellé (« Écouter la fiche »
  → « Arrêter la lecture »).
- Une zone `role="status" aria-live="polite"` annonce l'état.
- Si le navigateur ne gère pas la synthèse vocale, le bouton est désactivé et
  le motif est annoncé : on ne laisse jamais un bouton mort.

## Accessibilité

- La fiche est un `<article>` ; chaque section est un `<section>` avec
  `aria-labelledby` et un `h2`.
- L'illustration porte le texte alternatif complet de l'entité
  (`texteAlternatif`), qui décrit la forme et les tons.
- Les œuvres liées sont titrées en `h3` : la hiérarchie des titres est
  continue (h1 → h2 → h3).

## Jetons

`--fiche-media-*`, `--source-*`, `--action-*`, `--chip-*`, `--credits-*`,
`--badge-*`, `--fuzzy-*` (pour l'étape 7, le flou des souvenirs).
