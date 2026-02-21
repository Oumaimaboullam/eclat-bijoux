<?php

class PageController {

    public function about(): void {
        $pageTitle = 'À propos';
        require VIEWS_PATH . '/layouts/header.php';
        require VIEWS_PATH . '/pages/about.php';
        require VIEWS_PATH . '/layouts/footer.php';
    }

    public function contact(): void {
        $pageTitle = 'Contact';
        $errors = [];
        $old = [];
        require VIEWS_PATH . '/layouts/header.php';
        require VIEWS_PATH . '/pages/contact.php';
        require VIEWS_PATH . '/layouts/footer.php';
    }

    public function changeLang(string $locale): void {
        Lang::set($locale);
        $referer = $_SERVER['HTTP_REFERER'] ?? url('/');
        header("Location: $referer");
        exit;
    }

    public function contactSubmit(): void {
        $old = [
            'name'    => trim($_POST['name'] ?? ''),
            'email'   => trim($_POST['email'] ?? ''),
            'subject' => trim($_POST['subject'] ?? ''),
            'message' => trim($_POST['message'] ?? ''),
        ];

        $errors = [];
        if (empty($old['name']))    $errors['name']    = 'Veuillez saisir votre nom.';
        if (empty($old['email']) || !filter_var($old['email'], FILTER_VALIDATE_EMAIL))
                                     $errors['email']   = 'Veuillez saisir un e-mail valide.';
        if (empty($old['subject'])) $errors['subject'] = 'Veuillez choisir un sujet.';
        if (empty($old['message'])) $errors['message'] = 'Veuillez saisir votre message.';

        if (empty($errors)) {
            Session::setFlash('success', 'Merci ! Votre message a bien été envoyé. Nous vous répondrons sous 24h.');
            redirect('/contact');
        }

        $pageTitle = 'Contact';
        require VIEWS_PATH . '/layouts/header.php';
        require VIEWS_PATH . '/pages/contact.php';
        require VIEWS_PATH . '/layouts/footer.php';
    }
}
