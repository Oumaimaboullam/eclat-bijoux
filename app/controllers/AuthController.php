<?php

require_once APP_PATH . '/models/User.php';
require_once APP_PATH . '/models/Cart.php';

class AuthController {

    public function loginForm(): void {
        if (Session::isLoggedIn()) redirect('/compte');
        $pageTitle = 'Connexion';
        require VIEWS_PATH . '/layouts/header.php';
        require VIEWS_PATH . '/auth/login.php';
        require VIEWS_PATH . '/layouts/footer.php';
    }

    public function login(): void {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $validator = new Validator();
        $validator->required('email', $email, 'E-mail')
                  ->email('email', $email)
                  ->required('password', $password, 'Mot de passe');

        if ($validator->hasErrors()) {
            Session::setFlash('error', $validator->firstError());
            redirect('/connexion');
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !$userModel->verifyPassword($password, $user['password'])) {
            Session::setFlash('error', 'Identifiants incorrects.');
            redirect('/connexion');
        }

        Session::set('user_id', $user['id']);
        Session::set('user_name', $user['name']);
        Session::set('user_email', $user['email']);
        Session::set('user_role', $user['role']);

        $cartModel = new Cart();
        $cartModel->migrateSessionToUser(session_id(), $user['id']);

        Session::setFlash('success', 'Bienvenue, ' . $user['name'] . ' !');

        if ($user['role'] === 'admin') {
            redirect('/admin');
        }
        redirect('/compte');
    }

    public function registerForm(): void {
        if (Session::isLoggedIn()) redirect('/compte');
        $pageTitle = 'Inscription';
        require VIEWS_PATH . '/layouts/header.php';
        require VIEWS_PATH . '/auth/register.php';
        require VIEWS_PATH . '/layouts/footer.php';
    }

    public function register(): void {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';

        $validator = new Validator();
        $validator->required('name', $name, 'Nom')
                  ->required('email', $email, 'E-mail')
                  ->email('email', $email)
                  ->required('password', $password, 'Mot de passe')
                  ->minLength('password', $password, 6, 'Le mot de passe')
                  ->match('password_confirm', $password, $passwordConfirm, 'Les mots de passe');

        if ($validator->hasErrors()) {
            Session::setFlash('error', $validator->firstError());
            redirect('/inscription');
        }

        $userModel = new User();
        if ($userModel->findByEmail($email)) {
            Session::setFlash('error', 'Cette adresse e-mail est déjà utilisée.');
            redirect('/inscription');
        }

        $userId = $userModel->create([
            'name'     => $name,
            'email'    => $email,
            'password' => $password,
        ]);

        $user = $userModel->findById($userId);
        Session::set('user_id', $user['id']);
        Session::set('user_name', $user['name']);
        Session::set('user_email', $user['email']);
        Session::set('user_role', $user['role']);

        $cartModel = new Cart();
        $cartModel->migrateSessionToUser(session_id(), $user['id']);

        Session::setFlash('success', 'Compte créé avec succès. Bienvenue !');
        redirect('/compte');
    }

    public function logout(): void {
        Session::destroy();
        session_start();
        Session::setFlash('success', 'Vous êtes déconnecté.');
        redirect('/');
    }
}
