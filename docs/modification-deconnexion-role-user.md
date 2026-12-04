# Modification : Bouton de déconnexion pour ROLE_USER

**Date** : 04/12/2026  
**Objectif** : Afficher le bouton de déconnexion pour tous les utilisateurs connectés, pas seulement les administrateurs

---

## Contexte

Avant cette modification :
- Le bouton "Déconnexion" s'affichait **uniquement** pour les utilisateurs ayant `ROLE_ADMIN`
- Les utilisateurs avec `ROLE_USER` ne voyaient que le bouton "Connexion", même après s'être connectés

**Problème** : un utilisateur simple connecté ne pouvait pas se déconnecter facilement.

---

## Solution

Modifier le template `templates/base.html.twig` pour afficher le bouton de déconnexion pour tous les utilisateurs ayant au moins `ROLE_USER`.

### Code avant

```twig
{% if is_granted('ROLE_ADMIN') %}
    <a class="mh-btn mh-btn--ghost mh-btn--sm" href="{{ path('admin') }}">Administration</a>
    <form class="mh-nav__logout" method="post" action="{{ path('app_logout') }}">
        <input type="hidden" name="_csrf_token" value="{{ csrf_token('logout') }}">
        <button type="submit" class="mh-btn mh-btn--ghost mh-btn--sm">Déconnexion</button>
    </form>
{% else %}
    <a class="mh-btn mh-btn--ghost mh-btn--sm" href="{{ path('app_login') }}">Connexion</a>
{% endif %}
```

### Code après

```twig
{% if is_granted('ROLE_USER') %}
    {# Affiche le bouton Administration uniquement pour les admins #}
    {% if is_granted('ROLE_ADMIN') %}
        <a class="mh-btn mh-btn--ghost mh-btn--sm" href="{{ path('admin') }}">Administration</a>
    {% endif %}
    
    {# Déconnexion pour TOUS les utilisateurs connectés #}
    <form class="mh-nav__logout" method="post" action="{{ path('app_logout') }}">
        <input type="hidden" name="_csrf_token" value="{{ csrf_token('logout') }}">
        <button type="submit" class="mh-btn mh-btn--ghost mh-btn--sm">Déconnexion</button>
    </form>
{% else %}
    <a class="mh-btn mh-btn--ghost mh-btn--sm" href="{{ path('app_login') }}">Connexion</a>
{% endif %}
```

---

## Hiérarchie des rôles

La hiérarchie des rôles est définie dans `config/packages/security.yaml` :

```yaml
role_hierarchy:
    ROLE_ADMIN: [ROLE_USER]
```

Cela signifie que :
- Tous les utilisateurs authentifiés ont au moins `ROLE_USER`
- Un utilisateur avec `ROLE_ADMIN` hérite automatiquement de `ROLE_USER`
- La vérification `is_granted('ROLE_USER')` renvoie `true` pour tous les utilisateurs connectés

---

## Utilisateurs de test créés

Pour tester cette modification, deux utilisateurs sont maintenant disponibles dans la base de production (`musee_humanite_prod`) :

### 1. Administrateur

- **Email** : `admin@musee-humanite.fr`
- **Mot de passe** : `musee2026`
- **Rôles** : `["ROLE_ADMIN"]` (hérite de `ROLE_USER`)

**Affichage après connexion :**
- ✅ Bouton "Administration"
- ✅ Bouton "Déconnexion"

### 2. Utilisateur simple

- **Email** : `user@musee-humanite.fr`
- **Mot de passe** : `user2026`
- **Rôles** : `["ROLE_USER"]`

**Affichage après connexion :**
- ❌ Pas de bouton "Administration"
- ✅ Bouton "Déconnexion"

---

## Procédure de création de l'utilisateur simple

L'utilisateur `user@musee-humanite.fr` a été créé avec les commandes suivantes :

```powershell
# 1. Générer le hash du mot de passe
$env:Path = "C:\wamp64\bin\php\php8.2.29;C:\ProgramData\ComposerSetup\bin;$env:Path"
php bin/console security:hash-password user2026 --env=prod

# Résultat : $2y$13$HkTTIgIxreTPflDkLKe0IO2Fb0s6TluIw/zaSHbqWQWtCge03H5JS

# 2. Créer le fichier SQL temporaire
# Contenu : INSERT INTO user (email, password, roles) 
#           VALUES ('user@musee-humanite.fr', '$2y$13$...', '["ROLE_USER"]');

# 3. Exécuter le SQL
Get-Content temp-add-user.sql | & "C:\wamp64\bin\mysql\mysql8.4.7\bin\mysql.exe" -u root musee_humanite_prod
```

---

## Tests effectués

### Test 1 : Connexion avec ROLE_ADMIN ✅

1. Se connecter avec `admin@musee-humanite.fr` / `musee2026`
2. Observer : bouton "Administration" + bouton "Déconnexion" visibles
3. Cliquer sur "Administration" : accès au tableau de bord `/admin`
4. Cliquer sur "Déconnexion" : retour à l'accueil, boutons disparaissent

### Test 2 : Connexion avec ROLE_USER ✅

1. Se connecter avec `user@musee-humanite.fr` / `user2026`
2. Observer : bouton "Déconnexion" visible, **pas de bouton "Administration"**
3. Essayer d'accéder à `/admin` : accès refusé (403)
4. Cliquer sur "Déconnexion" : retour à l'accueil, bouton disparaît

---

## Avantages de cette modification

1. **Meilleure expérience utilisateur** : tous les utilisateurs connectés peuvent se déconnecter
2. **Respect des conventions web** : comportement standard attendu par les utilisateurs
3. **Évolutivité** : fonctionne avec n'importe quel rôle futur (`ROLE_MODERATOR`, `ROLE_CONTRIBUTOR`, etc.)
4. **Sécurité maintenue** : seul `ROLE_ADMIN` a accès à l'administration

---

## Fichiers modifiés

1. ✅ `templates/base.html.twig` : logique d'affichage du bouton de déconnexion
2. ✅ `docs/test-connexion.md` : ajout de l'utilisateur simple et tests associés
3. ✅ `README.md` : section 5.4 ajoutée (compte utilisateur simple)
4. ✅ Base de données `musee_humanite_prod` : utilisateur `user@musee-humanite.fr` ajouté

---

## Vérification en base de données

```sql
SELECT email, roles FROM user;
```

**Résultat :**

| email                     | roles            |
|---------------------------|------------------|
| admin@musee-humanite.fr   | ["ROLE_ADMIN"]   |
| user@musee-humanite.fr    | ["ROLE_USER"]    |

---

## État final

✅ Le bouton de déconnexion s'affiche maintenant pour **tous les utilisateurs connectés**, quel que soit leur rôle.

✅ Le bouton "Administration" reste réservé à `ROLE_ADMIN`.

✅ Les deux utilisateurs de test sont disponibles pour vérification.

**Serveur de production** : <http://127.0.0.1:8001> (actif)
