# MonShop – Guide d'installation

## 📁 Fichiers du projet

```
monshop/
├── index.html       ← Page principale (frontend)
├── style.css        ← Styles
├── app.js           ← Logique panier + WhatsApp
├── api.php          ← API backend (commandes)
├── admin.php        ← Tableau de bord admin
└── database.sql     ← Structure base de données
```

---

## 🚀 Installation (XAMPP / hébergement)

### 1. Base de données
- Ouvrez phpMyAdmin
- Créez une base : `monshop_db`
- Importez `database.sql`

### 2. Configuration
Dans `api.php` et `admin.php`, modifiez :
```php
define('DB_USER', 'root');    // votre user MySQL
define('DB_PASS', '');        // votre mot de passe MySQL
```

Dans `admin.php`, changez le mot de passe admin :
```php
define('ADMIN_PASS', 'VotreMotDePasse');
```

### 3. Hébergement
- Placez tous les fichiers dans `htdocs/monshop/` (XAMPP)
  ou à la racine de votre hébergeur
- Accès site : `http://localhost/monshop/`
- Accès admin : `http://localhost/monshop/admin.php`

---

## 📲 WhatsApp intégré

Le numéro **+237 698 310 991** est déjà configuré.

Le client clique **"Commander via WhatsApp"** → un message pré-rempli s'envoie automatiquement avec :
- La liste des produits commandés
- Les quantités
- Le total
- Le mode de paiement choisi (OM ou MoMo)

---

## 💳 Paiement

| Mode | Numéro |
|------|--------|
| Orange Money | 698310991 |
| MTN MoMo | 698310991 |

---

## 🔐 Espace Admin

URL : `/admin.php`  
Mot de passe par défaut : `admin2025` (**changez-le !**)

Fonctionnalités :
- Voir toutes les commandes
- Chiffre d'affaires encaissé
- Mise à jour des statuts (en attente → payée → livrée)

---

## ✏️ Personnalisation

Pour modifier vos infos dans le profil, ouvrez `index.html` et cherchez `modal-profil`.

Pour ajouter/modifier des produits, éditez le tableau `PRODUITS` dans `app.js`.
