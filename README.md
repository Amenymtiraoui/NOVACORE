# Musée des réussites de l'Humanité (Nuit de l'Info 2026 – FST-UN)
Guide de musée 100 % local (sujet 2026 : musée des réussites de l'Humanité, 2006–2046) : BM25 + normalisation FR/AR + synonymes (hassaniya), réponses extractives avec source, PWA hors ligne. Aucune dépendance.

## Lancer
    cd assistant-frugal
    python3 -m http.server 8000      # puis ouvrir http://localhost:8000
(Le Service Worker exige localhost ou HTTPS.)

## Tester le hors ligne
1. Ouvrir la page une fois en ligne. 2. DevTools > Application > Service Workers : vérifier « activated ». 3. Cocher *Offline* (Network) ou couper le Wi-Fi. 4. Recharger : l'app répond toujours, 0 requête réseau.

## Contenu du musée
`knowledge.json` : 6 salles (**Santé**, **Climat et énergie**, **Espace**, **Numérique et IA**, **Solidarité et société**, **Hasards heureux**) et 55 pièces (37 réelles, 18 fictions, dont 15 insolites). Le guide propose des titres, puis raconte la pièce choisie avec des pistes liées et ses métadonnées : type (découverte, innovation, invention, aventure humaine), origine (équipe, collectif, savant, hasard, inventeur) et caractère insolite.
Ajouter une pièce = ajouter un objet `{id, room, year, real, insolite, type, origin, tags, kw, t, a, d, src}` (`t`, `a` et `d` en fr/en/ar).

## Intégration
Le module est autonome : ajouter les éléments de `index.html` et `<script src="app.js">` dans l'application du défi.
