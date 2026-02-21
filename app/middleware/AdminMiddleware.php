<?php

class AdminMiddleware {
    public static function requireAdmin(): void {
        if (!Session::isLoggedIn() || !Session::isAdmin()) {
            Session::setFlash('error', 'Accès réservé aux administrateurs.');
            redirect('/connexion');
        }
    }
}
