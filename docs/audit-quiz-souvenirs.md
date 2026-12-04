# Audit navigateur du quiz /souvenirs

**Date** : 04/12/2026  
**URL testée** : <http://127.0.0.1:8001/souvenirs> (mode production)  
**Navigateur** : À tester dans Chrome, Firefox et Edge

---

## Points à vérifier

### 1. Console du navigateur (erreurs JavaScript)

**Objectif** : aucune erreur JavaScript ne doit apparaître dans la console.

**Procédure** :
1. Ouvrir la console (`F12` > onglet "Console")
2. Recharger la page `/souvenirs`
3. Observer la console pendant tout le parcours du quiz

**Résultats attendus** :
- ✅ Aucune erreur rouge
- ✅ Aucun avertissement critique
- ⚠️ Messages informatifs tolérés (console.log, etc.)

**Résultats observés** :
- [ ] Chrome :
- [ ] Firefox :
- [ ] Edge :

---

### 2. Navigation au clavier

**Objectif** : le quiz doit être entièrement accessible au clavier, sans souris.

#### 2.1 Navigation avec Tab

**Procédure** :
1. Recharger la page
2. Appuyer sur `Tab` plusieurs fois
3. Observer l'ordre de tabulation

**Points à vérifier** :
- [ ] Le lien d'évitement apparaît en premier (`Aller directement au contenu principal`)
- [ ] Le compteur est lisible
- [ ] La barre de progression est accessible
- [ ] La case "Tout révéler" est accessible
- [ ] Le bouton "Écouter la question" est accessible
- [ ] Les 4 boutons de réponse (A, B, C, D) sont accessibles
- [ ] L'indicateur de focus est **toujours visible** (jamais masqué)
- [ ] L'ordre de tabulation est logique (de haut en bas)

#### 2.2 Raccourcis clavier du quiz

**Procédure** :
1. Afficher la première question
2. Appuyer sur `A` (ou `1`)
3. Observer que la réponse A est sélectionnée

**Points à vérifier** :
- [ ] `A` sélectionne la réponse A
- [ ] `B` sélectionne la réponse B
- [ ] `C` sélectionne la réponse C
- [ ] `D` sélectionne la réponse D
- [ ] `1` sélectionne la réponse A
- [ ] `2` sélectionne la réponse B
- [ ] `3` sélectionne la réponse C
- [ ] `4` sélectionne la réponse D
- [ ] Les raccourcis fonctionnent **uniquement quand le quiz est actif**
- [ ] Les raccourcis ne fonctionnent **pas** quand un champ texte a le focus

#### 2.3 Validation avec Entrée

**Procédure** :
1. Appuyer sur `Tab` pour atteindre une réponse
2. Appuyer sur `Entrée`
3. Observer le feedback

**Points à vérifier** :
- [ ] `Entrée` sur une réponse la valide
- [ ] Le feedback s'affiche (vert ou rouge)
- [ ] Le bouton "Question suivante" apparaît après une bonne réponse
- [ ] `Entrée` sur "Question suivante" change de question
- [ ] Le focus se déplace sur la première réponse de la question suivante

---

### 3. Interactions souris

**Objectif** : toutes les interactions à la souris doivent fonctionner correctement.

**Points à vérifier** :
- [ ] Clic sur une réponse la sélectionne
- [ ] Clic sur une mauvaise réponse affiche un feedback rouge
- [ ] Clic sur une bonne réponse affiche un feedback vert
- [ ] Clic sur "Question suivante" change de question
- [ ] Clic sur "Écouter la question" démarre la synthèse vocale
- [ ] Re-clic sur "Écouter la question" arrête la synthèse vocale
- [ ] Clic sur "Tout révéler" lève tous les voiles
- [ ] Les boutons ont un effet de survol (hover)
- [ ] Les boutons ont un effet au clic (active)

---

### 4. Synthèse vocale

**Objectif** : la lecture audio de la question doit fonctionner.

**Procédure** :
1. Cliquer sur "Écouter la question"
2. Observer le changement de libellé
3. Observer l'attribut `aria-pressed`
4. Observer la zone de statut

**Points à vérifier** :
- [ ] Le libellé change de "Écouter la question" à "Arrêter la lecture"
- [ ] L'attribut `aria-pressed` passe à `true`
- [ ] Une annonce apparaît dans la zone de statut (`role="status"`)
- [ ] La synthèse vocale lit le texte de la question
- [ ] Re-clic arrête la lecture
- [ ] Le libellé revient à "Écouter la question"
- [ ] Si la synthèse vocale n'est pas disponible, le bouton est désactivé
- [ ] Un message explique pourquoi le bouton est désactivé

---

### 5. Mémoire des souvenirs restaurés

**Objectif** : les souvenirs restaurés doivent être mémorisés dans localStorage.

**Procédure** :
1. Répondre correctement à une question
2. Observer le compteur qui s'incrémente
3. Recharger la page
4. Observer que le souvenir reste dévoilé

**Points à vérifier** :
- [ ] Le compteur affiche "1 souvenir restauré sur 18"
- [ ] La barre de progression affiche 1/18
- [ ] La carte de l'œuvre correspondante n'est plus floue
- [ ] Après rechargement, le souvenir reste dévoilé
- [ ] Le quiz passe à la question suivante (pas déjà répondue)
- [ ] Dans la console (`F12` > onglet "Application" > "Local Storage"), la clé `mh.souvenirsRestaures` contient un tableau JSON

**Contenu attendu de `mh.souvenirsRestaures`** :
```json
["slug-de-loeuvre-restauree"]
```

---

### 6. Réponses correctes et incorrectes

**Objectif** : le feedback doit être clair et annoncé.

#### 6.1 Réponse incorrecte

**Procédure** :
1. Cliquer sur une mauvaise réponse
2. Observer le feedback

**Points à vérifier** :
- [ ] Le bouton devient rouge (`mh-quiz__reponse--faux`)
- [ ] Un message apparaît : "Pas encore. Reprenez la question : la réponse se trouve dans la collection."
- [ ] La zone de feedback a `role="status"` et `aria-live="polite"`
- [ ] Le lecteur d'écran annonce le message
- [ ] Le voile de l'œuvre reste en place
- [ ] Le compteur ne change pas
- [ ] Le visiteur peut essayer une autre réponse

#### 6.2 Réponse correcte

**Procédure** :
1. Cliquer sur la bonne réponse
2. Observer le feedback

**Points à vérifier** :
- [ ] Le bouton devient vert (`mh-quiz__reponse--juste`)
- [ ] Un message d'explication apparaît
- [ ] Un bouton "Question suivante" apparaît
- [ ] La zone de feedback a `role="status"` et `aria-live="polite"`
- [ ] Le lecteur d'écran annonce le message
- [ ] Le voile de l'œuvre se lève (la carte devient nette)
- [ ] Le compteur s'incrémente ("2 souvenirs restaurés sur 18")
- [ ] La barre de progression s'incrémente
- [ ] On **ne peut pas** répondre à nouveau à la même question

---

### 7. Fin du quiz

**Objectif** : le message de fin doit être clair et annoncé.

**Procédure** :
1. Répondre correctement aux 18 questions
2. Observer le message final

**Points à vérifier** :
- [ ] Le message "Les 18 souvenirs sont restaurés. Le musée vous remercie." apparaît
- [ ] La barre de progression affiche 18/18
- [ ] Toutes les œuvres sont dévoilées
- [ ] Le bouton "Question suivante" devient "Voir les souvenirs restaurés"
- [ ] Les 18 slugs sont enregistrés dans `mh.souvenirsRestaures`

---

### 8. Bouton "Tout révéler"

**Objectif** : le bouton doit fonctionner avec et sans JavaScript.

#### 8.1 Avec JavaScript

**Procédure** :
1. Cocher la case "Tout révéler d'un coup, sans passer le quiz"
2. Observer le comportement

**Points à vérifier** :
- [ ] Toutes les œuvres se dévoilent immédiatement
- [ ] Le compteur affiche "Les 18 souvenirs sont restaurés."
- [ ] La barre de progression affiche 18/18
- [ ] Le quiz disparaît ou affiche un message de fin
- [ ] Les 18 slugs sont enregistrés dans `mh.souvenirsRestaures`

#### 8.2 Sans JavaScript

**Procédure** :
1. Désactiver JavaScript dans le navigateur (console > `Cmd+Shift+P` > "Disable JavaScript")
2. Recharger la page
3. Cocher la case "Tout révéler"

**Points à vérifier** :
- [ ] Les cartes se dévoilent via CSS (`:has(#mh-tout-reveler:checked)`)
- [ ] Le quiz reste fonctionnel (ou masqué)
- [ ] Les œuvres restent présentes dans le DOM
- [ ] Pas d'erreur visible

---

### 9. Interaction avec le panneau d'accessibilité

**Objectif** : le réglage "Netteté des souvenirs" du panneau d'accessibilité doit affecter le quiz.

**Procédure** :
1. Ouvrir le panneau d'accessibilité (bandeau > icône)
2. Désactiver "Netteté des souvenirs"
3. Observer les cartes d'œuvres

**Points à vérifier** :
- [ ] Le réglage "Netteté des souvenirs" est présent
- [ ] Désactiver le réglage lève tous les voiles
- [ ] La case "Tout révéler" se coche automatiquement
- [ ] Les cartes restent nettes même après rechargement
- [ ] Réactiver le réglage repose les voiles (sauf pour les souvenirs restaurés)

---

### 10. Responsive et mobile

**Objectif** : le quiz doit fonctionner sur mobile et tablette.

**Procédure** :
1. Passer en mode responsive (`F12` > icône mobile)
2. Tester à 375px (mobile), 768px (tablette), 1024px (desktop)

**Points à vérifier** :
- [ ] Les boutons de réponse restent lisibles
- [ ] Les boutons sont suffisamment grands (≥ 44px)
- [ ] Le texte ne déborde pas
- [ ] La barre de progression reste visible
- [ ] Les cartes d'œuvres s'adaptent (grille responsive)
- [ ] Le panneau de feedback reste lisible
- [ ] Les boutons restent cliquables au doigt

---

### 11. Performances et temps de chargement

**Objectif** : la page doit se charger rapidement et être réactive.

**Procédure** :
1. Ouvrir l'onglet "Network" (`F12` > onglet "Network")
2. Recharger la page
3. Observer le temps de chargement

**Points à vérifier** :
- [ ] Le temps de chargement total est < 2 secondes
- [ ] Les assets CSS/JS sont servis correctement
- [ ] Pas de requête 404
- [ ] Pas de requête bloquante
- [ ] Le contenu est affiché rapidement (First Contentful Paint < 1s)

---

### 12. Compatibilité navigateurs

**Objectif** : le quiz doit fonctionner dans les 3 navigateurs principaux.

**Points à vérifier** :
- [ ] **Chrome** : toutes les fonctionnalités OK
- [ ] **Firefox** : toutes les fonctionnalités OK
- [ ] **Edge** : toutes les fonctionnalités OK
- [ ] La synthèse vocale fonctionne dans les 3 navigateurs
- [ ] Les raccourcis clavier fonctionnent dans les 3 navigateurs
- [ ] Le localStorage fonctionne dans les 3 navigateurs

---

## Résumé de l'audit

**Date de l'audit** : _____________________  
**Navigateur principal** : _____________________  
**Version** : _____________________

### Résultat global

- [ ] ✅ Aucune erreur critique détectée
- [ ] ⚠️ Quelques avertissements mineurs (détailler ci-dessous)
- [ ] ❌ Erreurs critiques détectées (détailler ci-dessous)

### Erreurs et avertissements détectés

_Aucun_ ou _liste ci-dessous :_

1. 
2. 
3. 

### Actions recommandées

_Aucune_ ou _liste ci-dessous :_

1. 
2. 
3. 

---

## Checklist finale

- [ ] Console : aucune erreur JavaScript
- [ ] Navigation clavier : complète et logique
- [ ] Raccourcis clavier (A, B, C, D) : fonctionnels
- [ ] Synthèse vocale : fonctionne et se désactive correctement
- [ ] Mémoire localStorage : souvenirs restaurés conservés
- [ ] Feedback visuel : clair et annoncé
- [ ] Bouton "Tout révéler" : fonctionne avec et sans JS
- [ ] Panneau d'accessibilité : synchronisé avec le quiz
- [ ] Responsive : fonctionne sur mobile, tablette, desktop
- [ ] Performances : < 2 secondes de chargement
- [ ] Compatibilité : Chrome, Firefox, Edge

**État final** : ✅ / ⚠️ / ❌
