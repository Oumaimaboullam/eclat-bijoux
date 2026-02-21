<main class="auth-section py-5">
    <div class="container">
        <div class="auth-card">
            <div class="text-center mb-4">
                <i class="bi bi-gem" style="font-size:2.5rem;color:var(--gold);"></i>
            </div>
            <h2>Créer un compte</h2>
            <p class="text-center text-muted mb-4">Rejoignez l'univers Éclat Bijoux</p>

            <form method="POST" action="<?= url('/inscription') ?>">
                <?= csrfField() ?>
                <div class="mb-3">
                    <label for="name" class="form-label">Nom complet</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Jean Dupont" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="votre@email.fr" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="6 caractères minimum" required minlength="6">
                </div>
                <div class="mb-3">
                    <label for="password_confirm" class="form-label">Confirmer le mot de passe</label>
                    <input type="password" class="form-control" id="password_confirm" name="password_confirm" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-gold w-100 mb-3">Créer mon compte</button>
            </form>

            <p class="text-center text-muted mb-0">
                Déjà un compte ? <a href="<?= url('/connexion') ?>" class="fw-bold">Se connecter</a>
            </p>
        </div>
    </div>
</main>
