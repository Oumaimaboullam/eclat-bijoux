<!-- Welcome Fireworks Overlay -->
<div id="welcomeOverlay" class="welcome-overlay" style="display:none">
    <canvas id="fireworksCanvas"></canvas>
    <div class="welcome-content">
        <div class="welcome-diamond"><i class="bi bi-gem"></i></div>
        <h1 class="welcome-title"><?= Lang::current() === 'ar' ? 'مرحباً بكم في إكلا بيجو' : 'Bienvenue chez Éclat Bijoux' ?></h1>
        <div class="welcome-line"></div>
        <p class="welcome-sub"><?= Lang::current() === 'ar' ? 'اكتشفوا أناقة المجوهرات الفاخرة' : "Découvrez l'élégance raffinée" ?></p>
    </div>
</div>

<!-- Hero Carousel -->
<section class="hero-carousel-wrapper">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6000" data-bs-pause="false">

        <!-- Indicators -->
        <div class="carousel-indicators hero-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
                <div class="hero-slide">
                    <div class="hero-slide-bg" style="background-image:url('https://images.unsplash.com/photo-1617038220319-276d3cfab638?w=1920&q=80');"></div>
                    <div class="hero-slide-overlay"></div>
                    <div class="container position-relative" style="z-index:3;">
                        <div class="row align-items-center min-vh-80">
                            <div class="col-lg-6">
                                <div class="hero-slide-content">
                                    <span class="hero-tag">Nouvelle Collection 2026</span>
                                    <h1 class="hero-slide-title">L'Art de la <span>Joaillerie</span></h1>
                                    <p class="hero-slide-text">Des pièces uniques façonnées avec passion, alliant tradition et modernité pour sublimer chaque instant.</p>
                                    <div class="hero-slide-btns">
                                        <a href="<?= url('/boutique') ?>" class="btn btn-gold btn-lg">Découvrir</a>
                                        <a href="<?= url('/categorie/bagues') ?>" class="btn btn-gold-outline btn-lg">Nos Bagues</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item">
                <div class="hero-slide">
                    <div class="hero-slide-bg" style="background-image:url('https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=1920&q=80');"></div>
                    <div class="hero-slide-overlay overlay-right"></div>
                    <div class="container position-relative" style="z-index:3;">
                        <div class="row align-items-center min-vh-80 justify-content-end">
                            <div class="col-lg-6 text-end">
                                <div class="hero-slide-content content-right">
                                    <span class="hero-tag">Éclat & Élégance</span>
                                    <h1 class="hero-slide-title">Colliers & <span>Pendentifs</span></h1>
                                    <p class="hero-slide-text">Sublimez votre décolleté avec nos créations raffinées en or, argent et pierres précieuses.</p>
                                    <div class="hero-slide-btns justify-content-end">
                                        <a href="<?= url('/categorie/colliers') ?>" class="btn btn-gold btn-lg">Explorer</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item">
                <div class="hero-slide">
                    <div class="hero-slide-bg" style="background-image:url('https://images.unsplash.com/photo-1602751584552-8ba73aad10e1?w=1920&q=80');"></div>
                    <div class="hero-slide-overlay overlay-center"></div>
                    <div class="container position-relative" style="z-index:3;">
                        <div class="row align-items-center min-vh-80 justify-content-center">
                            <div class="col-lg-7 text-center">
                                <div class="hero-slide-content content-center">
                                    <span class="hero-tag">Offre Spéciale</span>
                                    <h1 class="hero-slide-title">Bracelets <span>d'Exception</span></h1>
                                    <p class="hero-slide-text">Jusqu'à -30% sur une sélection de bracelets en or et pierres fines. Offre limitée.</p>
                                    <div class="hero-slide-btns justify-content-center">
                                        <a href="<?= url('/categorie/bracelets') ?>" class="btn btn-gold btn-lg">Profiter de l'offre</a>
                                        <a href="<?= url('/boutique') ?>" class="btn btn-gold-outline btn-lg">Tout voir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Arrows -->
        <button class="carousel-control-prev hero-arrow" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="hero-arrow-icon"><i class="bi bi-chevron-left"></i></span>
        </button>
        <button class="carousel-control-next hero-arrow" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="hero-arrow-icon"><i class="bi bi-chevron-right"></i></span>
        </button>
    </div>

    <!-- Scroll indicator -->
    <div class="scroll-indicator">
        <span></span>
    </div>
</section>

<!-- Features Bar -->
<section class="features-bar">
    <div class="container">
        <div class="row g-3">
            <div class="col-md-3 col-6">
                <div class="feature-item fade-in">
                    <i class="bi bi-truck"></i>
                    <h6>Livraison Offerte</h6>
                    <p>Dès <?= formatPrice(SHIPPING_FREE_THRESHOLD) ?> d'achat</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="feature-item fade-in">
                    <i class="bi bi-shield-check"></i>
                    <h6>Paiement Sécurisé</h6>
                    <p>Transactions 100% protégées</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="feature-item fade-in">
                    <i class="bi bi-gem"></i>
                    <h6>Qualité Certifiée</h6>
                    <p>Bijoux authentiques garantis</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="feature-item fade-in">
                    <i class="bi bi-arrow-repeat"></i>
                    <h6>Retours Gratuits</h6>
                    <p>30 jours pour changer d'avis</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5 mt-3">
    <div class="container">
        <h2 class="section-title fade-in">Nos Collections</h2>
        <div class="section-divider"></div>
        <p class="section-subtitle fade-in">Explorez l'univers Éclat Bijoux à travers nos catégories emblématiques</p>
        <div class="row g-4">
            <?php foreach (array_slice($categories, 0, 4) as $i => $cat): ?>
            <div class="col-lg-3 col-md-6">
                <a href="<?= url('/categorie/' . e($cat['slug'])) ?>" class="text-decoration-none">
                    <div class="category-card fade-in">
                        <?php $catImg = safeImage($cat['image'] ?? null); ?>
                        <?php if ($catImg): ?>
                            <img src="<?= $catImg ?>" alt="<?= e($cat['name']) ?>">
                        <?php else: ?>
                            <div style="width:100%;height:100%;background:linear-gradient(135deg, var(--beige-fonce), var(--beige));display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-gem" style="font-size:4rem;color:var(--gold);opacity:0.3;"></i>
                            </div>
                        <?php endif; ?>
                        <div class="overlay">
                            <h3><?= e($cat['name']) ?></h3>
                            <span>Découvrir <i class="bi bi-arrow-right"></i></span>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Promo Banner -->
<section class="promo-banner fade-in">
    <div class="container">
        <div class="promo-inner">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span class="promo-tag"><i class="bi bi-stars me-2"></i>Offre Exclusive</span>
                    <h2 class="promo-title">Jusqu'à <span>-30%</span> sur les Bagues</h2>
                    <p class="promo-text">Collection printemps-été 2026. Profitez de nos créations les plus raffinées à prix exceptionnel.</p>
                </div>
                <div class="col-lg-5 text-lg-end text-center mt-4 mt-lg-0">
                    <a href="<?= url('/categorie/bagues') ?>" class="btn btn-gold btn-lg">Voir la sélection</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5" style="background: var(--blanc-pur);">
    <div class="container">
        <h2 class="section-title fade-in">Pièces d'Exception</h2>
        <div class="section-divider"></div>
        <p class="section-subtitle fade-in">Nos bijoux les plus prisés, sélectionnés pour leur éclat incomparable</p>
        <div class="row g-4">
            <?php foreach ($featuredProducts as $product): ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="product-card fade-in">
                    <?php if ($product['old_price']): ?>
                        <span class="product-badge">Promo</span>
                    <?php endif; ?>
                    <?php if ($product['stock'] <= 0): ?>
                        <span class="product-badge out-of-stock">Épuisé</span>
                    <?php endif; ?>
                    <div class="card-img-wrapper">
                        <?php $img = safeImage($product['primary_image']); ?>
                        <?php if ($img): ?>
                            <img src="<?= $img ?>" alt="<?= e($product['name']) ?>" loading="lazy">
                        <?php else: ?>
                            <div style="width:100%;height:100%;background:var(--beige);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-gem" style="font-size:3rem;color:var(--gris-moyen);"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-overlay">
                            <?php if ($product['stock'] > 0): ?>
                            <button class="icon-btn btn-add-cart" data-product-id="<?= $product['id'] ?>" title="Ajouter au panier">
                                <i class="bi bi-bag-plus"></i>
                            </button>
                            <?php endif; ?>
                            <a href="<?= url('/boutique/' . e($product['slug'])) ?>" class="icon-btn" title="Voir le détail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if (Session::isLoggedIn()): ?>
                            <button class="icon-btn btn-wishlist" data-product-id="<?= $product['id'] ?>" data-action="ajouter" title="Wishlist">
                                <i class="bi bi-heart"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="card-category"><?= e($product['category_name'] ?? '') ?></div>
                        <h5 class="card-title"><a href="<?= url('/boutique/' . e($product['slug'])) ?>"><?= e($product['name']) ?></a></h5>
                        <div class="card-price">
                            <?php if ($product['old_price']): ?>
                                <span class="old-price"><?= formatPrice($product['old_price']) ?></span>
                            <?php endif; ?>
                            <?= formatPrice($product['price']) ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5 fade-in">
            <a href="<?= url('/boutique') ?>" class="btn btn-dark-luxe">Voir toute la collection</a>
        </div>
    </div>
</section>

<!-- Interactive Quiz -->
<section class="quiz-section">
    <div class="container">
        <h2 class="section-title fade-in" style="color:var(--text);">Quel bijou êtes-vous ?</h2>
        <div class="section-divider"></div>
        <p class="section-subtitle fade-in" style="color:var(--text-light);">Répondez à 4 questions et découvrez le bijou qui correspond à votre personnalité</p>

        <div class="quiz-card fade-in" id="quizCard">
            <div class="quiz-progress"><div class="quiz-progress-bar" id="quizProgressBar" style="width:25%;"></div></div>
            <div class="quiz-body">

                <!-- Step 1 -->
                <div class="quiz-step active" data-step="1">
                    <span class="quiz-step-num">1</span>
                    <h4 class="quiz-question">Quel mot vous définit le mieux ?</h4>
                    <p class="quiz-subtitle">Choisissez celui qui résonne avec vous</p>
                    <div class="quiz-options">
                        <button class="quiz-opt" data-value="elegant"><i class="bi bi-stars"></i>Élégance</button>
                        <button class="quiz-opt" data-value="audace"><i class="bi bi-lightning"></i>Audace</button>
                        <button class="quiz-opt" data-value="romantique"><i class="bi bi-heart"></i>Romantisme</button>
                        <button class="quiz-opt" data-value="nature"><i class="bi bi-flower1"></i>Nature</button>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="quiz-step" data-step="2">
                    <span class="quiz-step-num">2</span>
                    <h4 class="quiz-question">Votre soirée idéale ?</h4>
                    <p class="quiz-subtitle">Ce qui vous fait briller</p>
                    <div class="quiz-options">
                        <button class="quiz-opt" data-value="gala"><i class="bi bi-gem"></i>Gala chic</button>
                        <button class="quiz-opt" data-value="aventure"><i class="bi bi-compass"></i>Aventure</button>
                        <button class="quiz-opt" data-value="diner"><i class="bi bi-cup-hot"></i>Dîner intime</button>
                        <button class="quiz-opt" data-value="plein-air"><i class="bi bi-tree"></i>Plein air</button>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="quiz-step" data-step="3">
                    <span class="quiz-step-num">3</span>
                    <h4 class="quiz-question">Quelle couleur vous attire ?</h4>
                    <p class="quiz-subtitle">Votre instinct parle</p>
                    <div class="quiz-options">
                        <button class="quiz-opt" data-value="or"><i class="bi bi-brightness-high" style="color:#d4ba6a;"></i>Or doré</button>
                        <button class="quiz-opt" data-value="argent"><i class="bi bi-moon" style="color:#b8b8b8;"></i>Argent</button>
                        <button class="quiz-opt" data-value="rose"><i class="bi bi-flower2" style="color:#e8a0bf;"></i>Or rose</button>
                        <button class="quiz-opt" data-value="multi"><i class="bi bi-palette" style="color:#9c6fd4;"></i>Multicolore</button>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="quiz-step" data-step="4">
                    <span class="quiz-step-num">4</span>
                    <h4 class="quiz-question">Quand portez-vous vos bijoux ?</h4>
                    <p class="quiz-subtitle">Dernière question !</p>
                    <div class="quiz-options">
                        <button class="quiz-opt" data-value="quotidien"><i class="bi bi-calendar-check"></i>Au quotidien</button>
                        <button class="quiz-opt" data-value="occasion"><i class="bi bi-calendar-event"></i>Occasions</button>
                        <button class="quiz-opt" data-value="toujours"><i class="bi bi-infinity"></i>Toujours</button>
                        <button class="quiz-opt" data-value="special"><i class="bi bi-gift"></i>Moments spéciaux</button>
                    </div>
                </div>

                <!-- Result -->
                <div class="quiz-step" data-step="result">
                    <div class="quiz-result" id="quizResult"></div>
                    <div class="quiz-nav">
                        <button class="btn btn-gold-outline" id="quizRestart"><i class="bi bi-arrow-repeat me-2"></i>Recommencer</button>
                        <a href="<?= url('/boutique') ?>" class="btn btn-gold">Découvrir la boutique</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter / CTA -->
<section class="newsletter-section">
    <div class="container text-center position-relative" style="z-index:2;">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <i class="bi bi-envelope-paper" style="font-size:2.5rem;color:var(--gold-light);margin-bottom:1rem;display:block;"></i>
                <h2 class="section-title fade-in">Restez Informé</h2>
                <div class="section-divider"></div>
                <p class="mb-4 fade-in" style="color:var(--beige);font-size:1rem;">Inscrivez-vous pour recevoir en avant-première nos nouvelles collections et offres exclusives.</p>
                <form class="d-flex gap-2 fade-in" style="max-width:440px;margin:0 auto;" onsubmit="event.preventDefault(); showToast('Merci pour votre inscription !');">
                    <input type="email" class="form-control" placeholder="Votre adresse e-mail" required>
                    <button type="submit" class="btn btn-gold text-nowrap">S'inscrire</button>
                </form>
            </div>
        </div>
    </div>
</section>
