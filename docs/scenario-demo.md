# Scénario de démonstration du Musée de l'Humanité

## Préparation (2 minutes)

1. **Vérifier les services**
   ```bash
   # WampServer doit être démarré (icône verte dans la barre des tâches)
   # MySQL sur le port 3306
   ```

2. **Lancer le serveur de développement**
   ```bash
   # Double-clic sur demarrer-le-musee.cmd
   # OU en ligne de commande :
   $env:Path = "C:\wamp64\bin\php\php8.2.29;$env:Path"
   php -S 127.0.0.1:8000 -t public router.php
   ```

3. **Ouvrir le navigateur**
   - URL : <http://127.0.0.1:8000>
   - Privilégier Chrome, Firefox ou Edge (synthèse vocale disponible)

---

## Parcours 1 : Découverte du musée (5-7 minutes)

### A. Page d'accueil

**À montrer :**
- Le récit fondateur ("Nous avons voyagé en 2046...")
- Les 4 statistiques calculées en temps réel
- L'orbite décorative (animation subtile)
- Les 6 cartes de salles avec leur couleur distinctive
- La section "Œuvres vedettes" (6 faits réels)
- La section "Souvenirs de 2046" (6 fictions)

**Points à souligner :**
- Design "musée de nuit" : bleu profond + jaune doré
- Typographie élégante (Cormorant Garamond + Montserrat)
- Navigation claire et accessible

### B. Fiche d'œuvre réelle : CRISPR-Cas9

**Navigation :**
- Cliquer sur "Santé" dans les salles
- Puis sur "CRISPR-Cas9 : le molécule qui devient ciseaux"

**À montrer :**
1. **L'illustration SVG** générée automatiquement
2. **Les badges** : année (2012), salle (Santé), type (Découverte), origine (Savant)
3. **L'histoire** : texte structuré, largeur de ligne confortable
4. **La source** : encadré cyan avec référence académique complète
5. **Et vous ?** : proposition d'action concrète
6. **Exposée dans** : lien vers l'exposition "Au cœur du vivant"
7. **Œuvres liées** : autres œuvres de la salle Santé

**Fonctionnalité clé :** le bouton "Lire cette fiche"
- Cliquer pour démarrer la synthèse vocale
- Observer le changement de libellé ("Arrêter la lecture")
- Observer l'annonce en temps réel (`role="status"`)

### C. Fiche d'œuvre fictive : Le jumeau numérique du corps

**Navigation :**
- Retour à "Santé"
- Cliquer sur "Le jumeau numérique du corps"

**À montrer :**
1. Badge **"Imaginé"** bien visible
2. Année future (2038)
3. **Pas de source** : encadré violet avec mention explicite "œuvre de fiction"
4. Texte explicite : "Le musée a imaginé cette œuvre..."

**Point à souligner :** distinction claire entre fait réel et fiction

### D. Frise chronologique

**Navigation :**
- Menu principal > Frise chronologique

**À montrer :**
- Les 55 œuvres réparties sur 40 ans (2006-2046)
- Filtrage par salle (clic sur une salle)
- Dégradé visuel passé → futur
- Responsive : s'adapte à la largeur d'écran

---

## Parcours 2 : Accessibilité (3-5 minutes)

### A. Paramètres d'accessibilité

**Navigation :**
- En haut à droite : icône d'accessibilité (ou lien "Paramètres")

**À tester :**
1. **Taille du texte** : 4 paliers (100% → 110% → 120% → 130%)
   - Observer le changement immédiat
   - Naviguer vers une fiche : le réglage est conservé

2. **Contraste élevé**
   - Activer : observer le passage en noir/blanc
   - Les couleurs décoratives disparaissent, le texte reste lisible

3. **Réduction des animations**
   - Activer : observer la disparition des transitions
   - Les animations décoratives s'arrêtent

4. **Netteté des souvenirs** (quiz)
   - Active/désactive le flou sur les mauvaises réponses du quiz

**Point à souligner :** préférences stockées dans le navigateur (localStorage)

### B. Navigation au clavier

**À tester :**
1. Rafraîchir la page d'accueil
2. Appuyer sur `Tab` : le lien d'évitement apparaît
3. Appuyer sur `Entrée` : le focus saute au contenu principal
4. Continuer avec `Tab` : tous les éléments interactifs sont accessibles
5. Observer les **indicateurs de focus** : toujours visibles, jamais masqués

**Point à souligner :** navigation complète sans souris

### C. Lecteur d'écran (si disponible)

**À tester avec NVDA ou JAWS :**
- Structure HTML5 sémantique (`<main>`, `<nav>`, `<article>`)
- Attributs ARIA (`aria-label`, `aria-pressed`, `role="status"`)
- Alternatives textuelles des images
- Annonces en temps réel (lecture audio, modification des préférences)

---

## Parcours 3 : Administration (5 minutes)

### A. Connexion

**Navigation :**
- Menu principal > Connexion
- Ou directement : <http://127.0.0.1:8000/connexion>

**Identifiants de démonstration :**
- Email : `admin@musee-humanite.fr`
- Mot de passe : `musee2026`

**À montrer :**
- Formulaire protégé par jeton CSRF
- Limitation de tentatives (5 / 15 minutes)
- Après connexion : bandeau "Connecté en tant que admin..."

### B. Tableau de bord

**URL :** <http://127.0.0.1:8000/admin>

**À montrer :**
1. **Les 6 statistiques** calculées en temps réel
2. **Les 8 dernières œuvres** entrées au musée
3. **Le file des témoignages à modérer** (badge sur l'entrée de menu)

**Point à souligner :** thème sombre cohérent avec le reste du site

### C. Gestion des œuvres

**Navigation :**
- Menu latéral > Les œuvres > Œuvres

**À montrer :**
1. **Liste avec recherche** : taper "CRISPR"
2. **Filtres** : par salle, par type, par année
3. **Tri** : cliquer sur "Année" pour trier
4. **Fiche détaillée** : cliquer sur une œuvre
5. **Export CSV** : bouton en haut à droite

**Modifier une œuvre :**
1. Cliquer sur "Modifier"
2. Observer le formulaire complet
3. Observer le champ "Slug" : modifiable manuellement
4. Observer les énumérations (Type, Origine) en menu déroulant
5. Ne pas sauvegarder (ou sauvegarder si démo destructive acceptée)

### D. Modération du livre d'or

**Navigation :**
- Menu latéral > La parole aux visiteurs > Livre d'or

**À montrer :**
1. **Liste des témoignages** avec colonne "Publié" (Oui/Non)
2. **Action "Publier / Dépublier"**
   - Cocher un témoignage non publié
   - Cliquer sur "Publier / Dépublier" dans le menu déroulant
   - Observer la **modale de confirmation**
   - Confirmer : observer le message de succès

**Point à souligner :**
- Action rendue en POST (pas en GET)
- Protection CSRF automatique
- Modale de confirmation pour éviter les erreurs

### E. Déconnexion

**À montrer :**
1. Bandeau en haut : formulaire de déconnexion (pas un simple lien)
2. Cliquer sur "Déconnexion"
3. Observer la redirection vers l'accueil
4. Vérifier que `/admin` n'est plus accessible (redirection vers `/connexion`)

---

## Parcours 4 : Quiz des souvenirs (3-5 minutes)

### A. Lancer le quiz

**Navigation :**
- Menu principal > Souvenirs > "Tester vos souvenirs"
- Ou directement : <http://127.0.0.1:8000/souvenirs>

**À montrer :**
1. **10 questions** issues des 55 œuvres du musée
2. **QCM à 4 choix** générés aléatoirement à chaque partie
3. **Indices visuels** : couleur de la salle, type d'œuvre
4. **Feedback immédiat** : vert si correct, rouge si erreur
5. **Correction détaillée** après chaque question

### B. Accessibilité du quiz

**À tester :**
1. **Navigation au clavier** : `Tab` pour parcourir les réponses, `Entrée` pour valider
2. **Annonces vocales** : chaque feedback est annoncé (`role="status"`)
3. **Paramètre "Netteté des souvenirs"** :
   - Si désactivé : les mauvaises réponses ne sont pas floutées
   - Si activé : effet de flou sur les mauvaises réponses

### C. Fin de partie

**À montrer :**
1. **Score final** : X/10
2. **Message personnalisé** selon le score
3. **Boutons** : "Recommencer" ou "Découvrir le musée"

---

## Parcours 5 : Mode production (3 minutes)

### A. Arrêter le serveur de développement

**Dans le terminal :** `Ctrl+C`

### B. Vérifier la configuration de production

**Fichier :** `.env.prod.local`

**À montrer :**
```dotenv
APP_ENV=prod
APP_DEBUG=0
DATABASE_URL="mysql://root:@127.0.0.1:3306/musee_humanite_prod?serverVersion=8.4.7&charset=utf8mb4"
DEFAULT_URI=http://127.0.0.1:8001
```

**Point à souligner :**
- Base dédiée : `musee_humanite_prod`
- Debug désactivé
- Port différent (8001)
- Secret de production différent

### C. Lancer en mode production

**Commande :**
```bash
$env:Path = "C:\wamp64\bin\php\php8.2.29;$env:Path"
php -S 127.0.0.1:8001 -t public router.php
```

**URL :** <http://127.0.0.1:8001>

**À montrer :**
1. **Pas de barre de debug** Symfony (profiler désactivé)
2. **Page 404 personnalisée** : naviguer vers `/nexiste-pas`
3. **Performances** : observer la rapidité (cache OPcache actif)

**Point à souligner :** environnement de production opérationnel sur localhost

---

## Points forts à souligner en conclusion

### Technique

- ✅ **Symfony 7.4 LTS** : projet maintenable sur 4 ans
- ✅ **Pas de build Node.js** : AssetMapper suffit
- ✅ **Doctrine ORM** : modèle relationnel robuste, migrations versionnées
- ✅ **EasyAdmin 5** : administration complète sans code supplémentaire
- ✅ **Illustrations SVG générées** : pas de problème de droits

### Accessibilité

- ✅ **WCAG 2.1 AA** : contraste, navigation clavier, alternatives textuelles
- ✅ **Synthèse vocale** : lecture des fiches sans quitter le site
- ✅ **Paramètres personnalisables** : taille, contraste, animations
- ✅ **Progressive enhancement** : fonctionne sans JavaScript

### Contenus

- ✅ **55 œuvres** : 37 faits réels sourcés + 18 fictions identifiées
- ✅ **Sources vérifiables** : références académiques complètes
- ✅ **Action concrète** : chaque fiche se termine par "Et vous ?"
- ✅ **Narration engageante** : récit du voyage temporel

### Sécurité

- ✅ **Authentification robuste** : bcrypt, limitation de tentatives
- ✅ **Protection CSRF** : tous les formulaires
- ✅ **Doctrine ORM** : protection contre les injections SQL
- ✅ **Secrets hors Git** : `.env.local` ignoré

---

## Variantes de démonstration

### Démo courte (5 minutes)

1. Accueil (1 min)
2. Fiche CRISPR-Cas9 + lecture audio (2 min)
3. Fiche fiction "Jumeau numérique" (1 min)
4. Connexion admin + tableau de bord (1 min)

### Démo technique (10 minutes)

1. Architecture Symfony (2 min)
2. Modèle de données Doctrine (2 min)
3. AssetMapper + design system (2 min)
4. EasyAdmin + sécurité (2 min)
5. Tests et validation (2 min)

### Démo accessibilité (10 minutes)

1. Paramètres d'accessibilité (3 min)
2. Navigation au clavier (3 min)
3. Lecteur d'écran (3 min)
4. Synthèse vocale (1 min)

### Démo complète (20-25 minutes)

Enchaîner les 5 parcours ci-dessus dans l'ordre.
