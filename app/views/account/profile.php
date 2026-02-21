<div class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('/') ?>">Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?= url('/compte') ?>">Mon espace</a></li>
                <li class="breadcrumb-item active">Mon profil</li>
            </ol>
        </nav>
    </div>
</div>

<main class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="mb-4" style="font-family:var(--font-title);">Mon Profil</h2>
                <div style="background:var(--blanc-pur);border:1px solid var(--gris-perle);padding:40px;">
                    <form method="POST" action="<?= url('/compte/profil') ?>">
                        <?= csrfField() ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nom complet</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?= e($user['name']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Adresse e-mail</label>
                                <input type="email" class="form-control" value="<?= e($user['email']) ?>" disabled>
                                <small class="text-muted">L'adresse e-mail ne peut pas être modifiée.</small>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Téléphone</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?= e($user['phone'] ?? '') ?>" placeholder="06 12 34 56 78">
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label">Adresse</label>
                                <input type="text" class="form-control" id="address" name="address" value="<?= e($user['address'] ?? '') ?>" placeholder="12 rue de la Paix">
                            </div>
                            <div class="col-md-6">
                                <label for="city" class="form-label">Ville</label>
                                <input type="text" class="form-control" id="city" name="city" value="<?= e($user['city'] ?? '') ?>" placeholder="Paris">
                            </div>
                            <div class="col-md-6">
                                <label for="postal_code" class="form-label">Code postal</label>
                                <input type="text" class="form-control" id="postal_code" name="postal_code" value="<?= e($user['postal_code'] ?? '') ?>" placeholder="75001">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-gold mt-4">Enregistrer les modifications</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
