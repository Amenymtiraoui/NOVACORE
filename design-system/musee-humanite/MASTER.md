# Fichier maître du design system

> **LOGIQUE :** pour construire une page précise, lire d'abord
> `design-system/musee-humanite/pages/[nom-de-page].md`.
> Si ce fichier existe, ses règles **priment** sur le présent fichier maître.
> Sinon, suivre strictement les règles ci-dessous.

---

**Projet :** Musée de l'Humanité
**Généré le :** 2026-12-03 18:34:42
**Catégorie :** Luxe / marque premium
**Fichiers de jetons :** `tokens.json` (JSON du groupe communautaire W3C sur les
jetons de conception), `tokens.css` (propriétés personnalisées `:root`).
Les jetons sont définis au niveau maître uniquement : une surcharge propre à
une page n'émet pas de jeton.

---

## Règles globales

### Palette de couleurs

Ambiance **« musée de nuit » : bleu profond + jaune** (choix du projet, appliqué
au-dessus de la palette Luxe / premium proposée par le moteur de recherche).

| Rôle | Hex | Variable CSS |
|------|-----|--------------|
| Fond | `#0B1220` | `--color-background` |
| Fond alternatif | `#05090F` | `--color-background-alt` |
| Surface (carte) | `#16223A` | `--color-surface` |
| Surface surélevée | `#1E2E4D` | `--color-surface-raised` |
| Texte | `#F1F5F9` | `--color-foreground` |
| Texte secondaire | `#A9B6CC` | `--color-foreground-muted` |
| Primaire | `#3D6BD6` | `--color-primary` |
| Texte sur primaire | `#FFFFFF` | `--color-on-primary` |
| Secondaire | `#2B3F66` | `--color-secondary` |
| Texte sur secondaire | `#FFFFFF` | `--color-on-secondary` |
| Accent / appel à l'action | `#FFC845` | `--color-accent` |
| Texte sur accent | `#0B1220` | `--color-on-accent` |
| Lien | `#7DA9FF` | `--color-link` |
| Bordure | `rgba(255,255,255,.12)` | `--color-border` |
| Anneau de focus | `#FFD979` | `--color-ring` |
| Destructif | `#FF8A8A` | `--color-destructive` |

**Couleurs de salles** : Santé `#7BE3C0` · Climat `#86E1FC` · Espace `#C8B6FF` ·
Numérique `#FF9ECD` · Solidarité `#FFB38A` · Hasards `#D9F99D`.

**Ratios de contraste vérifiés** (fond `#0B1220`) :
texte principal **16,8:1** · texte secondaire **9,1:1** ·
liens **8,0:1** · bouton jaune **12,0:1**. Tous dépassent WCAG AAA.

**Note sur les couleurs :** bleu nuit profond `#0B1220` et jaune signal
`#FFC845`. Le mode « contraste élevé » remplace le fond par du noir pur et le
texte par du blanc.

### Typographie

- **Police des titres :** Cormorant Garamond (titres, woff2 auto-hébergé)
- **Police des textes :** Montserrat (textes, woff2 auto-hébergé)
- **Ambiance :** nuit, lumière, contemplation, musée
- **Hébergement :** `assets/styles/fonts/*.woff2` — sous-ensembles latin et
  latin étendu, générés par `php bin/fetch-fonts.php`. Aucune requête externe à
  l'exécution.

### Espacements

| Jeton | Valeur | Emploi |
|-------|--------|--------|
| `--space-xs` | `4px` / `0.25rem` | écarts serrés |
| `--space-sm` | `8px` / `0.5rem` | écarts d'icônes, espaces en ligne |
| `--space-md` | `16px` / `1rem` | marge intérieure standard |
| `--space-lg` | `24px` / `1.5rem` | marge de section |
| `--space-xl` | `32px` / `2rem` | grands écarts |
| `--space-2xl` | `48px` / `3rem` | marges de section |
| `--space-3xl` | `64px` / `4rem` | marge de l'en-tête |

### Profondeurs d'ombre

| Niveau | Valeur | Emploi |
|--------|--------|--------|
| `--shadow-sm` | `0 1px 2px rgba(0,0,0,0.05)` | léger relief |
| `--shadow-md` | `0 4px 6px rgba(0,0,0,0.1)` | cartes, boutons |
| `--shadow-lg` | `0 10px 15px rgba(0,0,0,0.1)` | fenêtres modales, listes déroulantes |
| `--shadow-xl` | `0 20px 25px rgba(0,0,0,0.15)` | images de couverture, cartes en vedette |

### Couche 3 — Composants

L'architecture de jetons est en **trois couches** :

```
Primitive (--color-nuit-900, --color-jaune-500, --radius-lg…)
   ↓
Sémantique (--color-surface, --color-accent, --color-border…)
   ↓
Composant (--card-bg, --source-border-color, --badge-imagine-color…)
```

**Règle absolue : aucun code hexadécimal dans un composant.** Chaque composant ne
référence que ses propres jetons ; on peut donc reskiner une carte ou un encadré
sans toucher ni aux primitives ni aux jetons sémantiques.

Les jetons de composant sont déclarés dans `assets/styles/tokens.css`
(dernier bloc `:root`) et documentés dans `tokens.json` (groupe `component`).

| Groupe | Jetons clés |
|---|---|
| Cartes | `--card-bg`, `--card-border`, `--card-border-hover`, `--card-radius`, `--card-media-ratio`, `--card-hover-lift` |
| Badges | `--badge-bg`, `--badge-radius`, `--badge-imagine-color/bg`, `--badge-insolite-color/bg`, `--badge-source-color/bg`, `--badge-salle-mix` |
| Salle | `--salle-accent-width`, `--salle-accent-fallback` |
| En-tête de page | `--page-head-border-width`, `--page-head-accent-width` |
| Fiche | `--fiche-media-bg`, `--fiche-media-ratio` |
| Source | `--source-bg`, `--source-border-color`, `--source-border-color-fiction`, `--source-accent-width` |
| Action « Et vous ? » | `--action-bg`, `--action-border-color` |
| Récit | `--recit-index-size`, `--recit-index-bg`, `--recit-index-border` |
| Divers | `--chip-bg`, `--chip-border`, `--meta-color`, `--credits-color`, `--fuzzy-blur`, `--fuzzy-opacity` |

---

## Motifs de page

Les règles propres à chaque page sont dans `design-system/musee-humanite/pages/`.

| Page | Fichier | Route |
|---|---|---|
| Accueil | `pages/accueil.md` | `/` |
| Les salles | `pages/salle.md` | `/salles`, `/salles/{slug}` |
| Fiche d'œuvre | `pages/fiche-oeuvre.md` | `/oeuvres/{slug}` |
| Frise chronologique | `pages/frise.md` | `/frise` |
| Visites guidées | `pages/visite.md` | `/visites`, `/visites/{slug}` |
| Expositions | `pages/exposition.md` | `/expositions`, `/expositions/{slug}` |
| Collection insolite | `pages/insolite.md` | `/insolite` |
| Recherche | `pages/recherche.md` | `/recherche` |
| Livre d'or | `pages/livre-dor.md` | `/livre-dor` |
| À propos | `pages/a-propos.md` | `/a-propos` |
| Souvenirs qui s'effacent | `pages/souvenirs.md` | `/souvenirs` |

---

## Spécifications des composants

### Boutons

```css
/* Bouton principal — jaune signal sur fond nuit */
.mh-btn--primary {
  background: var(--color-accent);          /* #FFC845 */
  color: var(--color-on-accent);            /* #0B1220 — 12:1 */
  border: 2px solid var(--color-accent);
  min-height: 44px;                          /* cible tactile WCAG 2.5.5 */
  border-radius: var(--radius-pill);
  font-weight: 600;
  transition: background-color var(--duration-base) var(--ease-out);
}

.mh-btn--primary:hover {
  background: var(--color-jaune-400);
  border-color: var(--color-jaune-400);
}

/* Bouton secondaire — contour clair, fond transparent */
.mh-btn--secondary {
  background: transparent;
  color: var(--color-foreground);
  border: 2px solid var(--color-border-strong);
  min-height: 44px;
  border-radius: var(--radius-pill);
  font-weight: 600;
}
```

### Cartes

```css
.mh-card {
  background: var(--color-surface);          /* #16223A */
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
  overflow: hidden;
  transition: transform var(--duration-base) var(--ease-out),
              border-color var(--duration-base) var(--ease-out);
}

.mh-card:hover {
  transform: translateY(-3px);
  border-color: var(--color-border-strong);
}
```

### Champs de saisie

```css
.mh-form-control {
  min-height: 44px;
  padding: var(--space-sm) var(--space-md);
  font-size: var(--font-size-base);
  color: var(--color-foreground);
  background-color: var(--color-surface-sunken);
  border: 1px solid var(--color-border-strong);
  border-radius: var(--radius-md);
}

.mh-form-control:focus {
  border-color: var(--color-accent);
  box-shadow: 0 0 0 3px var(--color-accent-soft);
}
```

### Fenêtres modales

```css
.modal-overlay {
  background: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(4px);
}

.modal {
  background: white;
  border-radius: 16px;
  padding: 32px;
  box-shadow: var(--shadow-xl);
  max-width: 500px;
  width: 90%;
}
```

---

## Règles de style

**Style :** verre liquide
**Mots-clés :** matériau dynamique, verre optique, transparence, réfraction,
morphing fluide, navigation système

**Convient à :** navigation au niveau système, contrôles et cadres applicatifs des
plateformes Apple

**Effets clés :** réfraction et déformation adaptatives, transitions de morphing
fluide alignées sur le comportement système des plateformes Apple

### Motif de page

**Nom du motif :** récit déclenché au défilement

- **Stratégie de conversion :** garder le récit compréhensible sans effet lié au
  défilement. Prévoir un indicateur d'avancement. Sur mobile : simplifier les
  animations. Garder un ordre de lecture complet ; désactiver le défilement
  fluide et le défilement piloté sous mouvement réduit. Suspendre l'animation
  hors écran ou masquée, et afficher chaque chapitre dans son état final
  lisible sous mouvement réduit.
- **Emplacement de l'appel à l'action :** à la fin de chaque chapitre (version
  courte) et à la fin du récit (version principale)
- **Ordre des sections :** accroche > chapitre 1 (le problème) > chapitre 2 (le
  parcours) > chapitre 3 (la solution) > appel à l'action final

---

## Contre-modèles (à ne pas utiliser)

- ❌ Visuels bon marché
- ❌ Animations rapides

### Contre-modèles supplémentaires

- ❌ **Émojis en guise d'icônes** — utiliser des icônes SVG (Heroicons, Lucide, Simple Icons)
- ❌ **Absence de `cursor:pointer`** — tout élément cliquable doit le porter
- ❌ **Décalages de mise en page au survol** — éviter les agrandissements qui déplacent le contenu
- ❌ **Texte à faible contraste** — maintenir un rapport d'au moins 4,5:1
- ❌ **Changements d'état instantanés** — toujours prévoir une transition (150 à 300 ms)
- ❌ **États de focus invisibles** — le focus doit être visible au clavier

---

## Liste de contrôle avant livraison

Avant de livrer une page, vérifier :

- [ ] Aucun émoji utilisé comme icône (préférer le SVG)
- [ ] Icônes issues d'un même jeu (Heroicons / Lucide)
- [ ] `cursor: pointer` sur tout élément cliquable
- [ ] États de survol avec transition douce (150 à 300 ms)
- [ ] Mode clair : contraste du texte d'au moins 4,5:1
- [ ] États de focus visibles à la navigation clavier
- [ ] `prefers-reduced-motion` respecté
- [ ] Adaptation : 375 px, 768 px, 1024 px, 1440 px
- [ ] Aucun contenu masqué derrière une barre de navigation fixe
- [ ] Aucun défilement horizontal sur mobile
