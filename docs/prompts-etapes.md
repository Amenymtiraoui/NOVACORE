# Prompts des étapes 7 et 8

Ce fichier contient deux prompts prêts à l'emploi, à copier dans une session
d'un assistant de code pour exécuter chaque étape sans perdre le contexte.

---

## Prompt 1 — Étape 7 : « Souvenirs qui s'effacent » et accessibilité complète

```text
Tu travailles sur un projet Symfony 7.4 LTS déjà entièrement écrit, dans
C:\Users\MSI\Downloads\projet-principale. Tu dois finir l'étape 7.

## Le projet en une minute

Musée en ligne des réussites de l'Humanité, de 2006 à 2046, pour la Nuit de
l'Info 2026. Six salles thématiques, une frise chronologique, des visites
guidées, des expositions, une collection insolite, une recherche à filtres, un
livre d'or modéré, une administration EasyAdmin.

Stack : Symfony 7.4 LTS, PHP 8.2, Doctrine ORM + migrations + fixtures, Twig,
AssetMapper (aucune étape Node.js), Bootstrap 5, Stimulus, EasyAdmin, Symfony
Security.

Base de données : `musee_humanite`, MySQL 8.4.7 sur le port 3306, accessed
par WampServer. Les identifiants sont dans `.env.local`, qui est ignoré par Git.

## La commande de base

PHP et Composer ne sont PAS dans le PATH. Toute commande commence par :

    $env:Path = "C:\wamp64\bin\php\php8.2.29;C:\ProgramData\ComposerSetup\bin;$env:Path"

Serveur de développement, à laisser tourner :
    php -S 127.0.0.1:8000 -t public router.php

## L'état de la base (ne pas le modifier)

6 salles · 55 œuvres (37 faits réels sourcés, 18 fictions marquées
« Imaginé », 15 pièces insolites) · 8 expositions · 4 visites (21 étapes) ·
8 témoignages (6 publiés, 2 en attente) · 1 utilisateur.

Compte de démonstration : admin@musee-humanite.fr / musee2026

## Ce que l'étape 7 doit livrer

Une page `/souvenirs` intitulée « Les souvenirs qui s'effacent » : les
dix-huit œuvres de 2027 à 2046 sont voilées, et le visiteur les restaure en
répondant correctement à un quiz de dix-huit questions, chacune ancrée sur un
fait réel de la collection. Un compteur annonce le nombre de souvenirs
restaurés. Le tout doit être utilisable au clavier, announced aux lecteurs
d'écran, désactivable, et fonctionner même sans JavaScript.

## Ce qui est déjà écrit (à ne pas réécrire)

- `src/Data/souvenirs.php` — les dix-huit questions. Chaque entrée contient
  `question`, `reponses` (quatre propositions), `bonneReponse` (index),
  `explication`, `souvenir` (slug de l'œuvre future restaurée) et `oeuvreReelle`
  (titre de l'œuvre réelle sur laquelle la question s'appuie).
- `src/Controller/SouvenirController.php` — la route `/souvenirs`
  (`app_souvenirs`). Elle lit le fichier de données, récupère les œuvres
  futures par `OeuvreRepository::findImaginees()` et rattache à chaque
  question l'entité de l'œuvre future et celle de l'œuvre réelle.
- `templates/souvenirs/index.html.twig` — la page.
- `templates/oeuvre/_card.html.twig` — accepte désormais un paramètre
  optionnel `flou` (booléen) qui ajoute l'état voilé à la carte.
- `assets/controllers/souvenirs_controller.js` — le contrôleur Stimulus :
  quiz, compteur, progression, persistance dans `localStorage` sous la clé
  `mh.souvenirsRestaures`, raccourcis clavier A/B/C/D et 1/2/3/4, écoute de
  l'événement `mh:preference` émis par le panneau d'accessibilité.
- `assets/styles/souvenirs.css` — la mise en page de la page, importée par
  `assets/styles/app.css`. Les classes du quiz elles-mêmes sont dans
  `assets/styles/components.css`.
- `config/services.yaml` — `../src/Data/` est exclu de l'enregistrement des
  services.

## Ce qui reste à faire, dans cet ordre

1. Vérifier la page dans le navigateur : la page s'affiche, une seule question
   est visible, les réponses sont cliquables, une bonne réponse lève le voile de
   la bonne œuvre, le compteur avance, la progression se met à jour, le
   message de fin s'affiche après la dix-huitième question.
2. Vérifier la persistance : recharger la page, les souvenirs restaurés le
   restent, le quiz repart à la première question sans réponse.
3. Vérifier le clavier : tabulation, puis `Entrée` ; raccourcis A, B, C, D ;
   `Tab` atteint le bouton « Question suivante » après une bonne réponse.
4. Vérifier le fonctionnement sans JavaScript : COCHER « Tout révéler d'un coup »
   doit lever tous les voiles grâce au sélecteur CSS `:has()`, et la page
   rester lisible.
5. Vérifier la lecture audio : le bouton « Écouter la question » parle la
   question affichée, grâce au contrôleur Stimulus `lecture` déjà présent.
6. Vérifier le lien avec le panneau d'accessibilité : « Activer le flou » /
   « Tout révéler » dans le bandeau doit lever et abaisser les voiles de la
   page, sans casser le compteur.
7. Contrôler la console du navigateur : zéro erreur, zéro avertissement.
8. Écrire la fiche de conception `design-system/musee-humanite/pages/souvenirs.md`
   (même format que `frise.md` : Intention, Structure, Règles, Accessibilité,
   Jetons).
9. Écrire le script `bin/tester-souvenirs.php`, sur le modèle de
   `bin/tester-pages.php` : contrôles HTTP réels (page 200, dix-huit questions
   présentes, dix-huit œuvres voilées, compteur présent, case « tout révéler »
   présente, lien de retour vers une œuvre réelle) et contrôles sur les données
   (dix-huit questions, quatre réponses chacune, index de bonne réponse dans
   les bornes, dix-huit souvenirs distincts, chaque souvenir correspondant à
   une œuvre future réellement en base).
10. Écrire la section README « Les souvenirs qui s'effacent » et les règles
    d'accessibilité, et mettre à jour le journal des étapes.
11. Lancer toute la vérification (voir plus bas) et corriger jusqu'au zéro
    échec.

## L'accessibilité du musée, en plus du quiz

Ces réglages existent déjà et doivent continuer à fonctionner : taille du texte
(4 paliers), contraste élevé, réduction des animations, activation ou non du
flou des souvenirs. Ils sont mémorisés dans le navigateur et appliqués avant le
premier rendu.

Il faut aussi vérifier, sur les pages existantes, que : le lien d'évitement
fonctionne, le focus est toujours visible, les images ont un texte alternatif,
la hiérarchie des titres ne saute pas de niveau, et que rien n'est réservé à la
souris.

## Règles de méthode

- Procéder par étapes courtes, et s'arrêter après chaque livraison pour me
  montrer le résultat.
- Donner les commandes exactes, les chemins, le code complet, et la manière de
  tester. Ne jamais laisser de « à compléter ».
- Corriger les erreurs avant d'avancer. Ne pas annoncer une étape terminée
  tant que la vérification n'est pas passée.
- Ne jamais inventer un fait réel ni une source. Les œuvres de 2006 à 2026
  sont des faits sourcés, les autres sont marquées « Imaginé ».
- Relire chaque texte rédigé : le contrôle de contamination est obligatoire.

## Vérification complète à passer avant de livrer

    php bin/console lint:twig templates/
    php bin/console lint:yaml config
    php bin/console lint:container
    php bin/console doctrine:schema:validate
    php bin/verifier-modele.php      # 17 contrôles
    php bin/verifier-contenu.php     # 26 contrôles
    php bin/tester-securite.php       # 25 contrôles
    php bin/tester-pages.php          # 38 contrôles
    php bin/tester-souvenirs.php      # nouveau script

## Pièges connus, à ne pas redécouvrir

- PowerShell mange le caractère `^` : écrire `~` pour Composer.
- `foreach ($[...] as $x)` est une erreur de syntaxe en PHP : écrire
  `foreach ([...] as $x)`.
- Les fichiers de données placés dans `src/` doivent être exclus de
  `config/services.yaml`, sinon le conteneur ne démarre pas.
- Un champ de formulaire laissé vide est transmis par Symfony comme `null` :
  les setters des entités acceptent `?string` et convertissent `null` en `''`.
- Symfony 7.2+ valide le jeton CSRF via l'en-tête `Sec-Fetch-Site` ; les
  scripts de test doivent envoyer cet en-tête.
- Twig 3 formate les dates avec les conventions anglaises : utiliser le filtre
  `date_fr` de `src/Twig/DateFrExtension.php`.
- EasyAdmin 5.10 : `MenuItem::linkTo()`, `Action::new()`,
  `Crud::setPageTitle($page, $title)`, et `setChoices()` doit recevoir les
  cases d'énumération.
- Les suppressions passent par `rm -- "<chemin>"`.
- Après chaque rédaction, lancer `bin/verifier-contenu.php` : il contrôle les
  gabarits, le README, le code PHP et la documentation du design system contre
  les contaminations (caractères d'écritures étrangères, anglicismes, mots
  inventés).
```

---

## Prompt 2 — Étape 8 : tests, documentation, production locale, texte de présentation

```text
Tu travailles sur un projet Symfony 7.4 LTS déjà entièrement écrit, dans
C:\Users\MSI\Downloads\projet-principale. Tu dois faire l'étape 8, la dernière.
Le projet ne sera pas mis en ligne : tout reste sur la machine locale.

## Le projet en une minute

Musée en ligne des réussites de l'Humanité, de 2006 à 2046, pour la Nuit de
l'Info 2026. Six salles thématiques, une frise chronologique, des visites
guidées, des expositions, une collection insolite, une recherche à filtres, un
livre d'or modéré, la page « Les souvenirs qui s'effacent » avec son quiz, et
une administration EasyAdmin.

Stack : Symfony 7.4 LTS, PHP 8.2, Doctrine ORM + migrations + fixtures, Twig,
AssetMapper (aucune étape Node.js), Bootstrap 5, Stimulus, EasyAdmin, Symfony
Security.

## La commande de base

PHP et Composer ne sont PAS dans le PATH. Toute commande commence par :

    $env:Path = "C:\wamp64\bin\php\php8.2.29;C:\ProgramData\ComposerSetup\bin;$env:Path"

Base de données : `musee_humanite`, MySQL 8.4.7 sur le port 3306, via
WampServer. Les identifiants sont dans `.env.local`, ignoré par Git.

Compte de démonstration : admin@musee-humanite.fr / musee2026

## L'état de la base (ne pas le modifier)

6 salles · 55 œuvres (37 faits réels sourcés, 18 fictions marquées
« Imaginé », 15 pièces insolites) · 8 expositions · 4 visites (21 étapes) ·
8 témoignages (6 publiés, 2 en attente) · 1 utilisateur.

## Les quatre livrables de l'étape 8

### 1. Une suite de tests automatisés

Écrire de vrais tests dans `tests/` (PHPUnit), et non seulement des scripts
ad hoc. Couvrir au minimum :

- le modèle : 7 entités, 7 repositories, 3 énumérations, les relations et les
  suppressions en cascade ;
- les routes publiques : toutes répondent 200, les adresses inconnues
  répondent 404 ;
- la recherche : les six filtres, la pagination, le comportement devant des
  filtres invalides ;
- la sécurité : `/admin` refusé sans session, connexion et déconnexion, jeton
  CSRF, limitation des tentatives, hachage des mots de passe ;
- le livre d'or : dépôt refusé si incomplet, accepté si complet, témoignage en
  attente de modération, jamais publié automatiquement ;
- le quiz des souvenirs : dix-huit questions, une bonne réponse lève le voile
  de la bonne œuvre, le compteur avance.

Les tests doivent passer sur une base de test dédiée, sans jamais modifier la
base de démonstration. Les scripts existants (`bin/verifier-modele.php`,
`bin/verifier-contenu.php`, `bin/tester-securite.php`, `bin/tester-pages.php`,
`bin/tester-souvenirs.php`) sont conservés : ils vérifient le site en HTTP
réel et restent le filet de sécurité principal.

### 2. Une documentation complète

Compléter le `README.md` pour qu'un lecteur qui arrive de zéro puisse :

- installer le projet sur sa machine, avec les prérequis exacts ;
- créer la base et la remplir ;
- lancer le site en développement et en production ;
- comprendre la structure du code et le modèle de données ;
- administrer le musée, se connecter, modérer le livre d'or ;
- écrire de nouvelles œuvres, de nouvelles salles, de nouvelles visites ;
- lancer les tests et les scripts de vérification ;
- connaître les limites connues : les sources à revérifier, les fictions
  assumées, ce qui n'est pas fait.

Ajouter aussi un fichier `docs/` : le texte de présentation, le scénario de
démonstration, et la liste des sources à relire.

### 3. La version de production, servie en local uniquement

Le projet ne sera PAS publié sur Internet. Aucune adresse publique, aucun nom
de domaine, aucun certificat, aucun appel à un outil de déploiement : tout
reste sur cette machine. L'objectif est de vérifier que le musée fonctionne en
mode production, et que le dépôt ne contient aucun secret.

- créer un fichier `.env.local.prod`, ignoré par Git, contenant :
  `APP_ENV=prod`, `APP_DEBUG=0`, un `APP_SECRET` neuf et aléatoire, et un
  `DATABASE_URL` pointant vers une base dédiée, par exemple
  `musee_humanite_prod`, en utf8mb4 ;
- créer cette base, y appliquer les migrations, puis la remplir avec les
  fixtures : la base de démonstration `musee_humanite` ne doit pas être
  touchée ;
- compiler et versionner les assets (`php bin/console asset-map:compile`),
  vider puis réchauffer le cache (`php bin/console cache:clear --env=prod`
  puis `php bin/console cache:warmup --env=prod`) ;
- lancer le site en mode production sur la machine locale, par exemple
  `php -S 127.0.0.1:8001 -t public router.php`, puis vérifier à la main :
  l'accueil, une salle, une fiche d'œuvre, la frise, le quiz des souvenirs,
  la recherche, le livre d'or, la connexion à `/admin`, et la page 404 ;
- vérifier que le journal d'erreurs (`var/log/prod.log`) ne contient aucune
  entrée, et qu'une page d'erreur ne révèle ni le chemin du projet ni la pile
  d'exécution ;
- vérifier que `.env.local`, `.env.local.prod` et `var/` restent ignorés par
  Git, et qu'aucun secret n'apparaît dans les fichiers suivis ;
- consigner dans le README la procédure exacte pour relancer le site en
  production locale, et mentionner clairement que le projet n'est
  volontairement pas publié.

### 4. Le texte de présentation

Écrire en français, pour un jury de la Nuit de l'Info, un texte de
présentation de cinq minutes environ, à dire ou à lire à voix haute. Il doit
tenir en un seul récit, sans liste de fonctionnalités.

Le plan attendu :

1. le point de départ : un musée des réussites, mais un musée honnête, qui
   sépare les faits sourcés des fictions ;
2. la démonstration : la frise, une fiche d'œuvre, le quiz des souvenirs qui
   s'effacent, la recherche, le livre d'or ;
3. la question du musée : « et vous, que construisez-vous ? » ;
4. ce qui a été fait, et comment : Symfony 7.4, Doctrine, Twig, AssetMapper,
   EasyAdmin, l'accessibilité comme parti pris, la modération ;
5. ce qui reste à faire, dit franchement : les sources à revérifier, les
   fictions assumées, les limites.

Fournir aussi : un résumé de dix lignes pour un programme ou une affiche, un
scénario de démonstration minuté (quelles pages ouvrir, dans quel ordre, quoi
dire), et cinq phrases pour répondre à la question « pourquoi ce projet en
soixante minutes ? ».

## Règles de méthode

- Procéder par étapes courtes, et s'arrêter après chaque livraison pour me
  montrer le résultat.
- Donner les commandes exactes, les chemins, le code complet, et la manière de
  tester. Ne jamais laisser de « à compléter ».
- Corriger les erreurs avant d'avancer. Ne pas annoncer une étape terminée
  tant que la vérification n'est pas passée.
- Ne jamais inventer un fait réel ni une source.
- Le projet ne doit pas être publié sur Internet : ne créer aucune adresse
  publique, aucun nom de domaine, n'utiliser aucun outil de déploiement.
  La production se vérifie en local, sur cette machine seulement.
- Relire chaque texte rédigé : le contrôle de contamination est obligatoire.

## Vérification complète à passer avant de livrer

    php bin/console lint:twig templates/
    php bin/console lint:yaml config
    php bin/console lint:container
    php bin/console doctrine:schema:validate
    php bin/phpunit                       # la nouvelle suite de tests
    php bin/verifier-modele.php
    php bin/verifier-contenu.php
    php bin/tester-securite.php
    php bin/tester-pages.php
    php bin/tester-souvenirs.php

## Pièges connus, à ne pas redécouvrir

- PowerShell mange le caractère `^` : écrire `~` pour Composer.
- `foreach ($[...] as $x)` est une erreur de syntaxe en PHP.
- Les fichiers de données placés dans `src/` doivent être exclus de
  `config/services.yaml`.
- Un champ de formulaire vide est transmis comme `null` par Symfony : les
  setters des entités acceptent `?string`.
- Twig 3 formate les dates à l'anglaise : utiliser le filtre `date_fr`.
- Les suppressions passent par `rm -- "<chemin>"`.
- Après chaque rédaction, lancer `bin/verifier-contenu.php`.
```

---

## Pourquoi ces prompts sont écrits ainsi

Ils reprennent les quatre choses qui ont fait perdre du temps aux étapes
précédentes :

| Leçon | Conséquence dans le prompt |
|---|---|
| PHP et Composer absents du PATH | la ligne `$env:Path` est en tête de chaque prompt |
| Contamination récurrente des textes générés | le contrôle `bin/verifier-contenu.php` est obligatoire et son périmètre est précisé (gabarits, README, code, documentation) |
| Pièges PHP et Symfony rencontrés en route | la section « Pièges connus » évite de les redécouvrir |
| « Ne jamais laisser de à compléter » | la méthode impose des étapes courtes, vérifiées, avec code complet |
