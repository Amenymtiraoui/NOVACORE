# Test de connexion au Musée de l'Humanité

## Informations de connexion

**URL de connexion** : <http://127.0.0.1:8001/connexion>

### Identifiants administrateur

- **Email** : `admin@musee-humanite.fr`
- **Mot de passe** : `musee2026`
- **Rôles** : `ROLE_ADMIN` (accès à l'administration)

### Identifiants utilisateur simple

- **Email** : `user@musee-humanite.fr`
- **Mot de passe** : `user2026`
- **Rôles** : `ROLE_USER` (pas d'accès à l'administration)

---

## Procédure de test

### 1. Accéder à la page de connexion

1. Ouvrir un navigateur (Chrome, Firefox ou Edge)
2. Naviguer vers : <http://127.0.0.1:8001/connexion>
3. Vérifier que le formulaire de connexion s'affiche

**Éléments attendus :**
- Champ "Email"
- Champ "Mot de passe"
- Case à cocher "Se souvenir de moi" (optionnel)
- Bouton "Se connecter"

---

### 2. Remplir le formulaire

1. Dans le champ "Email", saisir : `admin@musee-humanite.fr`
2. Dans le champ "Mot de passe", saisir : `musee2026`
3. (Optionnel) Cocher "Se souvenir de moi"
4. Cliquer sur "Se connecter"

---

### 3. Vérifier la connexion réussie

**Après connexion avec ROLE_ADMIN, vous devriez :**

1. Être redirigé vers la page d'accueil (<http://127.0.0.1:8001/>)
2. Voir dans le bandeau :
   - Votre email : "admin@musee-humanite.fr"
   - Un bouton **"Administration"**
   - Un bouton **"Déconnexion"**

**Après connexion avec ROLE_USER, vous devriez :**

1. Être redirigé vers la page d'accueil (<http://127.0.0.1:8001/>)
2. Voir dans le bandeau :
   - Un bouton **"Déconnexion"**
   - **PAS de bouton "Administration"** (accès refusé)

---

### 4. Accéder à l'administration

1. Cliquer sur le bouton "Administration" dans le bandeau
2. Vérifier que vous êtes redirigé vers : <http://127.0.0.1:8001/admin>
3. Vérifier que le tableau de bord s'affiche avec :
   - Les statistiques (œuvres, salles, expositions, etc.)
   - Les 8 dernières œuvres entrées
   - Le file des témoignages à modérer

---

### 5. Tester la déconnexion

1. Dans le bandeau, cliquer sur le bouton "Déconnexion"
2. Vérifier que vous êtes redirigé vers la page d'accueil
3. Vérifier que le bandeau n'affiche plus votre email
4. Vérifier que le bouton "Administration" a disparu
5. Essayer d'accéder à <http://127.0.0.1:8001/admin>
6. Vérifier que vous êtes redirigé vers la page de connexion

---

## Tests supplémentaires

### Test 1 : Mauvais mot de passe

1. Aller sur <http://127.0.0.1:8001/connexion>
2. Saisir : `admin@musee-humanite.fr` / `mauvais-mot-de-passe`
3. Cliquer sur "Se connecter"

**Résultat attendu :**
- Rester sur la page de connexion
- Message d'erreur : "Identifiants invalides."

### Test 2 : Email inexistant

1. Aller sur <http://127.0.0.1:8001/connexion>
2. Saisir : `inexistant@example.com` / `musee2026`
3. Cliquer sur "Se connecter"

**Résultat attendu :**
- Rester sur la page de connexion
- Message d'erreur : "Identifiants invalides."

### Test 3 : Limitation de tentatives

1. Essayer de se connecter avec un mauvais mot de passe **5 fois de suite**
2. Observer le message après la 5ème tentative

**Résultat attendu :**
- Message : "Trop de tentatives de connexion. Veuillez réessayer dans 15 minutes."
- Blocage temporaire de 15 minutes

### Test 4 : Accès à /admin avec ROLE_USER

1. Se connecter avec `user@musee-humanite.fr` / `user2026`
2. Essayer d'accéder directement à <http://127.0.0.1:8001/admin>

**Résultat attendu :**
- Message d'erreur : "Accès refusé" ou redirection vers l'accueil
- L'utilisateur simple ne peut PAS accéder à l'administration

### Test 5 : Accès direct à /admin sans connexion

1. Se déconnecter (ou ouvrir un navigateur en mode privé)
2. Essayer d'accéder directement à <http://127.0.0.1:8001/admin>

**Résultat attendu :**
- Redirection vers <http://127.0.0.1:8001/connexion>
- Message : "Vous devez être connecté pour accéder à cette page."

---

## Console du navigateur

Ouvrir la console (`F12` > onglet "Console") et vérifier :

- ✅ Aucune erreur JavaScript
- ✅ Aucune erreur 404 sur les assets
- ✅ Aucune erreur CORS
- ✅ Le formulaire soumet bien en POST vers `/connexion`

---

## Cookies et session

Vérifier les cookies créés (`F12` > onglet "Application" > "Cookies") :

- Cookie de session : `PHPSESSID` (ou similaire)
- Attributs : `HttpOnly`, `SameSite=Lax`
- Si "Se souvenir de moi" coché : cookie `MUSEE_REMEMBER_ME` (durée : 30 jours)

---

## Résultat du test

**Date** : _____________________  
**Navigateur** : _____________________  
**Version** : _____________________

### Checklist

- [ ] Page de connexion accessible
- [ ] Formulaire bien affiché
- [ ] Connexion avec identifiants corrects : **réussie**
- [ ] Redirection vers l'accueil après connexion
- [ ] Bandeau affiche l'email de l'utilisateur
- [ ] Bouton "Administration" visible
- [ ] Accès au tableau de bord `/admin` : **autorisé**
- [ ] Statistiques du tableau de bord affichées
- [ ] Déconnexion : **réussie**
- [ ] Accès à `/admin` après déconnexion : **refusé**
- [ ] Mauvais mot de passe : message d'erreur correct
- [ ] Email inexistant : message d'erreur correct
- [ ] Limitation de tentatives : **fonctionne** (après 5 tentatives)
- [ ] Console : aucune erreur JavaScript
- [ ] Cookies : correctement configurés

**État final** : ✅ / ⚠️ / ❌

---

## Remarques

_Aucune remarque_ ou _noter les observations ci-dessous :_

---

## En cas de problème

### Problème : "Identifiants invalides" avec les bons identifiants

**Solutions possibles :**

1. Vérifier que l'utilisateur existe dans la base :
   ```powershell
   $env:Path = "C:\wamp64\bin\php\php8.2.29;C:\ProgramData\ComposerSetup\bin;$env:Path"
   php bin/console doctrine:query:sql "SELECT email, roles FROM user" --env=prod
   ```

2. Vérifier le hachage du mot de passe :
   ```powershell
   php bin/console security:hash-password musee2026 --env=prod
   ```

3. Vider le cache de production :
   ```powershell
   php bin/console cache:clear --env=prod
   ```

4. Redémarrer le serveur :
   - Arrêter le serveur (`Ctrl+C`)
   - Relancer : `php -S 127.0.0.1:8001 -t public router.php`

### Problème : Redirection infinie

**Solutions possibles :**

1. Vider les cookies du navigateur pour `127.0.0.1`
2. Essayer en mode navigation privée
3. Vérifier la configuration de `security.yaml`

### Problème : "Too many redirects"

**Solution :**
- Vider les cookies du navigateur
- Vérifier que `APP_ENV=prod` dans `.env.prod.local`

---

## Documentation

Pour plus d'informations, consulter :
- `README.md` : section "8. Administration et sécurité (étape 5)"
- `docs/scenario-demo.md` : Parcours 3 (Administration)
- Configuration : `config/packages/security.yaml`
