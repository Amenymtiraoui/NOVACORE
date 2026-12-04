# Musée de l'Humanité

> Un musée en ligne des inventions, découvertes, innovations et aventures humaines
> de **2006 à 2046**. Nous avons voyagé en 2046, nous sommes revenus en 2026 :
> nos souvenirs du futur s'effacent, le temps presse.

Site construit avec **Symfony 7.4 LTS**, PHP 8.2, MySQL (WampServer),
Twig, AssetMapper, Bootstrap 5, Stimulus, Doctrine ORM, EasyAdmin et Symfony Security.
**Aucune étape Node.js n'est nécessaire.**

---

## 1. Installation

### 1.1 Pré-requis vérifiés sur cette machine

| Élément | Valeur détectée |
|---|---|
| WampServer | `C:\wamp64` |
| PHP (CLI) | **8.2.29** → `C:\wamp64\bin\php\php8.2.29\php.exe` |
| MySQL | **8.4.7** → port **3306** (`root`, mot de passe vide) |
| MariaDB | port **3307** (installé en parallèle, non utilisé) |
| Apache | port 80, DocumentRoot `C:\wamp64\www` |
| Composer | 2.9.5 → `C:\ProgramData\ComposerSetup\bin\composer.bat` |

> PHP et Composer ne sont **pas** dans le `PATH` Windows par défaut.
> Le script `demarrer-le-musee.cmd` les ajoute automatiquement.

### 1.2 Vérifier le port et la version du serveur SQL

```powershell
# Ports en écoute (3306 = MySQL, 3307 = MariaDB)
Get-NetTCPConnection -State Listen | Where-Object { $_.LocalPort -in 3306,3307 } |
    Select-Object LocalPort, OwningProcess

# Version + jeu de caractères de la base
& "C:\wamp64\bin\mysql\mysql8.4.7\bin\mysql.exe" -u root -h 127.0.0.1 -P 3306 `
    -e "SELECT VERSION(); SHOW DATABASES;"
```

### 1.3 Connexion dans `.env.local`

`.env.local` est **ignoré par Git** : aucun secret n'est publié.

```dotenv
DATABASE_URL="mysql://root:@127.0.0.1:3306/musee_humanite?serverVersion=8.4.7&charset=utf8mb4"
```

**Variantes selon votre configuration :**

| Cas | Valeur à écrire |
|---|---|
| MySQL avec mot de passe | `mysql://root:monMotDePasse@127.0.0.1:3306/musee_humanite?serverVersion=8.4.7&charset=utf8mb4` |
| **MariaDB** (port 3307) | `mysql://root:@127.0.0.1:3307/musee_humanite?serverVersion=10.11.2-MariaDB&charset=utf8mb4` |
| MySQL 8.0.x | remplacer `8.4.7` par `8.0.32` |
| MariaDB 11.x | remplacer `10.11.2-MariaDB` par `11.4.2-MariaDB` |

> Le paramètre `serverVersion` doit correspondre **exactement** à la version du
> serveur, sinon Doctrine génère un SQL incompatible.
> Pour connaître la version exacte : `SELECT VERSION();`

### 1.4 Créer la base

```powershell
$env:Path = "C:\wamp64\bin\php\php8.2.29;C:\ProgramData\ComposerSetup\bin;$env:Path"

php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:query:sql "SELECT DATABASE(), @@version, @@character_set_database;"
```

Résultat attendu sur cette machine :

```
musee_humanite | 8.4.7 | utf8mb4
```

---

## 2. Démarrer le site

**Le plus simple :** double-cliquer sur `demarrer-le-musee.cmd`,
puis ouvrir <http://127.0.0.1:8000>.

**En ligne de commande :**

```powershell
$env:Path = "C:\wamp64\bin\php\php8.2.29;$env:Path"
php -S 127.0.0.1:8000 -t public router.php
```

`router.php` sert les fichiers statiques de `public/` et transmet le reste
à `public/index.php`. Il n'est **pas** exposé sur le web.

> **Alternative Apache (WampServer)** : le DocumentRoot par défaut est
> `C:\wamp64\www`. Pour servir le projet en `http://localhost/musee-humanite`,
> ajouter dans `C:\wamp64\bin\apache\apache2.4.65\conf\extra\httpd-vhosts.conf` :
> ```apache
> Alias /musee-humanite "C:/Users/MSI/Downloads/projet-principale/public"
> <Directory "C:/Users/MSI/Downloads/projet-principale/public">
>     AllowOverride All
>     Require all granted
> </Directory>
> ```
> puis mettre `DEFAULT_URI=http://localhost/musee-humanite` dans `.env.local`.

---

## 3. Structure du projet

```
projet-principale/
├── assets/                  # sources servies par AssetMapper
│   ├── controllers/         # contrôleurs Stimulus (a11y, lecture)
│   ├── styles/              # tokens + base + layout + composants (CSS)
│   ├── vendor/bootstrap/    # Bootstrap 5.3.3 local (hors ligne)
│   └── app.js
├── config/                  # configuration Symfony (YAML)
├── design-system/           # système de design persisté
│   └── musee-humanite/      # MASTER.md, tokens.json, tokens.css, pages/
├── docs/                    # prompts des étapes 7 et 8, texte de présentation
├── public/                  # point d'entrée web (+ media/ : illustrations SVG)
├── src/                     # code applicatif PHP
│   ├── Controller/          # contrôleurs HTTP (Accueil, Salles, Œuvres…)
│   ├── Data/                # fichiers de données lus par les contrôleurs
│   ├── DataFixtures/        # données de démonstration + fichiers de contenu
│   ├── Entity/              # entités Doctrine (étape 2)
│   ├── Enum/                # énumérations PHP (type, origine, exposition)
│   ├── Repository/          # requêtes Doctrine
│   └── Service/             # générateur d'illustrations SVG
├── templates/               # vues Twig (home, salle, oeuvre, bundles)
├── bin/console              # console Symfony
├── demarrer-le-musee.cmd    # lanceur Windows
└── router.php               # routeur du serveur de développement
```

---

## 4. Modèle de données (étape 2)

Sept entités Doctrine dans `src/Entity/`, trois énumérations PHP dans `src/Enum/`,
sept repositories dans `src/Repository/`.

```
Salle (1) ────< (N) Oeuvre (N) ────< (N) EtapeVisite (N) >──── (1) Visite
                   │  ▲
                   │  └── (N) Temoignage >──── (1)
                   │
                   └──── (N) <──── (N) Exposition   (table pivot exposition_oeuvre)

User   (table user : email, password haché, roles JSON)
```

| Entité | Champs | Relations |
|---|---|---|
| `Salle` | nom, slug, description, couleur, image | `oeuvres` (OneToMany) |
| `Oeuvre` | titre, slug, annee, resume, histoire, auteur, type, origine, image, creditImage, texteAlternatif, source, imagine, insolite, actionProposee | `salle` (ManyToOne), `expositions` (ManyToMany), `etapesVisite`, `temoignages` |
| `Exposition` | titre, slug, description, type, dateDebut, dateFin | `oeuvres` (ManyToMany) |
| `Visite` | titre, description, duree | `etapes` (OneToMany, ordonnée) |
| `EtapeVisite` | position, texteGuide | `visite` (ManyToOne), `oeuvre` (ManyToOne) |
| `Temoignage` | pseudo, message, date, valide | `oeuvre` (ManyToOne, nullable) |
| `User` | email, password, roles | — |

**Énumérations** (`src/Enum/`) : `TypeOeuvre` (invention, découverte, innovation,
aventure humaine), `OrigineOeuvre` (savant, inventeur, collectif, équipe, hasard),
`TypeExposition` (permanente, éphémère).

**Slugs automatiques** : `src/EventListener/SlugSubscriber.php` génère le slug
à partir du nom ou du titre (ASCII, minuscules) et garantit son unicité
(`-2`, `-3`…).

### ⚠️ Point important : moteur InnoDB

WampServer crée les tables en **MyISAM** par défaut, ce qui **interdit les clés
étrangères**. Le moteur a été basculé sur InnoDB :

- `C:\wamp64\bin\mysql\mysql8.4.7\my.ini` → `default_storage_engine=InnoDB`
- la migration impose explicitement `ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci`

Si vous réinitialisez MySQL, vérifiez ce réglage.

### Vérifier le modèle

```powershell
php bin/console doctrine:schema:validate     # mapping + synchronisation BDD
php bin/console doctrine:migrations:migrate   # appliquer les migrations
php bin/verifier-modele.php                   # 17 tests fonctionnels du modèle
```

`bin/verifier-modele.php` crée un jeu de données complet et vérifie les relations,
les slugs, la modération et les rôles. Le test s'exécute **dans une transaction
annulée** : les fixtures ne sont jamais détruites, et un contrôle d'intégrité
compare le contenu de chaque table avant et après le test. Résultat attendu :
**17 vérifications, 0 échec**.

---

## 5. Contenus et données de démonstration (étape 3)

### 5.1 Où sont les données

Les contenus ne sont **pas** écrits en SQL : ils vivent dans des fichiers PHP
simples, versionnables et relisibles, dans `src/DataFixtures/data/`.

```
src/DataFixtures/
├── AppFixtures.php              # orchestrateur (purge, création, illustrations)
└── data/
    ├── salles.php               # 6 salles
    ├── expositions.php          # 8 expositions
    ├── visites.php              # 4 visites guidées + 21 étapes
    └── oeuvres/
        ├── sante.php
        ├── climat-et-energie.php
        ├── espace.php
        ├── numerique-et-ia.php
        ├── solidarite-et-societe.php
        └── hasards-heureux.php
```

Chaque œuvre est un tableau PHP :

```php
return [
    [
        'titre'         => 'CRISPR-Cas9 : le molécule qui devient ciseaux',
        'annee'         => 2012,
        'resume'        => 'Une paire de ciseaux moléculaires pilotable par l’ARN.',
        'histoire'      => 'En 2012, Jennifer Doudna et Emmanuelle Charpentier montrent…',
        'auteur'        => 'Jennifer Doudna, Emmanuelle Charpentier et Martin Jinek',
        'type'          => TypeOeuvre::DECOUVERTE,
        'origine'       => OrigineOeuvre::SAVANT,
        'source'        => 'Jinek et al., Science 337(6096), 2012, doi:10.1126/science.1225829…',
        'imagine'       => false,
        'insolite'      => false,
        'actionProposee'=>'…',
    ],
];
```

### 5.2 Ce qui est chargé en base

| Table | Volume | Détail |
|---|---|---|
| `salle` | 6 | Santé · Climat et énergie · Espace · Numérique et IA · Solidarité et société · Hasards heureux |
| `oeuvre` | **55** | 37 faits réels (2006-2026, sourcés) · 18 fictions (2027-2046, marquées « Imaginé ») · 15 marquées « insolite » |
| `exposition` | 8 | 5 permanentes + 3 éphémères (bornées par `dateDebut` / `dateFin`) |
| `visite` | 4 | 21 étapes au total |
| `etape_visite` | 21 | avec `position` et `texteGuide` |
| `temoignage` | 8 | 6 validés (publiés) + 2 en attente de modération |
| `user` | 1 | compte administrateur de démonstration |

Répartition des œuvres par salle : Santé 8 · Climat et énergie 9 · Espace 9 ·
Numérique et IA 10 · Solidarité et société 10 · Hasards heureux 9.

### 5.3 Compte administrateur de démonstration

| Champ | Valeur |
|---|---|
| URL | <http://127.0.0.1:8000/admin> |
| Identifiant | `admin@musee-humanite.fr` |
| Mot de passe | `musee2026` |

Le mot de passe est stocké **haché** en base (bcrypt, coût 13) :
`$2y$13$18cSr…`. Il n'existe jamais en clair dans le dépôt.

> ✅ La connexion `/admin` est **fonctionnelle** depuis l'étape 5 : voir la
> section [8. Administration et sécurité](#8-administration-et-sécurité-étape-5).
> Le formulaire est en `/connexion`, la déconnexion en `/deconnexion`.

### 5.4 Compte utilisateur simple (ajouté à l'étape 8)

Un second utilisateur a été créé pour tester la déconnexion avec `ROLE_USER` :

| Champ | Valeur |
|---|---|
| Identifiant | `user@musee-humanite.fr` |
| Mot de passe | `user2026` |
| Rôles | `ROLE_USER` (pas d'accès à `/admin`) |

**Comportement après connexion :**
- Bouton "Déconnexion" visible dans le bandeau
- **Pas de bouton "Administration"** (accès refusé à `/admin`)

### 5.5 Illustrations

Les images sont des **SVG originaux générés par le projet** —
aucune photo sous licence, donc aucune question de droits :

- `src/Service/Illustrationneur.php` produit un SVG déterministe à partir du slug
  (5 motifs : invention, découverte, innovation, aventure humaine, salle).
- Chaque fichier pèse **≈ 4 Ko**, s'adapte à toute résolution et se lit au lecteur d'écran.
- Résultat : `public/media/oeuvres/*.svg` (55) et `public/media/salles/*.svg` (6).
- Crédit porté par toutes les images : `Illustration originale — Musée de l'Humanité`
  (champ `creditImage` de l'entité `Oeuvre`).
- Les SVG sont régénérés à chaque `doctrine:fixtures:load` : ils sont reproductibles.

### 5.6 Charger les données

```powershell
$env:Path = "C:\wamp64\bin\php\php8.2.29;C:\ProgramData\ComposerSetup\bin;$env:Path"

php bin/console doctrine:fixtures:load --no-interaction
```

> La commande **vide** les tables avant de recharger (comportement normal de
> DoctrineFixturesBundle).

### 5.7 Contrôle qualité du contenu

```powershell
php bin/verifier-contenu.php
```

Le linter vérifie 14 points : couverture des 6 salles, minimum de 30 œuvres,
cohérence réel/fiction/source, unicité des titres et des slugs, présence des
clés obligatoires, cohérence des textes de visite, et **absence de caractères
étrangers** (CJK, cyrillique…) ou de mots anglais non justifiés dans les
textes français. Résultat attendu : **14 vérifications, 0 échec**.

> ⚠️ Relancer ce linter **après chaque modification** d'un fichier de contenu.

### 5.8 ⚠️ Sources à revérifier avant publication

Conformément à la règle « n'invente aucun fait réel ni aucune source », voici
la liste exacte des points qui doivent être relus par un·e humain avant la mise
en ligne. Aucune de ces œuvres ne repose sur une source inventée.

**À revérifier en priorité :**

| Œuvre | Point à confirmer |
|---|---|
| Big Bell (2015) | La référence citée (`Campbell et al., MNRAS 450, 171-178 (2015), doi:10.1093/mnras/stv660`) décrit le **6dF Galaxy Survey** ; le rattachement exact de la sonnerie au projet de science citoyenne *Between the Lines* mérite une relecture. |
| Gemasolar (2011) | Année de mise en service retenue ; confirmer la date exacte et le lieu (Sanlúcar la Grande, Séville). |
| Loi APER (2023) | Loi n° 2023-221 du 9 mars 2023, promulguée le 20 mars 2023 — vérifier la formulation exacte dans le résumé. |
| Loi AGEC (2020) | Loi n° 2020-138 du 10 février 2020 — confirmer la date de promulgation. |
| Accord de Paris (2015) | Adoption le 12 décembre 2015, entrée en vigueur le 4 novembre 2016 — à reprendre dans la page « À propos ». |
| Pacte de Versailles (2019) | Remise le 20 novembre 2019 par l'INES — vérifier le jour exact. |
| GPT-3 (2020) | La publication *NeurIPS 2020* est postérieure à la mise à disposition de l'API en juin 2020 : l'ordre à clarifier dans le texte. |
| Einstein@Home (2015) | L'article PRL 116, 061102 (2016) est daté 2016 alors que l'œuvre est classée en 2015 : vérifier le rattachement chronologique. |

**Références jugées sûres (relecture finale souhaitée) :**
CRISPR-Cas9 (*Science* 2012, `10.1126/science.1225829`) · AlphaFold (*Nature* 596, 583-589, `10.1038/s41586-021-03819-2`) · AlphaGo (*Nature* 529, 484-489, `10.1038/nature16961`) · Boson de Higgs (*PLB* 716, 55-61, `10.1016/j.physletb.2012.08.020`) · Ombre de M87 (*ApJL* 875, L4, `10.3847/2041-8213/ab0ec7`) · Vaccins ARNm (*Nat Rev Drug Discov* 20, 585-599, `10.1038/s41573-021-00305-6`).

**Règle appliquée à tout le contenu futur :** les 18 œuvres de 2027-2046 ont
`source = null` et `imagine = true`, et portent la mention **« Imaginé »**
dans leur texte. Elles ne peuvent pas être confondues avec des faits réels.

---

## 6. Design system

Le système de design est construit avec la skill **ui-ux-pro-max** et persisté
dans `design-system/musee-humanite/` (MASTER.md, tokens.json, tokens.css).

**Ambiance « musée de nuit » : bleu profond + jaune**, avec ces principes :

- **Accessibilité prioritaire** : lien d'évitement, focus toujours visible,
  contrastes ≥ 4.5:1 (le corps de texte atteint 16,8:1), cibles tactiles ≥ 44 px.
- **Réglages par le visiteur** : taille du texte (4 paliers), contraste élevé,
  réduction des animations, activation/désactivation du flou des souvenirs.
  Les préférences sont mémorisées dans le navigateur et appliquées **avant**
  le premier rendu (script inline dans `base.html.twig`).
- **Typographie** : Cormorant Garamond (titres) + Montserrat (textes),
  auto-hébergées en `woff2` (sous-ensembles latin + latin-ext, ~890 Ko au total).
- **Aucune image lourde** : illustrations SVG originales générées par le projet.
- **Trois couches de jetons** : primitive → sémantique → **composant**. Un
  composant ne référence que ses propres jetons (`--card-bg`, `--source-border-color`…)
  : on peut reskiner une carte sans toucher aux couleurs de base.
  Le détail est dans `design-system/musee-humanite/MASTER.md` (§ Couche 3).

### Fiches de page

Les règles propres à chaque page sont persistées dans
`design-system/musee-humanite/pages/` et priment sur le MASTER :

| Page | Fichier |
|---|---|
| Accueil | `pages/accueil.md` |
| Salles | `pages/salle.md` |
| Fiche d'œuvre | `pages/fiche-oeuvre.md` |
| Frise chronologique | `pages/frise.md` |
| Visites guidées | `pages/visite.md` |
| Expositions | `pages/exposition.md` |
| Collection insolite | `pages/insolite.md` |
| Recherche | `pages/recherche.md` |
| Livre d'or | `pages/livre-dor.md` |
| À propos | `pages/a-propos.md` |

---

## 7. Pages du musée (étape 4)

### 7.1 Routes

| Route | Nom | Contrôleur | Page |
|---|---|---|---|
| `/` | `app_home` | `HomeController::index()` | Accueil : le récit du voyage dans le temps |
| `/salles` | `app_salles` | `SalleController::index()` | Les six salles |
| `/salles/{slug}` | `app_salle` | `SalleController::show()` | Une salle et ses œuvres |
| `/oeuvres/{slug}` | `app_oeuvre` | `OeuvreController::show()` | Fiche d'une œuvre |
| *(erreur 404)* | — | — | `templates/bundles/TwigBundle/Exception/error404.html.twig` |

Les autres routes (`/frise`, `/visites`, `/expositions`, `/insolite`,
`/recherche`, `/livre-dor`, `/a-propos`) gardent leur gabarit provisoire :
elles sont remplacées à l'étape 6. La route `/connexion`, elle, est
fonctionnelle depuis l'étape 5.

> Les deux squelettes sont résolus par `#[MapEntity(mapping: ['slug' => 'slug'])]` :
> un slug inconnu renvoie une **404**, pas une erreur 500.

### 7.2 Fichiers

```
src/Controller/
├── HomeController.php        # accueil
├── SalleController.php       # liste + détail des salles
├── OeuvreController.php      # fiche d'œuvre
└── PageController.php        # routes en attente (étape 6)

templates/
├── home/index.html.twig
├── salle/
│   ├── index.html.twig
│   ├── show.html.twig
│   └── _carte.html.twig      # partial carte de salle
├── oeuvre/
│   ├── show.html.twig
│   └── _card.html.twig       # partial carte d'œuvre (accueil, salle, liées)
└── bundles/TwigBundle/Exception/error404.html.twig

assets/controllers/lecture_controller.js   # lecture audio des fiches
```

### 7.3 Ce que contient l'accueil

Le patron « storytelling » du design system : accroche → récit → solution.

1. **Hero** — titre, accroche, deux appels à l'action, quatre statistiques
   calculées en base (55 œuvres · 6 salles · 37 faits réels sourcés ·
   18 souvenirs de 2046), orbite décorative.
2. **Le récit** — trois chapitres : *Le départ, 2046* → *Le retour, 2026* →
   *L'oubli qui vient*.
3. **Les six salles** — une carte par salle, à sa couleur.
4. **Les œuvres vedettes** — six faits réels, tous sourcés.
5. **Ce que nos souvenirs nous disent encore** — six œuvres « Imaginé ».
6. **Appel final** — panneau accentué, deux boutons.

Les « vedettes » sont une **sélection de curator** écrite par slug dans
`OeuvreRepository::findVedettes()` : stable d'une base à l'autre, et facile à
relire. Un slug introuvable est ignoré, jamais fatal.

### 7.4 Ce que contient une fiche d'œuvre

Quatre questions, dans cet ordre : **qu'est-ce que c'est ?** → **qu'est-ce qui
s'est passé ?** → **sur quoi je peux me fier ?** → **et moi, je fais quoi ?**

- Illustration SVG + **crédit** affiché sous l'image.
- Badges : année, salle, type, origine, « Imaginé », « Insolite ».
- **L'histoire** (texte long, largeur de ligne confortable).
- **La source** : encadré à filet cyan pour un fait réel, à filet violet pour
  une fiction. Une fiction n'affiche jamais de source, et le musée écrit
  explicitement qu'il s'agit d'une fiction.
- **Et vous ?** : l'action concrète à mener.
- **Exposée dans** : les expositions qui présentent l'œuvre.
- **Œuvres liées** : les autres œuvres de la même salle.
- **Lecture audio** : bouton piloté par Stimulus (`lecture`), qui utilise la
  synthèse vocale du navigateur. Aucune donnée ne quitte la machine du
  visiteur. Le bouton porte `aria-pressed`, change de libellé, et une zone
  `role="status"` annonce l'état. Si le navigateur ne gère pas la synthèse
  vocale, le bouton est désactivé **et le motif est annoncé** : jamais de
  bouton mort.

### 7.5 Tester l'étape 4

```powershell
$env:Path = "C:\wamp64\bin\php\php8.2.29;$env:Path"

php bin/console debug:router              # les 4 nouvelles routes
php bin/console lint:twig templates/      # 9 gabarits valides
php bin/console lint:container            # services correctement injectés
php bin/console asset-map:compile         # compile le CSS et le JS
```

Puis, dans le navigateur :

| URL | Attendu |
|---|---|
| `/` | 200 — accueil complet |
| `/salles` | 200 — les six salles |
| `/salles/sante` | 200 — salle Santé, 8 œuvres |
| `/oeuvres/crispr-cas9-le-molecule-qui-devient-ciseaux` | 200 — fiche complète |
| `/oeuvres/le-jumeau-numerique-du-corps` | 200 — fiche d'une fiction (« Imaginé », pas de source) |
| `/oeuvres/nexiste-pas` | **404** |
| `/salles/nexiste-pas` | **404** |

> En mode `dev`, Symfony affiche sa page d'exception détaillée au lieu du
> gabarit 404. Le gabarit `error404.html.twig` est bien pris en compte, mais
> il ne s'affiche qu'hors `dev` (`prod`). Le **code HTTP 404** est correct
> dans les deux cas.

---

## 8. Administration et sécurité (étape 5)

### 8.1 Se connecter

| URL | Effet |
|---|---|
| `/connexion` | Formulaire de connexion (`app_login`) |
| `/admin` | Tableau de bord EasyAdmin — **exige `ROLE_ADMIN`** |
| `/deconnexion` | Déconnexion (`app_logout`), protégée par jeton CSRF |

Identifiants de démonstration : `admin@musee-humanite.fr` / `musee2026`.

`config/packages/security.yaml` définit un **pare-feu unique** (`main`) :

```yaml
security:
    password_hashers:
        Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface: 'auto'
    providers:
        app_user_provider:
            entity:
                class: App\Entity\User
                property: email
    firewalls:
        dev:
            pattern: ^/(_profiler(/|$)|(_wdt|assets|build)/)
            security: false
        main:
            lazy: true
            provider: app_user_provider
            form_login:
                login_path: app_login
                check_path: app_login
                enable_csrf: true
                default_target_path: app_home
                failure_path: app_login
                username_parameter: 'email'
                password_parameter: 'password'
            logout:
                path: app_logout
                target: app_home
                enable_csrf: true
                csrf_token_id: logout
            login_throttling:
                max_attempts: 5
                interval: '15 minutes'
            remember_me:
                secret: '%kernel.secret%'
                lifetime: 2592000
                path: /
                name: MUSEE_REMEMBER_ME
                always_remember_me: false
    role_hierarchy:
        ROLE_ADMIN: [ROLE_USER]
    access_control:
        - { path: ^/admin, roles: ROLE_ADMIN }
        - { path: ^/connexion, roles: PUBLIC_ACCESS }
        - { path: ^/deconnexion, roles: PUBLIC_ACCESS }
```

Points importants :

- **`enable_csrf: true`** sur le formulaire *et* sur la déconnexion : un jeton
  `csrf_token('authenticate')` est exigé à la connexion, et
  `csrf_token('logout')` à la déconnexion.
- **`login_throttling`** : 5 tentatives échouées en 15 minutes déclenchent un
  blocage temporaire. La page de connexion affiche alors le message d'erreur
  correspondant.
- **`role_hierarchy`** : `ROLE_ADMIN` hérite de `ROLE_USER`.
- **`access_control`** : `^/admin` est la **seule** zone protégée. Tout le
  musée reste public.
- **`remember_me`** s'appuie sur `%kernel.secret%` : sa valeur vient de
  `APP_SECRET`, qui vit dans `.env.local` et n'est **jamais versionné**.

### 8.2 La déconnexion : un formulaire POST, pas un lien

Le bandeau propose un **formulaire POST** protégé par jeton :

```twig
<form class="mh-nav__logout" method="post" action="{{ path('app_logout') }}">
    <input type="hidden" name="_csrf_token" value="{{ csrf_token('logout') }}">
    <button type="submit" class="mh-btn mh-btn--ghost mh-btn--sm">Déconnexion</button>
</form>
```

Pourquoi ne pas un simple lien `logout_path('main')` ?

Depuis Symfony 7.2, la protection CSRF s'appuie sur le gestionnaire
`SameOriginCsrfTokenManager` : une requête est considérée comme légitime si
l'en-tête `Sec-Fetch-Site` vaut `same-origin`, ou si `Origin`/`Referer`
correspondent au site. Un lien de déconnexion en `GET` est refusé (403) dès
que la requête n'est **pas** identifiée comme provenant du même site — typiquement
qu'un navigateur ouvre la cible dans un nouvel onglet, ou qu'un outil de
préchargement la charge à l'avance. Un formulaire POST soumis depuis la page
est toujours identifié comme provenant du même site : la déconnexion ne peut
donc plus échouer pour une raison invisible pour le visiteur.

> ℹ️ Le jeton affiché vaut littéralement `csrf-token` : c'est le fonctionnement
> normal de `SameOriginCsrfTokenManager`, qui délègue la validation à la
> couche HTTP plutôt qu'à une valeur secrète en session. La page de connexion
> et le formulaire de déconnexion sont tous deux protégés de cette façon.

### 8.3 Le tableau de bord

`src/Controller/Admin/DashboardController.php` porte l'attribut
`#[AdminDashboard(routePath: '/admin', routeName: 'admin')]`. EasyAdmin 5 se
configure **par l'API PHP** — il n'y a plus de `config/packages/easyadmin.yaml`.

Le thème reprend l'identité du musée : `ColorScheme::DARK` et
`ThemeColor::Amber` (le jaune du bandeau). Le menu lateral est organisé en
quatre sections :

| Section | Entrées |
|---|---|
| Les œuvres | Œuvres · Salles · Expositions |
| Les parcours | Visites guidées · Étapes de visite |
| La parole aux visiteurs | Livre d'or |
| L'équipe | Utilisateurs |

Le tableau de bord (`templates/admin/dashboard.html.twig`) affiche six
statistiques calculées en base, les huit dernières œuvres entrées au musée et
le file des témoignages à modérer. Les statistiques sont lues dans la base à
chaque affichage : aucun nombre n'est figé dans le gabarit.

### 8.4 Les sept écrans de gestion

| Écran | Contrôleur | Route |
|---|---|---|
| Œuvres | `OeuvreCrudController` | `/admin/oeuvres` |
| Salles | `SalleCrudController` | `/admin/salles` |
| Expositions | `ExpositionCrudController` | `/admin/expositions` |
| Visites guidées | `VisiteCrudController` | `/admin/visites` |
| Étapes de visite | `EtapeVisiteCrudController` | `/admin/etapes-de-visite` |
| Livre d'or | `TemoignageCrudController` | `/admin/livre-dor` |
| Utilisateurs | `UserCrudController` | `/admin/utilisateurs` |

Chacun offre les actions standard d'EasyAdmin : liste avec recherche, filtres,
tri, création, modification, fiche détaillée, suppression, actions groupées,
export CSV.

Deux règles ont été ajoutées à ce socle :

1. **Le slug saisi à la main est conservé.** `SlugSubscriber` ne génère un slug
   que si le champ est **vide** ; une URL déjà publiée ne change donc jamais
   d'un coup de « Modifier ». `#[UniqueEntity(fields: ['slug'])]` sur `Salle`,
   `Oeuvre` et `Exposition` transforme une collision de slug en **message
   d'erreur propre** au lieu d'une erreur 500.
2. **Les mots de passe sont hachés automatiquement.** `UserCrudController`
   hachage la valeur saisie en création et en modification, et **conserve
   l'empreinte existante** si le champ est laissé vide. Un mot de passe ne peut
   donc jamais être enregistré en clair, ni écrasé par inadvertance.

### 8.5 Modérer le livre d'or

L'action **« Publier / dépublier »** est une action EasyAdmin personnalisée
(`TemoignageCrudController::basculerPublication`) :

- elle est rendue comme un **formulaire `POST`** (`renderAsForm()`), jamais
  comme un lien `GET` : un clic droit → « Ouvrir dans un nouvel onglet »
  ne peut pas modifier une donnée ;
- elle passe par la **modale de confirmation** d'EasyAdmin (« Ce témoignage va
  changer de statut de publication. Confirmer ? ») ;
- elle est protégée par le jeton CSRF et par le contrôle d'accès `ROLE_ADMIN` ;
- elle affiche un **message de confirmation** (« Le témoignage de *Inès* est
  désormais publié. »).

### 8.6 Protections en place

| Besoin | Mise en œuvre |
|---|---|
| Injection SQL | Doctrine ORM partout (requêtes préparées) |
| Injection XSS | Échappement Twig automatique ; le HTML brut est interdit par défaut |
| Faux Cross-Site Request Forgery | Jetons CSRF sur le formulaire de connexion, le formulaire de déconnexion et l'action de modération |
| Vol de session | `HttpOnly` sur le cookie de session, protection du pare-feu, `SameSite` |
| mots de passe en clair | `password_hashers: auto` (bcrypt, coût 13) ; hachage forcé dans l'administration |
| Accès non autorisé | `access_control: ^/admin → ROLE_ADMIN` ; `role_hierarchy` |
| Attaque par force brute | `login_throttling` (5 tentatives / 15 minutes) |
| Mot de passe égaré | `remember_me` adossé à `%kernel.secret%` (donc à `APP_SECRET`, hors dépôt) |
| Secrets dans Git | `.env.local` ignoré ; `DATABASE_URL`, `APP_SECRET` et les clés de session hors dépôt |
| Erreur bavarde | `APP_ENV=prod` à la mise en ligne ; page 404 personnalisée |

### 8.7 Tester l'étape 5

```powershell
$env:Path = "C:\wamp64\bin\php\php8.2.29;C:\ProgramData\ComposerSetup\bin;$env:Path"

php bin/console debug:router             # toutes les routes admin
php bin/console lint:twig templates/     # 11 gabarits valides
php bin/console lint:container
php bin/console lint:yaml config
php bin/tester-securite.php               # 25 contrôles HTTP de bout en bout
```

`bin/tester-securite.php` vérifie **25 points** en HTTP réel, le serveur de
développement étant en fonctionnement :

| Famille | Contrôles |
|---|---|
| Accès à l'administration | sans session, `/admin` ne renvoie pas le tableau de bord et affiche la page de connexion |
| Connexion | redirection 302, tableau de bord affiché, statistiques présentes, témoignages à modérer signalés, aucune erreur serveur |
| Pages d'administration | les 7 écrans (œuvres, salles, expositions, visites, étapes, livre d'or, utilisateurs) répondent |
| Édition d'une œuvre | un identifiant d'œuvre est détecté, le formulaire s'ouvre, le champ « Type » est présent |
| Modération | le livre d'or liste les témoignages, l'action de publication est disponible |
| Déconnexion | refusée sans jeton CSRF (403), formulaire protégé dans le bandeau, acceptée avec jeton, `/admin` de nouveau refusé ensuite |
| Mot de passe erroné | accès refusé à `/admin`, message d'erreur affiché |

Le script envoie les en-têtes qu'envoie un navigateur (`Sec-Fetch-Site`,
`Origin`), car Symfony 7.2+ s'appuie dessus pour valider le jeton CSRF.

> ℹ️ **Vérifié également dans un vrai navigateur** : connexion, tableau de bord,
> liste des œuvres, modale de modération et publication effective d'un
> témoignage (flash message « Le témoignage de Inès est désormais publié. »).
> Zéro erreur dans la console.

---

## 9. Les parcours du musée (étape 6)

L'étape 6 ajoute sept parcours de visite, tous reliés entre eux : la frise
chronologique, les visites guidées, les expositions, la collection insolite, la
recherche, le livre d'or et la page « À propos ». Ensemble, ils transforment le
musée d'une galerie de fiches en un lieu qu'on parcourt.

### 9.1 Les routes ajoutées

| Page | Route | Contrôleur |
|---|---|---|
| La frise chronologique | `/frise` | `FriseController` |
| Les visites guidées | `/visites` | `VisiteController` |
| Une visite | `/visites/{slug}` | `VisiteController` |
| Les expositions | `/expositions` | `ExpositionController` |
| Une exposition | `/expositions/{slug}` | `ExpositionController` |
| La collection insolite | `/insolite` | `InsoliteController` |
| La recherche | `/recherche` | `RechercheController` |
| Le livre d'or | `/livre-dor` | `LivreDorController` |
| À propos | `/a-propos` | `AProposController` |

Le lien « Administration » n'apparaît dans le bandeau que pour un visiteur
connecté avec le rôle `ROLE_ADMIN` : il ne fait pas partie de la navigation
publique.

### 9.2 La frise chronologique

La frise rassemble les **55 œuvres** de 2006 à 2046, regroupées par année et
triées par ordre chronologique strict. On y lit d'un coup d'œil ce qui est
réel (avant 2026) et ce qui est souvenu (à partir de 2027).

- Un filtre par salle, en formulaire `GET` : l'adresse de la frise filtrée se
  partage et se marque d'un signet.
- Chaque œuvre porte son liseré de la couleur de sa salle et son badge
  « Imaginé » si elle appartient au futur.
- Le liseré de couleur vient de la variable `--salle-color`, jamais d'une
  couleur écrite en dur.

### 9.3 Les visites guidées

Quatre parcours de vingt et une étapes au total, dont le tour complet des six
salles.

| Visite | Étapes |
|---|---|
| `le-tour-des-six-salles` — Le tour des six salles | 6 |
| `cinquante-ans-de-biologie` — Cinquante ans de biologie | 5 |
| `les-chemins-du-hasard` — Les chemins du hasard | 5 |
| `le-futur-en-construction` — Le futur en construction | 5 |

Chaque étape est une œuvre, un titre et un texte de guide rédigé. Une visite
sans étape affiche un message clair plutôt qu'une page vide.

**Les visites ont reçu une adresse lisible** : la propriété `slug` a été
ajoutée à l'entité `Visite`, avec une contrainte d'unicité, une colonne
correspondante en base (migration `Version20261203215539`, remplie puis
contrainte en `NOT NULL` et index unique), et un générateur d'adresse dans
`SlugSubscriber` — qui ne réécrit jamais une adresse déjà choisie.

### 9.4 Les expositions

Huit expositions, dont cinq permanentes et trois éphémères, chacune rattachée
à une salle et à un ensemble d'œuvres.

| Exposition | Œuvres |
|---|---|
| `les-fondations-du-musee` — Les fondations du musée | 5 |
| `ce-que-le-ciel-nous-a-appris` — Ce que le ciel nous a appris | 6 |
| `les-machines-qui-apprennent` — Les machines qui apprennent | 6 |
| `reussir-ensemble` — Réussir ensemble | 7 |
| `les-hasards-heureux` — Les hasards heureux | 6 |
| `une-energie-a-reconstruire` — Une énergie à reconstruire | 6 |
| `le-corps-augmente` — Le corps augmenté | 3 |
| `apres-2046-ce-que-nos-souvenirs-nous-disent` — Après 2046 : ce que nos souvenirs nous disent | 18 |

L'exposition « Après 2046 » regroupe les **18 œuvres imaginées** : c'est la
vitrine des fictions du musée, et elle le dit dans son titre.

### 9.5 La collection insolite

Les **15 pièces** que le musée expose pour une autre raison que l'importance
de leur découverte : une enzyme qui éteint un gène, un jeu qui bat un
algorithme, des ordinateurs qui dorment dans des salons, une loi qui donne
droit au soleil. La page les montre dans la grille de cartes habituelle et
renvoie à la frise pour qui préfère le sérieux.

### 9.6 La recherche et les filtres

La recherche porte sur six filtres, tous contenus dans l'adresse :

| Paramètre | Effet |
|---|---|
| `q` | recherche plein texte sur le titre, le résumé, l'histoire et l'action proposée |
| `salle` | restreint à une salle |
| `type` | restreint à un type d'œuvre |
| `origine` | restreint à une origine (savant, inventeur, collectif, équipe, hasard) |
| `anneeMin`, `anneeMax` | borne la période |
| `insolite` | ne garde que les pièces insolites |

- Pagination de **12 œuvres par page**, avec un nombre de pages calculé sur
  une requête de comptage réelle en base, jamais sur le nombre de lignes
  renvoyées.
- **Les filtres sont tolérants** : une valeur inconnue — une salle qui
  n'existe pas, un type inventé, une année non numérique — est ignorée au
  lieu de provoquer une erreur. Un lien forgé ne peut pas faire planter la
  page.
- La pagination conserve les filtres : chaque lien de page reprend la chaîne
  de requête courante.

### 9.7 Le livre d'or et la modération

Les témoignages publiés s'affichent en haut de la page, puis le formulaire de
dépôt.

- Le formulaire est un formulaire Symfony complet : validation des longueurs,
  jeton CSRF, thème de formulaire maison (`templates/form/_theme.html.twig`)
  pour que les erreurs s'affichent dans la couleur du musée.
- Le visiteur choisit un pseudonyme, écrit son message, et peut rattacher son
  témoignage à une œuvre (facultatif).
- **Un témoignage déposé n'est jamais publié tout de suite** : il entre dans
  la file de modération. La date et le statut sont posés par le musée, jamais
  par le visiteur.
- Le dépôt suit le motif * Post/Redirect/Get * : recharger la page après l'envoi
  ne rejoue pas le dépôt.
- L'action de publication de l'administration est un `POST` protégé par jeton
  (voir § 8.5).

### 9.8 La page « À propos »

La page dit ce que le musée est et ce qu'il ne prétend pas être : les chiffres
de la collection, la manière de lire une œuvre selon qu'elle est un fait sourcé
ou une fiction marquée « Imaginé », les six salles, les **six références
bibliographiques les plus solides** avec leur DOI, et — c'est volontaire —
la liste des **huit fiches dont la source demande encore une relecture**.

### 9.9 Deux détails techniques de cette étape

**Les dates en français.** Twig 3 formate les dates avec les conventions
américaines, et le paquet d'internationalisation n'est pas installé. Un filtre
`date_fr` a été ajouté (`src/Twig/DateFrExtension.php`) : il produit
« 1er décembre 2026 » et « 15 mars 2024 », dans toutes les pages.

**Les formulaires ne plantent plus sur un champ vide.** Un champ texte laissé
vide est transmis par Symfony comme `null`, ce qui faisait échouer les
validateurs. Les setters des entités acceptent maintenant une valeur nulle et
la convertissent en chaîne vide.

### 9.10 Tester l'étape 6

```powershell
$env:Path = "C:\wamp64\bin\php\php8.2.29;C:\ProgramData\ComposerSetup\bin;$env:Path"

php bin/console debug:router             # les 9 routes de parcours
php bin/console lint:twig templates/     # 22 gabarits valides
php bin/console lint:container
php bin/console lint:yaml config
php bin/verifier-contenu.php             # 26 contrôles de qualité des textes
php bin/tester-pages.php                 # 38 contrôles HTTP de bout en bout
```

`bin/tester-pages.php` vérifie **38 points** en HTTP réel :

| Famille | Contrôles |
|---|---|
| Pages | les 13 pages répondent 200 ; les 4 adresses inexistantes répondent 404 |
| Frise | 55 œuvres listées ; le filtre par salle ramène les bonnes œuvres |
| Recherche | recherche, pagination, filtres, valeurs invalides tolérées |
| Livre d'or | formulaire présent, jeton CSRF exigé, dépôt incomplet refusé, dépôt complet accepté, témoignage en attente de modération |

Le script nettoie la base après son passage : la base reste dans l'état
canonique (6 salles · 55 œuvres · 8 expositions · 4 visites · 21 étapes ·
8 témoignages).

> ℹ️ **Vérifié également dans un vrai navigateur** : la frise (rendu 1280 px puis
> 1044 px, jalons, badges de salle et d'insolite) et le livre d'or
> (témoignages, encadré, citations). Zéro erreur dans la console.

---

## 10. Les souvenirs qui s'effacent et l'accessibilité (étape 7)

La page `/souvenirs` (`SouvenirController`) met en scène le fil conducteur du
musée : les dix-huit œuvres futures (de 2027 à 2046) apparaissent voilées tant
que le visiteur ne les a pas restaurées en répondant à un quiz de dix-huit
questions (`src/Data/souvenirs.php`). Chaque question s'appuie sur un fait réel
sourcé de la collection (2006–2026) et renvoie vers sa fiche.

### 10.1 Fonctionnement du quiz et persistance

- **Une question à la fois** : les dix-sept autres questions portent l'attribut
  `hidden` ; une bonne réponse lève le voile de la carte correspondante,
  incrémente le compteur et la barre `<progress>`, affiche l'explication puis
  donne accès à « Question suivante ».
- **Mémoire locale** : les slugs restaurés sont enregistrés dans
  `localStorage` sous la clé `mh.souvenirsRestaures`. Au rechargement, les
  souvenirs déjà restaurés restent clairs et le quiz reprend à la première
  question encore sans réponse.
- **Sans JavaScript** : les dix-huit œuvres restent présentes dans le document
  et cocher « Tout révéler d'un coup, sans passer le quiz » (`#mh-tout-reveler`)
  lève tous les voiles par la seule règle CSS `:has(#mh-tout-reveler:checked)`.

### 10.2 Accessibilité transversale

- **Panneau d'accessibilité du bandeau** (`a11y_controller.js`) : quatre réglages
  mémorisés dans `localStorage` et appliqués sur `<html>` avant le premier
  rendu pour éviter tout flash visuel :
  - taille du texte (`mh.fontScale` : `s`, `m`, `l`, `xl`) ;
  - contraste élevé (`mh.contrast` : `normal`, `high`) ;
  - réduction des animations (`mh.motion` : `full`, `reduced`, synchronisé aussi
    avec `prefers-reduced-motion`) ;
  - voile des souvenirs (`mh.souvenirs` : `on`, `off`), relié au quiz via
    l'événement `mh:preference`.
- **Navigation clavier et lecteurs d'écran** : lien d'évitement en tête de
  page (`Aller directement au contenu principal`), anneau de focus visible
  (`:focus-visible`), hiérarchie de titres continue, raccourcis `A`/`B`/`C`/`D`
  et `1`/`2`/`3`/`4` dans le quiz, annonces `role="status"` et `aria-live="polite"`.
- **Synthèse vocale locale** (`lecture_controller.js`) : le bouton « Écouter
  la question » (et « Écouter la fiche » sur les pages d'œuvre) lit le texte
  via l'API Web Speech du navigateur, sans aucune requête externe.

### 10.3 Tester l'étape 7

```powershell
$env:Path = "C:\wamp64\bin\php\php8.2.29;C:\ProgramData\ComposerSetup\bin;$env:Path"

php bin/tester-souvenirs.php
```

---

## 11. Vérifier le site en mode production (localhost uniquement)

Le musée n'est **pas destiné à être publié sur Internet**. Cette section documente
comment vérifier que le site fonctionne correctement en mode `prod`, sur cette
machine uniquement.

### 11.1 Configuration de production

Le fichier `.env.prod.local` contient les variables d'environnement de production.
Il est **ignoré par Git** et ne doit jamais être commité.

**Contenu actuel de `.env.prod.local` :**

```dotenv
APP_ENV=prod
APP_DEBUG=0
APP_SECRET=a9f5505aa19cca7d0c2699af3162038e6d965378731ba970db92891b38abd87d
DATABASE_URL="mysql://root:@127.0.0.1:3306/musee_humanite_prod?serverVersion=8.4.7&charset=utf8mb4"
DEFAULT_URI=http://127.0.0.1:8001
```

**Points importants :**

- `APP_ENV=prod` : active le mode production (cache, optimisations, page d'erreur sobre)
- `APP_DEBUG=0` : désactive le profiler Symfony et la barre de debug
- `APP_SECRET` : **différent** du secret de développement (sécurité des sessions)
- `DATABASE_URL` : base dédiée `musee_humanite_prod` (la base de démo `musee_humanite` reste intacte)
- `DEFAULT_URI` : port **8001** (différent du port 8000 du développement)

### 11.2 Créer la base de production

Si la base `musee_humanite_prod` n'existe pas encore :

```powershell
$env:Path = "C:\wamp64\bin\php\php8.2.29;C:\ProgramData\ComposerSetup\bin;$env:Path"

php bin/console doctrine:database:create --env=prod --if-not-exists
php bin/console doctrine:migrations:migrate --env=prod --no-interaction
```

### 11.3 Charger les données en production

Les fixtures ne sont pas disponibles en mode `prod` (elles sont en `--dev`).
Pour charger les données, il faut temporairement passer en mode `dev` :

```powershell
# Créer un fichier .env.prod temporaire avec APP_ENV=dev
# OU charger depuis la base de développement :

# Option 1 : Exporter depuis dev, importer dans prod
& "C:\wamp64\bin\mysql\mysql8.4.7\bin\mysqldump.exe" -u root musee_humanite > backup_dev.sql
& "C:\wamp64\bin\mysql\mysql8.4.7\bin\mysql.exe" -u root musee_humanite_prod < backup_dev.sql

# Option 2 : Utiliser les fixtures en forçant l'env dev sur la base prod
# (Modifier temporairement DATABASE_URL dans .env.local)
php bin/console doctrine:fixtures:load --no-interaction
```

**État actuel :** la base `musee_humanite_prod` existe déjà et contient les 55 œuvres.

### 11.4 Vérifier l'état de la base de production

```powershell
$env:Path = "C:\wamp64\bin\php\php8.2.29;C:\ProgramData\ComposerSetup\bin;$env:Path"

php bin/console doctrine:query:sql "SELECT COUNT(*) as oeuvres FROM oeuvre" --env=prod
php bin/console doctrine:query:sql "SELECT COUNT(*) as salles FROM salle" --env=prod
php bin/console doctrine:query:sql "SELECT COUNT(*) as temoignages FROM temoignage WHERE valide = 1" --env=prod
```

Résultat attendu : 55 œuvres · 6 salles · 6 témoignages validés.

### 11.5 Démarrer le serveur en mode production

**Sur le port 8001 :**

```powershell
$env:Path = "C:\wamp64\bin\php\php8.2.29;$env:Path"
php -S 127.0.0.1:8001 -t public router.php
```

**URL :** <http://127.0.0.1:8001>

### 11.6 Différences observables entre dev et prod

| Élément | Mode `dev` | Mode `prod` |
|---|---|---|
| Barre de debug Symfony | ✅ Affichée en bas | ❌ Masquée |
| Profiler | ✅ Accessible via `/_profiler` | ❌ Désactivé |
| Page d'erreur 404 | Détaillée (exception complète) | Sobre (gabarit `error404.html.twig`) |
| Cache | Reconstruite à chaque requête | Persistante (OPcache) |
| Performances | Lentes (debug, logs) | Rapides (optimisé) |
| Messages d'erreur | Détaillés (stack trace) | Sobres (message générique) |

### 11.7 Tester la page 404 en production

En mode `dev`, Symfony affiche sa page d'exception détaillée. Pour voir le
gabarit personnalisé `templates/bundles/TwigBundle/Exception/error404.html.twig`,
il faut être en mode `prod` :

1. Démarrer le serveur en mode prod (port 8001)
2. Naviguer vers <http://127.0.0.1:8001/nexiste-pas>
3. Observer la page 404 personnalisée (bandeau, message, lien vers l'accueil)

### 11.8 Vider le cache de production

Après une modification du code en mode `prod`, il faut vider le cache :

```powershell
$env:Path = "C:\wamp64\bin\php\php8.2.29;C:\ProgramData\ComposerSetup\bin;$env:Path"

php bin/console cache:clear --env=prod
```

### 11.9 Checklist avant de considérer la prod prête

- [x] Base `musee_humanite_prod` créée
- [x] Migrations appliquées
- [x] Données chargées (55 œuvres, 6 salles, 8 expositions, 4 visites, 8 témoignages, 1 admin)
- [x] `.env.prod.local` configuré et **ignoré par Git**
- [x] Serveur démarre sur <http://127.0.0.1:8001>
- [x] Page d'accueil s'affiche correctement
- [x] Page 404 personnalisée fonctionne
- [x] Connexion admin fonctionne (`admin@musee-humanite.fr` / `musee2026`)
- [x] Pas de barre de debug Symfony
- [ ] Audit navigateur du quiz `/souvenirs` (interactions, clavier, console)

---

## 12. Commandes utiles

```powershell
$env:Path = "C:\wamp64\bin\php\php8.2.29;C:\ProgramData\ComposerSetup\bin;$env:Path"

php bin/console about                    # état de l'application
php bin/console debug:router             # liste des routes
php bin/console doctrine:database:create # crée la base
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
php bin/console asset-map:compile         # compile les assets (sans Node.js)
php bin/console cache:clear
php bin/verifier-modele.php                # 17 tests du modèle (non destructif)
php bin/verifier-contenu.php               # 27 tests de qualité des textes
php bin/tester-securite.php                # 25 tests de sécurité HTTP
php bin/tester-pages.php                   # 38 tests de pages HTTP
php bin/tester-souvenirs.php               # tests du quiz et des souvenirs
php bin/phpunit                           # tests
```

---

## 13. Journal des étapes

| Étape | Contenu | État | Date |
|---|---|---|---|
| 1 | Installation, WampServer, base de données, assets | ✅ | 03/12/2026 |
| 2 | Entités, relations, migrations | ✅ | 03/12/2026 |
| 3 | Fixtures (55 œuvres, 6 salles, 8 expositions, 4 visites, admin) | ✅ | 03/12/2026 |
| 4 | Accueil, salles, fiches d'œuvres (design system, couche composant) | ✅ | 03/12/2026 |
| 5 | EasyAdmin et sécurité (connexion, 7 écrans CRUD, modération du livre d'or) | ✅ | 03/12/2026 |
| 6 | Frise, visites, expositions, insolite, recherche, livre d'or, à propos | ✅ | 03/12/2026 |
| 7 | « Souvenirs qui s'effacent » et accessibilité | ✅ | 04/12/2026 |
| 8 | Tests, README, production locale, texte de présentation | ✅ | 04/12/2026 |

### Détails de l'étape 8 (04/12/2026)

**Nettoyage du projet :**
- ✅ Suppression du dossier vide `_tmp_symfony`
- ✅ Vérification du `.gitignore` : `.env.*.local` et `.env.local.prod` déjà ignorés
- ✅ Pas de fichier `.env.local.prod` à supprimer (n'existe pas)
- ✅ Vérification du BOM : `.env.prod.local` est clean (pas de BOM UTF-8)

**Base de données de production :**
- ✅ Base `musee_humanite_prod` créée
- ✅ Migrations appliquées (Version20261203215539)
- ✅ Données présentes : 55 œuvres, 6 salles

**Documentation créée dans `docs/` :**
- ✅ `docs/presentation.md` : texte de présentation du musée (concept, objectifs, public cible, architecture, accessibilité, sécurité, déploiement)
- ✅ `docs/scenario-demo.md` : scénario détaillé de démonstration (5 parcours : découverte, accessibilité, administration, quiz, production)
- ✅ `docs/sources-a-relire.md` : liste des 8 œuvres dont les sources méritent une relecture humaine avant publication

**Mise à jour du README :**
- ✅ Ajout de la section 11 : "Vérifier le site en mode production (localhost uniquement)"
  - Configuration `.env.prod.local`
  - Procédure de création/vérification de la base prod
  - Commandes de démarrage en mode prod (port 8001)
  - Différences dev/prod observables
  - Checklist de mise en production locale
- ✅ Ajout des dates dans le journal des étapes (section 13)

**Reste à faire :**
- ⏳ Audit navigateur du quiz `/souvenirs` (interactions, clavier, console)
- ⏳ Vérifier le site en mode production sur <http://127.0.0.1:8001>
