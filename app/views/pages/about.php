<!-- Breadcrumb -->
<section class="breadcrumb-section py-3">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= url('/') ?>"><?= __('nav_home') ?></a></li>
                <li class="breadcrumb-item active"><?= __('nav_about') ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Hero À propos -->
<section class="about-hero">
    <div class="container text-center">
        <h1 class="about-title"><?= __('about_title') ?></h1>
        <div class="title-line mx-auto"></div>
        <p class="about-subtitle"><?= __('about_subtitle') ?></p>
    </div>
</section>

<!-- Notre mission -->
<section class="about-section py-5">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <div class="about-img-wrap">
                    <img src="<?= asset('images/logo-eclat-bijoux.png') ?>" alt="Éclat Bijoux" class="about-img">
                </div>
            </div>
            <div class="col-lg-6">
                <h2 class="section-title"><?= __('about_who') ?></h2>
                <div class="title-line"></div>
                <p class="about-text"><?= __('about_who_t1') ?></p>
                <p class="about-text"><?= __('about_who_t2') ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Nos valeurs -->
<section class="about-values py-5">
    <div class="container">
        <h2 class="section-title text-center"><?= __('about_values') ?></h2>
        <div class="title-line mx-auto mb-5"></div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="value-card text-center">
                    <div class="value-icon"><i class="bi bi-gem"></i></div>
                    <h3><?= __('about_quality') ?></h3>
                    <p><?= __('about_quality_d') ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="value-card text-center">
                    <div class="value-icon"><i class="bi bi-heart"></i></div>
                    <h3><?= __('about_passion') ?></h3>
                    <p><?= __('about_passion_d') ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="value-card text-center">
                    <div class="value-icon"><i class="bi bi-shield-check"></i></div>
                    <h3><?= __('about_trust') ?></h3>
                    <p><?= __('about_trust_d') ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Chiffres -->
<section class="about-stats py-5">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <span class="stat-number">500+</span>
                    <span class="stat-label"><?= __('about_stat_1') ?></span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <span class="stat-number">2 000+</span>
                    <span class="stat-label"><?= __('about_stat_2') ?></span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <span class="stat-number">100%</span>
                    <span class="stat-label"><?= __('about_stat_3') ?></span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <span class="stat-number">24h</span>
                    <span class="stat-label"><?= __('about_stat_4') ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Engagement -->
<section class="about-section py-5">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6 order-lg-2">
                <div class="about-img-wrap">
                    <img src="<?= asset('uploads/categories/parures.jpg') ?>" alt="<?= __('about_engage') ?>" class="about-img rounded">
                </div>
            </div>
            <div class="col-lg-6 order-lg-1">
                <h2 class="section-title"><?= __('about_engage') ?></h2>
                <div class="title-line"></div>
                <p class="about-text"><?= __('about_engage_t') ?></p>
                <ul class="about-list">
                    <li><i class="bi bi-check-circle-fill"></i> <?= __('about_e1') ?></li>
                    <li><i class="bi bi-check-circle-fill"></i> <?= __('about_e2') ?></li>
                    <li><i class="bi bi-check-circle-fill"></i> <?= __('about_e3') ?></li>
                    <li><i class="bi bi-check-circle-fill"></i> <?= __('about_e4') ?></li>
                    <li><i class="bi bi-check-circle-fill"></i> <?= __('about_e5') ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="about-cta py-5 text-center">
    <div class="container">
        <h2 class="section-title"><?= __('about_cta') ?></h2>
        <div class="title-line mx-auto mb-4"></div>
        <p class="about-text mb-4"><?= __('about_cta_t') ?></p>
        <a href="<?= url('/boutique') ?>" class="btn btn-gold btn-lg px-5"><?= __('about_cta_btn') ?></a>
    </div>
</section>
