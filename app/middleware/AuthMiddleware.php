<?php

class AuthMiddleware {
    public static function requireLogin(): void {
        if (!Session::isLoggedIn()) {
            Session::setFlash('error', 'Veuillez vous connecter pour accéder à cette page.');
            redirect('/connexion');
        }
    }
}
