# Éclat Bijoux — Plateforme E-Commerce de Joaillerie

Plateforme de commerce électronique haut de gamme développée en PHP/MySQL avec une interface HTML/CSS/JS.

## Prérequis

- **PHP** 8.0 ou supérieur
- **MySQL** 5.7+ ou MariaDB 10.3+
- **Apache** avec mod_rewrite activé (ou XAMPP/WAMP/MAMP)
- **Navigateur** moderne (Chrome, Firefox, Safari, Edge)

## Installation

### 1. Cloner ou copier le projet

Placez le dossier `eclat-bijoux` dans le répertoire de votre serveur web (ex : `htdocs` pour XAMPP).

### 2. Créer la base de données

Importez le fichier SQL dans MySQL :

```bash
mysql -u root -p < database/schema.sql
```

Ou via phpMyAdmin : importez `database/schema.sql`.

### 3. Configurer la connexion

Éditez `app/config/database.php` si nécessaire :

```php
private const HOST = 'localhost';
private const DB_NAME = 'eclat_bijoux';
private const USERNAME = 'root';
private const PASSWORD = '';
```

### 4. Configurer l'URL de base

Éditez `app/config/constants.php` :

```php
define('SITE_URL', 'http://localhost/eclat-bijoux/public');
```

### 5. Vérifier les permissions

Le dossier `public/uploads/` doit être accessible en écriture pour l'upload d'images.

### 6. Accéder au site

- **Boutique** : `http://localhost/eclat-bijoux/public/`
- **Administration** : `http://localhost/eclat-bijoux/public/admin`

## Compte Administrateur par défaut

| Champ        | Valeur                    |
|------------- |---------------------------|
| E-mail       | `admin@eclat-bijoux.fr`   |
| Mot de passe | `password`                |

## Structure du Projet

```
eclat-bijoux/
├── public/          Point d'entrée (front controller, CSS, JS, uploads)
├── app/
│   ├── config/      Configuration BDD et constantes
│   ├── controllers/ Contrôleurs MVC (client + admin)
│   ├── models/      Modèles de données (PDO)
│   ├── views/       Templates PHP (client + admin)
│   ├── helpers/     Router, Session, Validator, fonctions utilitaires
│   └── middleware/  Auth & Admin middleware
└── database/        Script SQL de création de la BDD
```

## Fonctionnalités

### Volet Client
- Catalogue interactif avec filtres (catégorie, prix, matériaux, pierres)
- Fiches produits avec galerie d'images
- Panier dynamique (AJAX)
- Tunnel de commande complet
- Espace personnel (profil, commandes, wishlist)

### Volet Administration
- Tableau de bord avec KPIs (CA, panier moyen, commandes)
- CRUD produits et catégories avec upload d'images
- Gestion des commandes avec suivi des statuts
- Gestion de la base clients
- Alertes de stock

## Technologies

- **Frontend** : HTML5, CSS3, JavaScript, Bootstrap 5, Bootstrap Icons
- **Backend** : PHP 8+, architecture MVC
- **Base de données** : MySQL via PDO (requêtes préparées)
- **Sécurité** : Bcrypt, CSRF tokens, XSS protection, SQL injection prevention
