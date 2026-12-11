# Test : Rôle non modifiable depuis le profil

> Document généré pour le niveau 2 - Étape 7 : Profil et paramètres

---

## Objectif

Vérifier qu'un utilisateur **ne peut pas modifier son propre rôle** via le formulaire de profil (`/profile` ou `/profile/password`), même en manipulant la requête HTTP (outils dev, curl, Postman).

---

## Mesures de protection implémentées

### 1. Contrôleur `ProfileController` — Aucun champ rôle lu

```php
// app/controllers/ProfileController.php

public function updateProfile(): void
{
    // Seuls nom et email sont lus depuis $_POST
    $data = [
        'nom'  => trim((string) ($_POST['nom'] ?? '')),
        'email' => trim((string) ($_POST['email'] ?? '')),
    ];
    // 'role' n'est JAMAIS lu ni passé au service
    ...
}

public function changePassword(): void
{
    // Seuls les mots de passe sont lus
    $ancien = (string) ($_POST['ancien_mot_de_passe'] ?? '');
    $nouveau = (string) ($_POST['mot_de_passe'] ?? '');
    $confirm = (string) ($_POST['confirmation'] ?? '');
    // 'role' n'est JAMAIS lu
    ...
}
```

### 2. Vue `profile.php` — Aucun champ rôle affiché

```php
<!-- app/views/profile.php -->
<form method="post" action="/profile">
    <?= \app\helpers\Csrf::field() ?>
    <input name="nom" ...>
    <input name="email" ...>
    <!-- Pas de <input name="role"> ni <select name="role"> -->
</form>

<form method="post" action="/profile/password">
    <?= \app\helpers\Csrf::field() ?>
    <input name="ancien_mot_de_passe" ...>
    <input name="mot_de_passe" ...>
    <input name="confirmation" ...>
    <!-- Pas de champ role -->
</form>
```

### 3. Service `AuthService` — Mise à jour ciblée

```php
// app/services/AuthService.php
public function updateProfile(int $userId, array $data): array
{
    // $data ne contient que ['nom' => ..., 'email' => ...]
    $sql = "UPDATE users SET nom = :nom, email = :email WHERE id = :id";
    // 'role' n'est JAMAIS dans la requête SQL
    ...
}
```

### 4. Middleware `AuthMiddleware` — Rôle rechargé depuis la session

```php
// app/middlewares/AuthMiddleware.php
public static function requireLogin(): bool
{
    $stmt = Flight::db()->prepare('SELECT nom, role, actif FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(\PDO::FETCH_ASSOC);
    
    if ($user && (int) $user['actif'] === 1) {
        $_SESSION['role'] = $user['role'];  // Toujours lu depuis la BDD
        $_SESSION['nom']  = $user['nom'];
        return true;
    }
    ...
}
```

---

## Scénario de test

### Prérequis
- Compte participant : `nyavosedraniaina@gmail.com` / `Demo1234!`
- Compte organisateur : `maheryharison20@gmail.com` / `Demo1234!`

### Test 1 : Tentative d'injection via formulaire profil (nom/email)

1. Se connecter en tant que `nyavosedraniaina@gmail.com`
2. Ouvrir `/profile`
3. Ouvrir les outils développeur (F12) → onglet Network
4. Modifier le HTML : ajouter `<input type="hidden" name="role" value="administrateur">` dans le formulaire
5. Soumettre le formulaire
6. **Résultat attendu** : 
   - Flash "Profil mis à jour"
   - Rôle inchangé (toujours `participant` dans la session et en BDD)
   - Requête SQL exécutée : `UPDATE users SET nom = ..., email = ... WHERE id = ...` (pas de `role`)

### Test 2 : Tentative via curl (POST direct)

```bash
# Connexion pour récupérer le cookie de session
curl -c cookies.txt -X POST http://localhost:8000/login \
  -d "email=nyavosedraniaina@gmail.com" \
  -d "mot_de_passe=Demo1234!" \
  -d "csrf_token=<TOKEN>"

# Tentative de modification du rôle via injection
curl -b cookies.txt -X POST http://localhost:8000/profile \
  -d "nom=Test" \
  -d "email=nyavosedraniaina@gmail.com" \
  -d "role=administrateur" \
  -d "csrf_token=<TOKEN>"
```

**Résultat attendu** :
- Code 303 (redirection)
- En BDD : `role` reste `participant`
- Session : `$_SESSION['role']` reste `participant`

### Test 3 : Tentative via curl sur changement mot de passe

```bash
curl -b cookies.txt -X POST http://localhost:8000/profile/password \
  -d "ancien_mot_de_passe=Demo1234!" \
  -d "mot_de_passe=NouveauPass123!" \
  -d "confirmation=NouveauPass123!" \
  -d "role=administrateur" \
  -d "csrf_token=<TOKEN>"
```

**Résultat attendu** :
- Mot de passe changé (si ancien correct)
- Rôle inchangé

### Test 4 : Vérification rechargement page

1. Après tests 1-3, rafraîchir `/profile`
2. Vérifier que le menu affiche toujours le bon rôle (pas de "Administration" pour un participant)
3. Tenter d'accéder à `/admin/users` → redirection 303 vers `/login` (ou 403)

---

## Résultat du test (à remplir lors de la démo)

| Test | Date | Testeur | Résultat | Notes |
|------|------|---------|----------|-------|
| Injection HTML formulaire profil | | | ✅ Bloqué / ❌ Échoué | |
| Injection curl `/profile` | | | ✅ Bloqué / ❌ Échoué | |
| Injection curl `/profile/password` | | | ✅ Bloqué / ❌ Échoué | |
| Rechargement + vérif menu | | | ✅ OK / ❌ Échoué | |
| Accès `/admin` refusé | | | ✅ OK / ❌ Échoué | |

---

## Conclusion

Le rôle est **protégé à trois niveaux** :
1. **Vue** : Aucun champ `role` dans les formulaires
2. **Contrôleur** : Lecture stricte des champs attendus (`nom`, `email`, mots de passe)
3. **Session** : Rôle rechargé depuis la BDD à chaque requête protégée (`AuthMiddleware`)

Même si un attaquant injecte `role=administrateur` dans la requête POST, il est **ignoré** par le code serveur et **écrasé** au rechargement par la valeur BDD.