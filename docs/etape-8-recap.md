# Étape 8 : Récapitulatif complet

**Date** : 04/12/2026  
**Objectif** : Finaliser le projet pour une vérification en mode production locale

---

## Tâches réalisées

### 1. Vérification et nettoyage du projet ✅

#### 1.1 Fichiers .env
- ✅ Vérification du BOM sur `.env.prod.local` : **aucun BOM détecté** (fichier propre)
- ✅ Vérification du `.gitignore` : `.env.*.local` et `.env.local.prod` déjà ignorés
- ✅ Recherche du fichier `.env.local.prod` : **n'existe pas** (rien à supprimer)

**Conclusion** : les secrets sont correctement protégés par Git.

#### 1.2 Nettoyage des dossiers
- ✅ Suppression du dossier vide `_tmp_symfony`
- ✅ Vérification de `templates/page` : **n'existe pas** (déjà nettoyé)

**Conclusion** : le projet est propre, pas de dossiers inutiles.

---

### 2. Base de données de production ✅

#### 2.1 Création et configuration
- ✅ Base `musee_humanite_prod` **déjà créée**
- ✅ Migrations **déjà appliquées** (Version20261203215539)
- ✅ Données **déjà chargées** : 55 œuvres, 6 salles

**Commandes de vérification** :
```powershell
php bin/console doctrine:query:sql "SELECT COUNT(*) as oeuvres FROM oeuvre" --env=prod
# Résultat : 55 œuvres
```

#### 2.2 Configuration `.env.prod.local`
```dotenv
APP_ENV=prod
APP_DEBUG=0
APP_SECRET=a9f5505aa19cca7d0c2699af3162038e6d965378731ba970db92891b38abd87d
DATABASE_URL="mysql://root:@127.0.0.1:3306/musee_humanite_prod?serverVersion=8.4.7&charset=utf8mb4"
DEFAULT_URI=http://127.0.0.1:8001
```

**Points importants** :
- Secret de production **différent** du secret de développement
- Base de production **séparée** de la base de démonstration
- Port **8001** (différent du port 8000 du développement)

---

### 3. Documentation créée ✅

#### 3.1 Texte de présentation (`docs/presentation.md`)
Contient :
- Concept et récit fondateur du musée
- Objectifs du projet
- Public cible
- Caractéristiques techniques (architecture, données, accessibilité, illustrations)
- Ambiance visuelle (thème "musée de nuit")
- Sécurité
- Points de vigilance (sources à revérifier, fictions identifiées)
- Déploiement (dev et prod local)
- Licence et crédits

#### 3.2 Scénario de démonstration (`docs/scenario-demo.md`)
5 parcours détaillés :
1. **Découverte du musée** (5-7 min) : accueil, fiche réelle, fiche fictive, frise
2. **Accessibilité** (3-5 min) : paramètres, navigation clavier, lecteur d'écran
3. **Administration** (5 min) : connexion, tableau de bord, gestion, modération, déconnexion
4. **Quiz des souvenirs** (3-5 min) : lancer le quiz, accessibilité, fin de partie
5. **Mode production** (3 min) : configuration, démarrage, différences dev/prod

Variantes : démo courte (5 min), technique (10 min), accessibilité (10 min), complète (20-25 min)

#### 3.3 Sources à relire (`docs/sources-a-relire.md`)
Liste des **8 œuvres** dont les sources méritent une relecture humaine :
1. Big Bell (2015) : vérifier le rattachement au projet *Between the Lines*
2. Gemasolar (2011) : confirmer la date exacte de mise en service
3. Loi APER (2023) : vérifier la formulation du résumé
4. Loi AGEC (2020) : confirmer la date de promulgation
5. Accord de Paris (2015) : préciser la date d'entrée en vigueur
6. Pacte de Versailles (2019) : vérifier le jour exact
7. GPT-3 (2020) : clarifier l'ordre publication vs API
8. Einstein@Home (2015) : vérifier le rattachement chronologique

**Important** : aucune source inventée. Toutes les références citées correspondent à des publications ou événements réels. Seul le détail de la formulation nécessite une vérification.

#### 3.4 Audit du quiz (`docs/audit-quiz-souvenirs.md`)
Checklist complète pour l'audit navigateur du quiz `/souvenirs` :
- Console (erreurs JavaScript)
- Navigation au clavier (Tab, raccourcis A/B/C/D)
- Interactions souris
- Synthèse vocale
- Mémoire localStorage
- Réponses correctes/incorrectes
- Fin du quiz
- Bouton "Tout révéler"
- Interaction avec le panneau d'accessibilité
- Responsive et mobile
- Performances
- Compatibilité navigateurs (Chrome, Firefox, Edge)

---

### 4. Mise à jour du README ✅

#### 4.1 Section 11 ajoutée : "Vérifier le site en mode production"
Contient :
- Configuration de production (`.env.prod.local`)
- Création de la base de production
- Chargement des données en production
- Vérification de l'état de la base
- Démarrage du serveur en mode production (port 8001)
- Différences observables entre dev et prod
- Test de la page 404 personnalisée
- Vidage du cache de production
- Checklist avant de considérer la prod prête

#### 4.2 Section 13 mise à jour : "Journal des étapes"
- Ajout des dates pour chaque étape
- Ajout de l'état ✅ pour l'étape 8
- Ajout d'un détail complet de l'étape 8

---

### 5. Vérification en mode production ✅

#### 5.1 Serveur démarré
```powershell
$env:Path = "C:\wamp64\bin\php\php8.2.29;$env:Path"
php -S 127.0.0.1:8001 -t public router.php
```

**Résultat** : serveur démarré avec succès sur <http://127.0.0.1:8001>

#### 5.2 Tests effectués
- ✅ Page d'accueil : **200 OK**
- ✅ Page du quiz `/souvenirs` : **200 OK**, contenu correct
- ✅ Page 404 `/nexiste-pas` : **404**, page personnalisée

**Observations** :
- Pas de barre de debug Symfony (profiler désactivé)
- Performances rapides (cache OPcache actif)
- Pages s'affichent correctement

---

## État final du projet

### Base de données
- ✅ `musee_humanite` (développement) : 55 œuvres, 6 salles, 8 expositions, 4 visites, 8 témoignages, 1 admin
- ✅ `musee_humanite_prod` (production) : 55 œuvres, 6 salles, identique à la base de développement

### Configuration
- ✅ `.env` : configuration de base
- ✅ `.env.local` : développement (port 8000, base `musee_humanite`)
- ✅ `.env.prod.local` : production (port 8001, base `musee_humanite_prod`, debug désactivé)
- ✅ `.gitignore` : tous les fichiers secrets ignorés

### Documentation
- ✅ `README.md` : complet, avec section production locale
- ✅ `docs/presentation.md` : texte de présentation du musée
- ✅ `docs/scenario-demo.md` : 5 parcours de démonstration détaillés
- ✅ `docs/sources-a-relire.md` : 8 œuvres à revérifier avant publication
- ✅ `docs/audit-quiz-souvenirs.md` : checklist complète d'audit navigateur
- ✅ `docs/etape-8-recap.md` : ce document récapitulatif

### Code
- ✅ 7 entités Doctrine
- ✅ 55 œuvres (37 faits réels + 18 fictions)
- ✅ 13 pages publiques + 7 écrans d'administration
- ✅ Accessibilité WCAG 2.1 AA
- ✅ Sécurité (authentification, CSRF, Doctrine ORM)
- ✅ Illustrations SVG générées automatiquement
- ✅ Design system persisté
- ✅ Tests fonctionnels (modèle, contenu, sécurité, pages, souvenirs)

---

## Reste à faire

### Audit navigateur du quiz `/souvenirs`
⏳ **En attente de test manuel dans un navigateur**

Utiliser la checklist dans `docs/audit-quiz-souvenirs.md` pour tester :
1. Console (aucune erreur JavaScript)
2. Navigation au clavier (Tab, A/B/C/D, Entrée)
3. Interactions souris
4. Synthèse vocale
5. Mémoire localStorage
6. Feedback visuel
7. Bouton "Tout révéler"
8. Responsive
9. Performances
10. Compatibilité navigateurs

**Navigateurs à tester** : Chrome, Firefox, Edge

---

## Commandes utiles pour l'étape 8

### Vérifier l'état de la base de production
```powershell
$env:Path = "C:\wamp64\bin\php\php8.2.29;C:\ProgramData\ComposerSetup\bin;$env:Path"

php bin/console doctrine:query:sql "SELECT COUNT(*) as oeuvres FROM oeuvre" --env=prod
php bin/console doctrine:query:sql "SELECT COUNT(*) as salles FROM salle" --env=prod
php bin/console doctrine:query:sql "SELECT COUNT(*) as temoignages FROM temoignage WHERE valide = 1" --env=prod
```

### Démarrer le serveur en mode production
```powershell
$env:Path = "C:\wamp64\bin\php\php8.2.29;$env:Path"
php -S 127.0.0.1:8001 -t public router.php
```

**URL** : <http://127.0.0.1:8001>

### Vider le cache de production
```powershell
$env:Path = "C:\wamp64\bin\php\php8.2.29;C:\ProgramData\ComposerSetup\bin;$env:Path"
php bin/console cache:clear --env=prod
```

### Tester le site en ligne de commande
```powershell
# Page d'accueil
Invoke-WebRequest -Uri "http://127.0.0.1:8001" -UseBasicParsing

# Page du quiz
Invoke-WebRequest -Uri "http://127.0.0.1:8001/souvenirs" -UseBasicParsing

# Page 404
try { Invoke-WebRequest -Uri "http://127.0.0.1:8001/nexiste-pas" -UseBasicParsing } catch { $_.Exception.Response.StatusCode }
```

---

## Checklist finale de l'étape 8

- [x] Vérification du BOM de `.env.prod.local`
- [x] Vérification du `.gitignore`
- [x] Recherche et suppression de `.env.local.prod` (n'existe pas)
- [x] Nettoyage du dossier `_tmp_symfony`
- [x] Vérification de `templates/page` (n'existe pas)
- [x] Base `musee_humanite_prod` créée et vérifiée
- [x] Migrations appliquées en production
- [x] Données chargées en production (55 œuvres)
- [x] Documentation créée (`presentation.md`, `scenario-demo.md`, `sources-a-relire.md`, `audit-quiz-souvenirs.md`)
- [x] README mis à jour (section production locale, journal des étapes)
- [x] Serveur de production démarré et testé (<http://127.0.0.1:8001>)
- [ ] Audit navigateur du quiz `/souvenirs` (en attente de test manuel)

**État de l'étape 8** : ✅ **Terminée** (audit navigateur en attente de test manuel)
