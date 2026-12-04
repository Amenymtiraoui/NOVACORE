# Prompt — ce qu'il reste à faire pour finir le musée

> État réel constaté le 4 décembre 2026, après analyse du projet.
> Les étapes 1 à 7 sont écrites. Les tests PHPUnit existent et passent
> (16 tests, 358 assertions). Il reste une liste courte et précise.

```text
Tu travailles sur le projet Symfony 7.4 LTS situé dans
C:\Users\MSI\Downloads\projet-principale : le « Musée de l'Humanité », musée en
ligne des réussites de l'Humanité de 2006 à 2046, réalisé pour la Nuit de
l'Info 2026.

Stack : Symfony 7.4 LTS, PHP 8.2, Doctrine ORM + migrations + fixtures, Twig,
AssetMapper (aucune étape Node.js), Bootstrap 5, Stimulus, EasyAdmin, Symfony
Security. WampServer fournit MySQL 8.4.7 sur le port 3306.

## Commande de base

PHP et Composer ne sont PAS dans le PATH. Toute commande commence par :

    $env:Path = "C:\wamp64\bin\php\php8.2.29;C:\ProgramData\ComposerSetup\bin;$env:Path"

Serveur de développement : php -S 127.0.0.1:8000 -t public router.php
Serveur de production local : php -S 127.0.0.1:8001 -t public router.php

## État du projet

FAIT ET VÉRIFIÉ
- Étapes 1 à 6 terminées et vérifiées : installation, modèle Doctrine
  (7 entités, 7 repositories, 3 énumérations), fixtures (6 salles, 55 œuvres dont
  37 faits réels sourcés et 18 fictions marquées « Imaginé », 8 expositions,
  4 visites de 21 étapes, 8 témoignages, 1 utilisateur), accueil, salles, fiches
  d'œuvres, frise, visites, expositions, collection insolite, recherche,
  livre d'or, page « À propos », administration EasyAdmin et sécurité.
- Étape 7 écrite : la page `/souvenirs` avec le quiz « Les souvenirs qui
  s'effacent » (18 questions dans src/Data/souvenirs.php, contrôleur
  SouvenirController, gabarit templates/souvenirs/index.html.twig, contrôleur
  Stimulus assets/controllers/souvenirs_controller.js, feuille
  assets/styles/souvenirs.css).
- Une suite de tests PHPUnit existe dans tests/ (ModeleTest,
  RoutesPubliquesTest, RechercheTest, SecurityTest, LivreDorTest,
  SouvenirsTest) et passe : 16 tests, 358 assertions.
- Scripts de contrôle : bin/verifier-modele.php (17), bin/verifier-contenu.php,
  bin/tester-securite.php (25), bin/tester-pages.php (38),
  bin/tester-souvenirs.php.
- Documentation du design system complète (11 fiches de page) et README à
  jour jusqu'à l'étape 7.

CORRIGÉ AU MOMENT MÊME (ne pas les refaire, mais les vérifier)
- Le BOM UTF-8 de `.env.prod.local` bloquait Symfony en environnement prod :
  il a été retiré.
- Le fichier `.env.local.prod`, redondant et NON ignoré par Git alors qu'il
  contenait un secret, a été supprimé. `.gitignore` contient désormais une
  seule ligne `/.env.local.prod`.

## Ce qu'il reste à faire, dans cet ordre

### 1. Créer la base de production

La base `musee_humanite_prod` n'existe pas encore : seul `musee_humanite`
(démonstration) et `musee_humanite_test` (tests) sont présents.

    php bin/console doctrine:database:create --env=prod
    php bin/console doctrine:migrations:migrate --env=prod --no-interaction
    php bin/console doctrine:fixtures:load --env=prod --no-interaction

Vérifier ensuite que la base de production contient bien 6 salles, 55 œuvres,
8 expositions, 4 visites, 21 étapes, 8 témoignages et 1 utilisateur, et que la
base de démonstration n'a pas été modifiée.

### 2. Nettoyer les dossiers vides

`_tmp_symfony` (vide) et `templates/page` (vide, vestige d'un contrôleur de
page supprimé) sont à supprimer. Utiliser la suppression récupérable :

    rm -- "C:\Users\MSI\Downloads\projet-principale\_tmp_symfony"
    rm -- "C:\Users\MSI\Downloads\projet-principale\templates\page"

### 3. Vérifier le site en mode production, en local seulement

Le projet ne doit PAS être publié sur Internet : aucune adresse publique,
aucun nom de domaine, aucun appel à un outil de déploiement.

    php bin/console asset-map:compile
    php bin/console cache:clear --env=prod
    php bin/console cache:warmup --env=prod
    php -S 127.0.0.1:8001 -t public router.php

Puis vérifier à la main, sur http://127.0.0.1:8001 : l'accueil, une salle,
une fiche d'œuvre, la frise, le quiz `/souvenirs`, la recherche, le livre d'or,
la connexion à `/admin`, et une adresse inexistante qui doit répondre 404.

Vérifier aussi que la page d'erreur ne révèle ni le chemin du projet ni la
pile d'exécution, et que le fichier `.env.prod.local` reste hors du dépôt.
Note : Monolog n'est pas installé, les erreurs du serveur PHP apparaissent donc
dans la sortie standard du serveur, et non dans `var/log/prod.log`. C'est
acceptable ; le dire dans le README plutôt que de prétendre qu'un journal
existe.

### 4. Audit navigateur du quiz `/souvenirs`

C'est le seul point de l'étape 7 qui n'a pas encore été vérifié dans un vrai
navigateur. Contrôler :

- une seule question est visible, les dix-sept autres portent `hidden` ;
- une mauvaise réponse affiche un message d'échec et ne lève aucun voile ;
- une bonne réponse lève le voile de la bonne œuvre, incrémente le compteur et
  la barre `<progress>`, affiche l'explication, puis propose « Question
  suivante » ;
- le focus va bien sur le bouton « Question suivante » après une bonne réponse ;
- les raccourcis A, B, C, D et 1, 2, 3, 4 répondent à la question affichée ;
- après rechargement de la page, les souvenirs restaurés le restent et le quiz
  reprend à la première question sans réponse ;
- cocher « Tout révéler d'un coup » lève tous les voiles (règle CSS `:has()`),
  et la page reste lisible ;
- le bouton « Écouter la question » énonce la question affichée ;
- le panneau d'accessibilité du bandeau (« Activer le flou » / « Tout révéler »)
  lève et rabat les voiles sans casser le compteur ;
- la console du navigateur ne signale aucune erreur ni avertissement.

### 5. Écrire les documents de présentation dans `docs/`

Il manque trois documents. Les écrire en français, dans le ton du musée, et
relire chaque texte (le contrôle de contamination passe sur `docs/`).

- `docs/texte-de-presentation.md` : le texte de présentation de cinq minutes,
  à dire ou à lire à voix haute devant un jury de la Nuit de l'Info. Un seul
  récit, pas une liste de fonctionnalités. Plan : le point de départ (un musée
  des réussites, mais honnête, qui sépare les faits sourcés des fictions) ;
  la démonstration (la frise, une fiche d'œuvre, le quiz des souvenirs qui
  s'effacent, la recherche, le livre d'or) ; la question du musée (« et vous,
  que construisez-vous ? ») ; ce qui a été fait et comment (Symfony 7.4,
  Doctrine, Twig, AssetMapper, EasyAdmin, l'accessibilité comme parti pris, la
  modération) ; ce qui reste à faire, dit franchement. Ajouter dans le même
  fichier : un résumé de dix lignes pour un programme ou une affiche, un
  scénario de démonstration minuté (quelles pages ouvrir, dans quel ordre,
  quoi dire), et cinq phrases pour répondre à « pourquoi ce projet en
  soixante minutes ? ».

- `docs/scenario-demonstration.md` : le déroulé de la démonstration minute par
  minute, avec les adresses exactes des pages et les gestes à faire. Peut
  être fusionné avec le fichier précédent si cela reste plus lisible.

- `docs/sources-a-revoir.md` : la liste des fiches dont la référence demande
  encore une relecture, reprise de la page « À propos » et de la section 5.7
  du README, avec pour chacune le point exact qui pose question. Les huit
  fiches concernées sont : Big Bell (2015), Gemasolar (2011), la loi APER
  (2023), la loi AGEC (2020), l'Accord de Paris (2015), le Pacte de Versailles
  (2019), GPT-3 (2020) et Einstein@Home (2015).

### 6. Compléter le README

- ajouter une section « Lancer le musée en production locale » avec les
  commandes exactes du point 3, et une phrase claire : le projet n'est
  volontairement pas publié sur Internet ;
- compléter le journal des étapes : étape 7 en terminé, étape 8 en cours puis
  en terminé ;
- mentionner la suite de tests PHPUnit (`php bin/phpunit`, 16 tests) à côté des
  scripts de contrôle déjà listés ;
- vérifier que la liste des routes incluye `/souvenirs`.

### 7. Passer toute la vérification et ne livrer qu'à zéro échec

    php bin/console lint:twig templates/
    php bin/console lint:yaml config
    php bin/console lint:container
    php bin/console doctrine:schema:validate
    php bin/phpunit
    php bin/verifier-modele.php
    php bin/verifier-contenu.php
    php bin/tester-securite.php
    php bin/tester-pages.php
    php bin/tester-souvenirs.php

Ajouter aussi un scan de contamination sur l'ensemble du projet (fichiers PHP,
Twig, YAML, CSS, JS, Markdown, fichiers .env) : aucun BOM UTF-8, aucun
caractère d'écriture étrangère (chinois, japonais, cyrillique, arabe, grec,
devanagari, hébreu), aucun caractère de remplacement.

## Règles de méthode

- Procéder par étapes courtes, et s'arrêter après chaque livraison pour montrer
  le résultat.
- Donner les commandes exactes, les chemins, le code complet, et la manière de
  tester. Ne jamais laisser de « à compléter ».
- Corriger les erreurs avant d'avancer. Ne pas annoncer une étape terminée tant
  que la vérification n'est pas passée.
- Ne jamais inventer un fait réel ni une source : les œuvres de 2006 à 2026
  sont des faits sourcés, les autres sont marquées « Imaginé ».
- Ne pas publier le projet sur Internet.
- Après chaque rédaction, lancer `bin/verifier-contenu.php`.

## Pièges connus, à ne pas redécouvrir

- PowerShell mange le caractère `^` : écrire `~` pour Composer.
- `foreach ($[...] as $x)` est une erreur de syntaxe en PHP : écrire
  `foreach ([...] as $x)`.
- Un fichier `.env` écrit avec un BOM fait échouer Symfony au démarrage :
  « Loading files starting with a byte-order-mark (BOM) is not supported ».
  Toujours réécrire les fichiers `.env` sans BOM.
- Les fichiers de données placés dans `src/` doivent être exclus de
  `config/services.yaml`, sinon le conteneur ne démarre pas.
- Un champ de formulaire laissé vide est transmis par Symfony comme `null` :
  les setters des entités acceptent `?string` et convertissent `null` en `''`.
- Symfony 7.2+ valide le jeton CSRF via l'en-tête `Sec-Fetch-Site` ; les
  scripts de test doivent envoyer cet en-tête.
- Twig 3 formate les dates avec les conventions anglaises : utiliser le filtre
  `date_fr` de `src/Twig/DateFrExtension.php`.
- Les suppressions passent par `rm -- "<chemin>"` ; la suppression définitive
  est interdite.
```

## Récapitulatif de l'analyse

| Domaine | État | Reste à faire |
|---|---|---|
| Modèle, contenu, fixtures | ✅ complet | — |
| Pages publiques (10 parcours) | ✅ complet | — |
| Administration et sécurité | ✅ complet | — |
| Quiz « Souvenirs qui s'effacent » | ⚠️ code écrit, non vérifié au navigateur | audit navigateur |
| Tests PHPUnit | ✅ 16 tests, 358 assertions | — |
| Scripts de contrôle | ✅ 6 scripts | — |
| Documentation | ⚠️ README à jour, `docs/` incomplet | texte de présentation, scénario, sources |
| Production locale | ❌ bloquée | base manquante, cache, vérification |
| Hygiène du dépôt | ⚠️ corrigé à l'instant | scan de contamination final |
| Dossiers vides | ❌ | `_tmp_symfony`, `templates/page` |
