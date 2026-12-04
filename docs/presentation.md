# Présentation du Musée de l'Humanité

## Concept

Le **Musée de l'Humanité** est une expérience narrative interactive qui invite le visiteur à découvrir les inventions, découvertes, innovations et aventures humaines de 2006 à 2046.

### Le récit fondateur

Nous avons voyagé en 2046. Nous sommes revenus en 2026. Nos souvenirs du futur s'effacent, le temps presse. Ce musée en ligne rassemble ce que nous avons vu, ce dont nous nous souvenons encore : 37 faits réels sourcés (2006-2026) et 18 souvenirs de l'avenir (2027-2046).

## Objectifs du projet

1. **Raconter l'histoire des avancées humaines** à travers une interface muséale accessible et engageante
2. **Distinguer clairement les faits réels des fictions** : chaque œuvre porte ses sources ou sa marque "Imaginé"
3. **Rendre accessible la culture scientifique et technique** avec un design inclusif et des contenus structurés
4. **Proposer une action concrète** : chaque fiche d'œuvre se termine par "Et vous ?" — une invitation à agir

## Public cible

- **Curieux de sciences et technologies** : découverte des innovations qui façonnent le monde
- **Enseignants et étudiants** : ressource documentée et vérifiable pour l'éducation
- **Grand public** : expérience narrative accessible sans prérequis technique
- **Visiteurs en situation de handicap** : site conçu dès l'origine pour l'accessibilité (WCAG 2.1 AA)

## Caractéristiques techniques

### Architecture

- **Symfony 7.4 LTS** (PHP 8.2) : robustesse et maintenabilité à long terme
- **Doctrine ORM** : modèle de données relationnel, migrations versionnées
- **Twig + AssetMapper** : rendu serveur, pas de build Node.js requis
- **Bootstrap 5 + Stimulus** : interface réactive et progressive enhancement
- **EasyAdmin 5** : administration complète et sécurisée

### Données

- **55 œuvres** réparties dans 6 salles thématiques
- **8 expositions** (5 permanentes, 3 éphémères)
- **4 visites guidées** avec 21 étapes
- **Livre d'or** avec modération
- **Sources vérifiables** pour tous les faits réels

### Accessibilité

- Contraste élevé (16,8:1 pour le texte principal)
- Navigation au clavier complète
- Synthèse vocale intégrée (lecture des fiches)
- Paramètres personnalisables (taille de texte, contraste, animations)
- Structure sémantique HTML5 et ARIA
- Alternatives textuelles pour toutes les images

### Illustrations

Toutes les illustrations sont des **SVG originaux générés par le projet** :
- Pas de problème de droits d'image
- Accessibles (texte alternatif intégré)
- Légères (≈ 4 Ko par fichier)
- Reproductibles et déterministes

## Ambiance visuelle

**Thème "musée de nuit"** : bleu profond (#0a1628) et jaune doré (#f59e0b)

- **Typographie** : Cormorant Garamond (titres sérifs) + Montserrat (texte sans-serif)
- **Jetons de design** structurés en 3 couches (primitive → sémantique → composant)
- **Composants modulaires** : cartes d'œuvres, badges, sources, statistiques
- **Animations subtiles** (désactivables) : transitions douces, effets de survol

## Sécurité

- **Authentification sécurisée** : hachage bcrypt, limitation de tentatives (5/15min)
- **Protection CSRF** : tous les formulaires (connexion, déconnexion, modération)
- **Doctrine ORM** : protection contre les injections SQL
- **Échappement Twig** : protection XSS automatique
- **Secrets hors Git** : `.env.local` et `.env.prod.local` ignorés
- **Administration** : accès réservé à `ROLE_ADMIN`

## Points de vigilance

### Sources à revérifier

Les 8 œuvres suivantes méritent une relecture humaine avant publication :
- Big Bell (2015) : vérifier le rattachement au projet *Between the Lines*
- Gemasolar (2011) : confirmer la date exacte de mise en service
- Loi APER (2023) : vérifier la formulation du résumé
- Loi AGEC (2020) : confirmer la date de promulgation
- Accord de Paris (2015) : préciser la date d'entrée en vigueur
- Pacte de Versailles (2019) : vérifier le jour exact
- GPT-3 (2020) : clarifier l'ordre publication vs API
- Einstein@Home (2015) : vérifier le rattachement chronologique

Toutes ces œuvres s'appuient sur des sources réelles ; aucune n'est inventée. Seul le détail de la formulation nécessite une relecture.

### Fictions clairement identifiées

Les 18 œuvres de 2027-2046 portent toutes :
- `source = null`
- `imagine = true`
- Badge "Imaginé" visible
- Mention explicite dans le texte

Aucune confusion possible entre fait réel et fiction.

## Déploiement

### Mode développement

```bash
php -S 127.0.0.1:8000 -t public router.php
```

Accès : <http://127.0.0.1:8000>

### Mode production local

Configuration dans `.env.prod.local` :
```dotenv
APP_ENV=prod
APP_DEBUG=0
DATABASE_URL="mysql://root:@127.0.0.1:3306/musee_humanite_prod?serverVersion=8.4.7&charset=utf8mb4"
DEFAULT_URI=http://127.0.0.1:8001
```

Démarrage :
```bash
php -S 127.0.0.1:8001 -t public router.php
```

Accès : <http://127.0.0.1:8001>

### Le musée ne sera pas publié sur Internet

Ce projet est conçu pour fonctionner **uniquement en local**. Il n'y a ni hébergement prévu ni volonté de mise en ligne publique. C'est une démonstration technique et narrative destinée à être consultée sur cette machine.

## Licence et crédits

### Code

Le code source du projet est original, développé avec Symfony et les bibliothèques open source de son écosystème.

### Contenus

- **Faits réels** : sources scientifiques citées (publications académiques, annonces officielles)
- **Fictions** : créations originales pour ce projet, clairement identifiées
- **Illustrations** : SVG générés par le projet, domaine du musée

### Données personnelles

Le projet ne collecte aucune donnée personnelle :
- Pas de cookies tiers
- Pas de tracking
- Pas d'envoi de données vers des serveurs externes
- Les préférences d'accessibilité sont stockées localement (localStorage)

## Contact et contribution

Ce projet est un démonstrateur technique et narratif. Il n'est pas destiné à évoluer en service public ou à accepter des contributions externes.

Pour toute question sur l'implémentation technique, consulter le `README.md` et les fichiers du dossier `design-system/musee-humanite/`.
