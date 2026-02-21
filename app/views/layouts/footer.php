<!-- Footer -->
<footer class="site-footer mt-auto">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4">
                <h5 class="footer-brand">
                    <a href="<?= url('/') ?>" class="brand-logo"><span class="brand-name">Éclat</span> <span class="brand-sub">Bijoux</span></a>
                </h5>
                <p class="text-muted"><?= __('footer_desc') ?></p>
                <div class="social-links">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-pinterest"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-4">
                <h6 class="footer-heading"><?= __('nav_shop') ?></h6>
                <ul class="footer-links">
                    <li><a href="<?= url('/boutique') ?>"><?= __('nav_all') ?></a></li>
                    <li><a href="<?= url('/categorie/bagues') ?>"><?= Lang::current() === 'ar' ? 'خواتم' : 'Bagues' ?></a></li>
                    <li><a href="<?= url('/categorie/colliers') ?>"><?= Lang::current() === 'ar' ? 'قلائد' : 'Colliers' ?></a></li>
                    <li><a href="<?= url('/categorie/bracelets') ?>"><?= Lang::current() === 'ar' ? 'أساور' : 'Bracelets' ?></a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-4">
                <h6 class="footer-heading"><?= __('nav_account') ?></h6>
                <ul class="footer-links">
                    <li><a href="<?= url('/connexion') ?>"><?= __('nav_login') ?></a></li>
                    <li><a href="<?= url('/inscription') ?>"><?= __('register_title') ?></a></li>
                    <li><a href="<?= url('/compte/commandes') ?>"><?= __('nav_orders') ?></a></li>
                    <li><a href="<?= url('/compte/wishlist') ?>"><?= __('nav_my_wishlist') ?></a></li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-4">
                <h6 class="footer-heading"><?= __('nav_contact') ?></h6>
                <ul class="footer-links">
                    <li><i class="bi bi-geo-alt me-2"></i>12 Place Vendôme, 75001 Paris</li>
                    <li><i class="bi bi-telephone me-2"></i>01 23 45 67 89</li>
                    <li><i class="bi bi-envelope me-2"></i>contact@eclat-bijoux.fr</li>
                    <li><i class="bi bi-clock me-2"></i><?= Lang::current() === 'ar' ? 'الإثنين - السبت : 10:00 - 19:00' : 'Lun - Sam : 10h - 19h' ?></li>
                </ul>
            </div>
        </div>
        <hr class="footer-divider">
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <p class="text-muted mb-0">&copy; <?= date('Y') ?> Éclat Bijoux. <?= __('footer_rights') ?></p>
            <div class="d-flex gap-3">
                <img src="https://img.icons8.com/color/48/visa.png" alt="Visa" height="28">
                <img src="https://img.icons8.com/color/48/mastercard-logo.png" alt="Mastercard" height="28">
                <img src="https://img.icons8.com/color/48/paypal.png" alt="PayPal" height="28">
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
