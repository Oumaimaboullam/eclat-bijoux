<?php

require_once __DIR__ . '/../app/config/constants.php';
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/helpers/Session.php';
require_once __DIR__ . '/../app/helpers/Router.php';
require_once __DIR__ . '/../app/helpers/Validator.php';
require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../app/helpers/Lang.php';
require_once __DIR__ . '/../app/middleware/AuthMiddleware.php';
require_once __DIR__ . '/../app/middleware/AdminMiddleware.php';

Session::start();
Lang::init();

$router = new Router();

// --- Pages publiques ---
$router->get('/', 'HomeController', 'index');

$router->get('/a-propos', 'PageController', 'about');
$router->get('/lang/{locale}', 'PageController', 'changeLang');
$router->get('/contact', 'PageController', 'contact');
$router->post('/contact', 'PageController', 'contactSubmit');

// Catalogue & Produits
$router->get('/boutique', 'ProductController', 'index');
$router->get('/boutique/{slug}', 'ProductController', 'show');
$router->get('/categorie/{slug}', 'ProductController', 'byCategory');

// Authentification
$router->get('/connexion', 'AuthController', 'loginForm');
$router->post('/connexion', 'AuthController', 'login');
$router->get('/inscription', 'AuthController', 'registerForm');
$router->post('/inscription', 'AuthController', 'register');
$router->get('/deconnexion', 'AuthController', 'logout');

// Panier
$router->get('/panier', 'CartController', 'index');
$router->post('/panier/ajouter', 'CartController', 'add');
$router->post('/panier/modifier', 'CartController', 'update');
$router->post('/panier/supprimer', 'CartController', 'remove');

// Commandes
$router->get('/commande', 'OrderController', 'checkout');
$router->post('/commande', 'OrderController', 'placeOrder');
$router->get('/commande/confirmation/{id}', 'OrderController', 'confirmation');

// Espace client
$router->get('/compte', 'AccountController', 'dashboard');
$router->get('/compte/commandes', 'AccountController', 'orders');
$router->get('/compte/commandes/{id}', 'AccountController', 'orderDetail');
$router->get('/compte/profil', 'AccountController', 'profile');
$router->post('/compte/profil', 'AccountController', 'updateProfile');

// Avis
$router->post('/avis/ajouter', 'ReviewController', 'store');
$router->post('/avis/supprimer', 'ReviewController', 'delete');

// Wishlist
$router->get('/compte/wishlist', 'WishlistController', 'index');
$router->post('/wishlist/ajouter', 'WishlistController', 'add');
$router->post('/wishlist/supprimer', 'WishlistController', 'remove');

// --- Administration ---
$router->get('/admin', 'admin/DashboardController', 'index');

$router->get('/admin/produits', 'admin/ProductAdminController', 'index');
$router->get('/admin/produits/creer', 'admin/ProductAdminController', 'create');
$router->post('/admin/produits/creer', 'admin/ProductAdminController', 'store');
$router->get('/admin/produits/modifier/{id}', 'admin/ProductAdminController', 'edit');
$router->post('/admin/produits/modifier/{id}', 'admin/ProductAdminController', 'update');
$router->post('/admin/produits/supprimer/{id}', 'admin/ProductAdminController', 'delete');

$router->get('/admin/categories', 'admin/CategoryAdminController', 'index');
$router->get('/admin/categories/creer', 'admin/CategoryAdminController', 'create');
$router->post('/admin/categories/creer', 'admin/CategoryAdminController', 'store');
$router->get('/admin/categories/modifier/{id}', 'admin/CategoryAdminController', 'edit');
$router->post('/admin/categories/modifier/{id}', 'admin/CategoryAdminController', 'update');
$router->post('/admin/categories/supprimer/{id}', 'admin/CategoryAdminController', 'delete');

$router->get('/admin/commandes', 'admin/OrderAdminController', 'index');
$router->get('/admin/commandes/{id}', 'admin/OrderAdminController', 'show');
$router->post('/admin/commandes/{id}/statut', 'admin/OrderAdminController', 'updateStatus');

$router->get('/admin/clients', 'admin/CustomerAdminController', 'index');
$router->get('/admin/clients/{id}', 'admin/CustomerAdminController', 'show');

// Dispatch
$uri = $_SERVER['REQUEST_URI'];
$basePath = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);
$uri = substr($uri, strlen($basePath));
$uri = rtrim($uri, '/') ?: '/';

$router->dispatch($uri, $_SERVER['REQUEST_METHOD']);
