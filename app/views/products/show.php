<!-- Breadcrumb -->
<div class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('/') ?>">Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?= url('/boutique') ?>">Boutique</a></li>
                <?php if ($product['category_name']): ?>
                    <li class="breadcrumb-item"><a href="<?= url('/categorie/' . e($product['category_slug'])) ?>"><?= e($product['category_name']) ?></a></li>
                <?php endif; ?>
                <li class="breadcrumb-item active"><?= e($product['name']) ?></li>
            </ol>
        </nav>
    </div>
</div>

<main class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Product Gallery -->
            <div class="col-lg-6">
                <div class="product-gallery">
                    <?php $mainImage = !empty($product['images']) ? $product['images'][0]['image_path'] : null; ?>
                    <?php $mainSrc = safeImage($mainImage); ?>
                    <div class="main-image-wrap">
                    <?php if ($mainSrc): ?>
                        <img src="<?= $mainSrc ?>" alt="<?= e($product['name']) ?>" class="main-image">
                    <?php else: ?>
                        <div class="main-image d-flex align-items-center justify-content-center" style="background:var(--gris-perle);">
                            <i class="bi bi-gem" style="font-size:5rem;color:var(--gris-moyen);"></i>
                        </div>
                    <?php endif; ?>
                    </div>
                    <?php if (count($product['images']) > 1): ?>
                        <div class="thumbnails">
                            <?php foreach ($product['images'] as $i => $img): ?>
                                <?php $thumbSrc = safeImage($img['image_path']); ?>
                                <?php if ($thumbSrc): ?>
                                    <img src="<?= $thumbSrc ?>" alt="" class="<?= $i === 0 ? 'active' : '' ?>"
                                         data-full="<?= $thumbSrc ?>">
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Product Details -->
            <div class="col-lg-6 product-detail">
                <?php if ($product['category_name']): ?>
                    <a href="<?= url('/categorie/' . e($product['category_slug'])) ?>" class="text-muted text-uppercase small" style="letter-spacing:2px;">
                        <?= e($product['category_name']) ?>
                    </a>
                <?php endif; ?>

                <h1 class="product-name mt-2"><?= e($product['name']) ?></h1>

                <?php if ($ratingInfo): ?>
                <a href="#reviews" class="product-rating-link">
                    <?= renderStars($ratingInfo['average']) ?>
                    <span><?= $ratingInfo['average'] ?>/5 — <?= $ratingInfo['total'] ?> avis</span>
                </a>
                <?php endif; ?>

                <div class="product-price">
                    <?php if ($product['old_price']): ?>
                        <span style="text-decoration:line-through;color:var(--gris-moyen);font-size:1.2rem;margin-right:10px;">
                            <?= formatPrice($product['old_price']) ?>
                        </span>
                    <?php endif; ?>
                    <?= formatPrice($product['price']) ?>
                </div>

                <hr>

                <div class="mb-4">
                    <p><?= nl2br(e($product['description'])) ?></p>
                </div>

                <?php if ($product['material']): ?>
                <div class="product-meta">
                    <strong><i class="bi bi-palette me-2"></i>Matériau :</strong> <?= e($product['material']) ?>
                </div>
                <?php endif; ?>

                <?php if ($product['stone']): ?>
                <div class="product-meta">
                    <strong><i class="bi bi-diamond me-2"></i>Pierre :</strong> <?= e($product['stone']) ?>
                </div>
                <?php endif; ?>

                <div class="product-meta">
                    <strong><i class="bi bi-box me-2"></i>Disponibilité :</strong>
                    <?php if ($product['stock'] > 0): ?>
                        <span class="text-success">En stock (<?= $product['stock'] ?> disponible<?= $product['stock'] > 1 ? 's' : '' ?>)</span>
                    <?php else: ?>
                        <span class="text-danger">Rupture de stock</span>
                    <?php endif; ?>
                </div>

                <?php if ($product['size_guide']): ?>
                <div class="product-meta">
                    <strong><i class="bi bi-rulers me-2"></i>Guide des tailles :</strong><br>
                    <?= nl2br(e($product['size_guide'])) ?>
                </div>
                <?php endif; ?>

                <hr>

                <?php if ($product['stock'] > 0): ?>
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="quantity-selector">
                        <button type="button" class="qty-minus">-</button>
                        <input type="number" id="quantity-<?= $product['id'] ?>" value="1" min="1" max="<?= $product['stock'] ?>">
                        <button type="button" class="qty-plus">+</button>
                    </div>
                    <button class="btn btn-gold flex-grow-1 btn-add-cart" data-product-id="<?= $product['id'] ?>">
                        <i class="bi bi-bag-plus me-2"></i>Ajouter au panier
                    </button>
                </div>
                <?php endif; ?>

                <div class="d-flex gap-3 flex-wrap">
                    <?php if (Session::isLoggedIn()): ?>
                        <button class="btn btn-gold-outline btn-wishlist" data-product-id="<?= $product['id'] ?>" data-action="ajouter">
                            <i class="bi bi-heart<?= $inWishlist ? '-fill' : '' ?> me-2"></i>
                            <?= $inWishlist ? 'Dans ma wishlist' : 'Ajouter à la wishlist' ?>
                        </button>
                    <?php endif; ?>
                </div>

                <!-- Engraving Personalization -->
                <div class="engrave-section mt-4 pt-3 border-top">
                    <h6 class="engrave-title"><i class="bi bi-pen me-2" style="color:var(--gold);"></i>Personnaliser avec une gravure</h6>
                    <div class="engrave-preview-wrap">
                        <div class="engrave-preview" id="engravePreview">
                            <?php if ($mainSrc): ?>
                                <img src="<?= $mainSrc ?>" alt="Aperçu" class="engrave-img">
                            <?php else: ?>
                                <div class="engrave-img-placeholder"><i class="bi bi-gem"></i></div>
                            <?php endif; ?>
                            <div class="engrave-text-overlay" id="engraveText"></div>
                        </div>
                    </div>
                    <div class="engrave-controls">
                        <input type="text" class="form-control engrave-input" id="engraveInput" placeholder="Votre texte (ex: Je t'aime, A & M...)" maxlength="20">
                        <div class="engrave-options mt-2">
                            <label class="engrave-font-opt active" data-font="'Playfair Display', serif">
                                <span style="font-family:'Playfair Display',serif;">Aa</span>
                            </label>
                            <label class="engrave-font-opt" data-font="'Lato', sans-serif">
                                <span style="font-family:'Lato',sans-serif;font-weight:300;">Aa</span>
                            </label>
                            <label class="engrave-font-opt" data-font="'Courier New', monospace">
                                <span style="font-family:'Courier New',monospace;">Aa</span>
                            </label>
                            <label class="engrave-font-opt" data-font="cursive">
                                <span style="font-family:cursive;">Aa</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Trust Badges -->
                <div class="row g-3 mt-4 pt-3 border-top">
                    <div class="col-4 text-center">
                        <i class="bi bi-truck d-block mb-1" style="font-size:1.3rem;color:var(--gold);"></i>
                        <small class="text-muted">Livraison sécurisée</small>
                    </div>
                    <div class="col-4 text-center">
                        <i class="bi bi-shield-check d-block mb-1" style="font-size:1.3rem;color:var(--gold);"></i>
                        <small class="text-muted">Garantie authenticité</small>
                    </div>
                    <div class="col-4 text-center">
                        <i class="bi bi-arrow-repeat d-block mb-1" style="font-size:1.3rem;color:var(--gold);"></i>
                        <small class="text-muted">Retour 30 jours</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <section class="reviews-section mt-5 pt-5 border-top" id="reviews">
            <h2 class="section-title"><?= __('reviews') ?: 'Avis clients' ?></h2>
            <div class="section-divider"></div>

            <div class="row g-4 mt-3">
                <!-- Rating Summary -->
                <div class="col-lg-4">
                    <div class="review-summary">
                        <div class="review-avg">
                            <span class="review-avg-number"><?= $ratingInfo ? $ratingInfo['average'] : '—' ?></span>
                            <span class="review-avg-max">/5</span>
                        </div>
                        <?php if ($ratingInfo): ?>
                            <?= renderStars($ratingInfo['average']) ?>
                            <p class="review-count"><?= $ratingInfo['total'] ?> avis</p>
                        <?php else: ?>
                            <?= renderStars(0) ?>
                            <p class="review-count">Aucun avis</p>
                        <?php endif; ?>

                        <div class="review-breakdown">
                            <?php $totalReviews = $ratingInfo ? $ratingInfo['total'] : 0; ?>
                            <?php for ($star = 5; $star >= 1; $star--): ?>
                            <div class="breakdown-row">
                                <span class="breakdown-label"><?= $star ?> <i class="bi bi-star-fill"></i></span>
                                <div class="breakdown-bar">
                                    <div class="breakdown-fill" style="width:<?= $totalReviews > 0 ? round(($ratingBreakdown[$star] / $totalReviews) * 100) : 0 ?>%"></div>
                                </div>
                                <span class="breakdown-count"><?= $ratingBreakdown[$star] ?? 0 ?></span>
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>

                <!-- Reviews List + Form -->
                <div class="col-lg-8">
                    <?php if (Session::isLoggedIn() && !$hasReviewed): ?>
                    <div class="review-form-card" id="reviewFormCard">
                        <h5 class="review-form-title"><i class="bi bi-pencil-square me-2"></i>Donner votre avis</h5>
                        <form method="POST" action="<?= url('/avis/ajouter') ?>">
                            <?= csrfField() ?>
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

                            <div class="mb-3">
                                <label class="form-label">Votre note</label>
                                <div class="star-rating-input" id="starRatingInput">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <input type="radio" name="rating" value="<?= $i ?>" id="star<?= $i ?>" required>
                                    <label for="star<?= $i ?>" data-star="<?= $i ?>"><i class="bi bi-star"></i></label>
                                    <?php endfor; ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="reviewTitle" class="form-label">Titre (optionnel)</label>
                                <input type="text" class="form-control" id="reviewTitle" name="title" placeholder="Résumez votre avis en un mot..." maxlength="150">
                            </div>

                            <div class="mb-3">
                                <label for="reviewComment" class="form-label">Votre commentaire</label>
                                <textarea class="form-control" id="reviewComment" name="comment" rows="4" placeholder="Partagez votre expérience avec ce bijou..."></textarea>
                            </div>

                            <button type="submit" class="btn btn-gold"><i class="bi bi-send me-2"></i>Publier mon avis</button>
                        </form>
                    </div>
                    <?php elseif (!Session::isLoggedIn()): ?>
                    <div class="review-login-prompt">
                        <i class="bi bi-person-circle"></i>
                        <p><a href="<?= url('/connexion') ?>">Connectez-vous</a> pour donner votre avis sur ce produit.</p>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($reviews)): ?>
                    <div class="reviews-list">
                        <?php foreach ($reviews as $review): ?>
                        <div class="review-card fade-in">
                            <div class="review-header">
                                <div class="review-author">
                                    <div class="review-avatar"><?= strtoupper(mb_substr($review['user_name'], 0, 1)) ?></div>
                                    <div>
                                        <strong class="review-name"><?= e($review['user_name']) ?></strong>
                                        <span class="review-date"><?= date('d/m/Y', strtotime($review['created_at'])) ?></span>
                                    </div>
                                </div>
                                <div class="review-rating">
                                    <?= renderStars((float)$review['rating']) ?>
                                </div>
                            </div>
                            <?php if ($review['title']): ?>
                                <h6 class="review-title"><?= e($review['title']) ?></h6>
                            <?php endif; ?>
                            <?php if ($review['comment']): ?>
                                <p class="review-text"><?= nl2br(e($review['comment'])) ?></p>
                            <?php endif; ?>
                            <?php if (Session::isLoggedIn() && Session::userId() === $review['user_id']): ?>
                            <form method="POST" action="<?= url('/avis/supprimer') ?>" class="review-delete-form">
                                <?= csrfField() ?>
                                <input type="hidden" name="review_id" value="<?= $review['id'] ?>">
                                <input type="hidden" name="product_slug" value="<?= e($product['slug']) ?>">
                                <button type="submit" class="review-delete-btn" onclick="return confirm('Supprimer votre avis ?')"><i class="bi bi-trash3"></i></button>
                            </form>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php elseif (empty($reviews)): ?>
                    <div class="reviews-empty">
                        <i class="bi bi-chat-square-text"></i>
                        <p>Aucun avis pour le moment. Soyez le premier à donner votre avis !</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Related Products -->
        <?php if (!empty($relatedProducts)): ?>
        <section class="mt-5 pt-5 border-top">
            <h2 class="section-title">Vous aimerez aussi</h2>
            <div class="section-divider"></div>
            <div class="row g-4 mt-3">
                <?php foreach ($relatedProducts as $rp): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="product-card fade-in">
                        <div class="card-img-wrapper">
                            <?php $rpImg = safeImage($rp['primary_image']); ?>
                            <?php if ($rpImg): ?>
                                <img src="<?= $rpImg ?>" alt="<?= e($rp['name']) ?>" loading="lazy">
                            <?php else: ?>
                                <div style="width:100%;height:100%;background:var(--gris-perle);display:flex;align-items:center;justify-content:center;">
                                    <i class="bi bi-gem" style="font-size:3rem;color:var(--gris-moyen);"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-overlay">
                                <a href="<?= url('/boutique/' . e($rp['slug'])) ?>" class="icon-btn"><i class="bi bi-eye"></i></a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="card-category"><?= e($rp['category_name'] ?? '') ?></div>
                            <h5 class="card-title"><a href="<?= url('/boutique/' . e($rp['slug'])) ?>"><?= e($rp['name']) ?></a></h5>
                            <div class="card-price"><?= formatPrice($rp['price']) ?></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    </div>
</main>
