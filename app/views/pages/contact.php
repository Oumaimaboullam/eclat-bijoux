<!-- Breadcrumb -->
<section class="breadcrumb-section py-3">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= url('/') ?>"><?= __('nav_home') ?></a></li>
                <li class="breadcrumb-item active"><?= __('nav_contact') ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Hero Contact -->
<section class="contact-hero">
    <div class="container text-center">
        <h1 class="about-title"><?= __('contact_title') ?></h1>
        <div class="title-line mx-auto"></div>
        <p class="about-subtitle"><?= __('contact_subtitle') ?></p>
    </div>
</section>

<section class="contact-section py-5">
    <div class="container">
        <div class="row g-5">

            <!-- Infos de contact -->
            <div class="col-lg-5">
                <h2 class="section-title"><?= __('contact_coords') ?></h2>
                <div class="title-line mb-4"></div>

                <div class="contact-info-card">
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="bi bi-geo-alt-fill"></i></div>
                        <div>
                            <h4><?= __('contact_address') ?></h4>
                            <p>12 Rue de la Joaillerie<br>75001 Paris, France</p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="bi bi-telephone-fill"></i></div>
                        <div>
                            <h4><?= __('contact_phone') ?></h4>
                            <p><a href="tel:+33123456789">01 23 45 67 89</a></p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="bi bi-envelope-fill"></i></div>
                        <div>
                            <h4><?= __('contact_email') ?></h4>
                            <p><a href="mailto:contact@eclat-bijoux.fr">contact@eclat-bijoux.fr</a></p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="bi bi-clock-fill"></i></div>
                        <div>
                            <h4><?= __('contact_hours') ?></h4>
                            <p><?= __('contact_hours_v') ?></p>
                        </div>
                    </div>
                </div>

                <div class="contact-socials mt-4">
                    <h4><?= __('contact_follow') ?></h4>
                    <div class="social-links">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-pinterest"></i></a>
                        <a href="#"><i class="bi bi-twitter-x"></i></a>
                    </div>
                </div>
            </div>

            <!-- Formulaire -->
            <div class="col-lg-7">
                <div class="contact-form-card">
                    <h2 class="section-title"><?= __('contact_form') ?></h2>
                    <div class="title-line mb-4"></div>

                    <form method="POST" action="<?= url('/contact') ?>" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="contactName" class="form-label"><?= __('contact_name') ?> <span class="text-danger">*</span></label>
                                <input type="text" class="form-control <?= !empty($errors['name']) ? 'is-invalid' : '' ?>"
                                       id="contactName" name="name" value="<?= e($old['name'] ?? '') ?>" placeholder="<?= __('contact_your_name') ?>">
                                <?php if (!empty($errors['name'])): ?>
                                    <div class="invalid-feedback"><?= e($errors['name']) ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label for="contactEmail" class="form-label"><?= __('contact_email') ?> <span class="text-danger">*</span></label>
                                <input type="email" class="form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
                                       id="contactEmail" name="email" value="<?= e($old['email'] ?? '') ?>" placeholder="<?= __('contact_your_email') ?>">
                                <?php if (!empty($errors['email'])): ?>
                                    <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-12">
                                <label for="contactSubject" class="form-label"><?= __('contact_subject') ?> <span class="text-danger">*</span></label>
                                <select class="form-select <?= !empty($errors['subject']) ? 'is-invalid' : '' ?>"
                                        id="contactSubject" name="subject">
                                    <option value=""><?= __('contact_choose') ?></option>
                                    <option value="commande" <?= ($old['subject'] ?? '') === 'commande' ? 'selected' : '' ?>><?= __('contact_s_order') ?></option>
                                    <option value="produit" <?= ($old['subject'] ?? '') === 'produit' ? 'selected' : '' ?>><?= __('contact_s_product') ?></option>
                                    <option value="retour" <?= ($old['subject'] ?? '') === 'retour' ? 'selected' : '' ?>><?= __('contact_s_return') ?></option>
                                    <option value="partenariat" <?= ($old['subject'] ?? '') === 'partenariat' ? 'selected' : '' ?>><?= __('contact_s_partner') ?></option>
                                    <option value="autre" <?= ($old['subject'] ?? '') === 'autre' ? 'selected' : '' ?>><?= __('contact_s_other') ?></option>
                                </select>
                                <?php if (!empty($errors['subject'])): ?>
                                    <div class="invalid-feedback"><?= e($errors['subject']) ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-12">
                                <label for="contactMessage" class="form-label"><?= __('contact_message') ?> <span class="text-danger">*</span></label>
                                <textarea class="form-control <?= !empty($errors['message']) ? 'is-invalid' : '' ?>"
                                          id="contactMessage" name="message" rows="6" placeholder="<?= __('contact_your_msg') ?>"><?= e($old['message'] ?? '') ?></textarea>
                                <?php if (!empty($errors['message'])): ?>
                                    <div class="invalid-feedback"><?= e($errors['message']) ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-gold btn-lg w-100">
                                    <i class="bi bi-send me-2"></i><?= __('contact_send') ?>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map -->
<section class="contact-map">
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.999!2d2.3364!3d48.8606!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDjCsDUxJzM4LjIiTiAywrAyMCcxMS4wIkU!5e0!3m2!1sfr!2sfr!4v1&output=embed"
        width="100%" height="350" style="border:0; display:block;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</section>
