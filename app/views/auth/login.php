<main class="auth-section py-5">
    <div class="container">
        <div class="auth-card">
            <div class="text-center mb-4">
                <i class="bi bi-gem" style="font-size:2.5rem;color:var(--gold);"></i>
            </div>
            <h2>Connexion</h2>
            <p class="text-center text-muted mb-4">Accédez à votre espace personnel</p>

            <form method="POST" action="<?= url('/connexion') ?>">
                <?= csrfField() ?>
                <div class="mb-3">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="votre@email.fr" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-gold w-100 mb-3">Se connecter</button>
            </form>

            <p class="text-center text-muted mb-0">
                Pas encore de compte ? <a href="<?= url('/inscription') ?>" class="fw-bold">Créer un compte</a>
            </p>
        </div>
    </div>
</main>
