/* ============================================
   Éclat Bijoux — Scripts Principaux
   ============================================ */

document.addEventListener('DOMContentLoaded', function () {

    var baseUrl = window.BASE_URL || '';

    // ================================================================
    //  THEME TOGGLE (Day / Night)
    // ================================================================

    var themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            var current = document.documentElement.getAttribute('data-theme');
            var next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('eb-theme', next);
        });
    }

    // ---- Scroll fade-in animation ----
    var fadeElements = document.querySelectorAll('.fade-in');
    if (fadeElements.length) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        fadeElements.forEach(function (el) { observer.observe(el); });
    }

    // ---- Hero carousel: restart animations ----
    var heroCarousel = document.getElementById('heroCarousel');
    if (heroCarousel) {
        heroCarousel.addEventListener('slid.bs.carousel', function () {
            var active = heroCarousel.querySelector('.carousel-item.active');
            if (!active) return;
            active.querySelectorAll('.hero-slide-content, .hero-tag, .hero-slide-title, .hero-slide-text, .hero-slide-btns').forEach(function (el) {
                el.style.animation = 'none';
                void el.offsetHeight;
                el.style.animation = '';
            });
        });
    }

    // ---- Quantity selector ----
    document.querySelectorAll('.quantity-selector').forEach(function (selector) {
        var input = selector.querySelector('input');
        var btnMinus = selector.querySelector('.qty-minus');
        var btnPlus = selector.querySelector('.qty-plus');
        var max = parseInt(input.getAttribute('max')) || 99;
        if (btnMinus) {
            btnMinus.addEventListener('click', function () {
                var val = parseInt(input.value) || 1;
                if (val > 1) { input.value = val - 1; input.dispatchEvent(new Event('change')); }
            });
        }
        if (btnPlus) {
            btnPlus.addEventListener('click', function () {
                var val = parseInt(input.value) || 1;
                if (val < max) { input.value = val + 1; input.dispatchEvent(new Event('change')); }
            });
        }
    });

    // ================================================================
    //  FLY-TO-CART ANIMATION
    // ================================================================

    function flyToCart(btnEl) {
        var card = btnEl.closest('.product-card');
        var detailImg = document.querySelector('.product-gallery .main-image');
        var imgEl = card ? card.querySelector('.card-img-wrapper img') : detailImg;
        if (!imgEl) return;

        var cartIcon = document.querySelector('.nav-icon[title="Panier"]');
        if (!cartIcon) return;

        var imgRect = imgEl.getBoundingClientRect();
        var cartRect = cartIcon.getBoundingClientRect();

        var flyImg = document.createElement('img');
        flyImg.src = imgEl.src;
        flyImg.className = 'fly-to-cart';
        flyImg.style.width = '70px';
        flyImg.style.height = '70px';
        flyImg.style.left = (imgRect.left + imgRect.width / 2 - 35) + 'px';
        flyImg.style.top = (imgRect.top + imgRect.height / 2 - 35) + 'px';
        document.body.appendChild(flyImg);

        requestAnimationFrame(function () {
            flyImg.classList.add('flying');
            flyImg.style.left = (cartRect.left + cartRect.width / 2 - 5) + 'px';
            flyImg.style.top = (cartRect.top + cartRect.height / 2 - 5) + 'px';
        });

        setTimeout(function () {
            flyImg.remove();
            cartIcon.classList.add('cart-bounce');
            setTimeout(function () { cartIcon.classList.remove('cart-bounce'); }, 700);
        }, 900);
    }

    // ---- AJAX Add to Cart ----
    document.querySelectorAll('.btn-add-cart').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            var self = this;
            var productId = this.dataset.productId;
            var qtyInput = document.querySelector('#quantity-' + productId);
            var quantity = qtyInput ? qtyInput.value : 1;

            flyToCart(self);

            var formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', quantity);

            fetch(baseUrl + '/panier/ajouter', {
                method: 'POST',
                body: formData
            })
            .then(function (response) { return response.json(); })
            .then(function (data) {
                if (data.success) {
                    var badge = document.querySelector('.cart-badge');
                    if (badge) {
                        badge.textContent = data.cartCount;
                    } else {
                        var bagIcon = document.querySelector('.nav-icon[title="Panier"]');
                        if (bagIcon) {
                            var newBadge = document.createElement('span');
                            newBadge.className = 'cart-badge';
                            newBadge.textContent = data.cartCount;
                            bagIcon.appendChild(newBadge);
                        }
                    }
                    showToast('Produit ajouté au panier !');
                } else {
                    showToast(data.message || 'Erreur', 'error');
                }
            })
            .catch(function () {
                showToast('Erreur de connexion', 'error');
            });
        });
    });

    // ---- AJAX Wishlist toggle ----
    document.querySelectorAll('.btn-wishlist').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            var productId = this.dataset.productId;
            var action = this.dataset.action || 'ajouter';
            var formData = new FormData();
            formData.append('product_id', productId);
            fetch(baseUrl + '/wishlist/' + action, { method: 'POST', body: formData })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data.success) {
                    showToast(data.message);
                    if (action === 'supprimer') {
                        var card = btn.closest('.product-card, .wishlist-item');
                        if (card) card.remove();
                    }
                } else {
                    showToast(data.message || 'Erreur', 'error');
                }
            });
        });
    });

    // ---- Cart quantity update ----
    document.querySelectorAll('.cart-qty-input').forEach(function (input) {
        input.addEventListener('change', function () {
            var itemId = this.dataset.itemId;
            var quantity = this.value;
            var formData = new FormData();
            formData.append('item_id', itemId);
            formData.append('quantity', quantity);
            fetch(baseUrl + '/panier/modifier', { method: 'POST', body: formData })
            .then(function (r) { return r.json(); })
            .then(function (data) { if (data.success) location.reload(); });
        });
    });

    // ---- Product image gallery ----
    document.querySelectorAll('.product-gallery .thumbnails img').forEach(function (thumb) {
        thumb.addEventListener('click', function () {
            var mainImg = document.querySelector('.product-gallery .main-image');
            if (mainImg) {
                mainImg.src = this.dataset.full || this.src;
                document.querySelectorAll('.thumbnails img').forEach(function (t) { t.classList.remove('active'); });
                this.classList.add('active');
            }
        });
    });

    // ---- Catalog filters ----
    var filterForm = document.getElementById('filter-form');
    if (filterForm) {
        filterForm.querySelectorAll('input, select').forEach(function (el) {
            el.addEventListener('change', function () { filterForm.submit(); });
        });
    }

    // ---- Price range display ----
    var priceRange = document.getElementById('price-range');
    var priceDisplay = document.getElementById('price-display');
    if (priceRange && priceDisplay) {
        priceRange.addEventListener('input', function () {
            priceDisplay.textContent = parseInt(this.value).toLocaleString('fr-FR') + ' €';
        });
    }

    // ---- Auto-dismiss alerts ----
    document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
        setTimeout(function () {
            var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 5000);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { closeGiftBox(); }
    });

    // ================================================================
    //  ENGRAVING PREVIEW
    // ================================================================

    var engraveInput = document.getElementById('engraveInput');
    var engraveText = document.getElementById('engraveText');
    if (engraveInput && engraveText) {
        var currentFont = "'Playfair Display', serif";

        engraveInput.addEventListener('input', function () {
            engraveText.textContent = this.value;
            engraveText.style.fontFamily = currentFont;
            if (this.value.length > 12) {
                engraveText.style.fontSize = '0.85rem';
            } else {
                engraveText.style.fontSize = '1.1rem';
            }
        });

        document.querySelectorAll('.engrave-font-opt').forEach(function (opt) {
            opt.addEventListener('click', function () {
                document.querySelectorAll('.engrave-font-opt').forEach(function (o) { o.classList.remove('active'); });
                this.classList.add('active');
                currentFont = this.dataset.font;
                engraveText.style.fontFamily = currentFont;
            });
        });
    }

    // ================================================================
    //  INTERACTIVE QUIZ
    // ================================================================

    var quizCard = document.getElementById('quizCard');
    if (quizCard) {
        var quizAnswers = {};
        var currentStep = 1;
        var totalSteps = 4;
        var progressBar = document.getElementById('quizProgressBar');

        quizCard.querySelectorAll('.quiz-opt').forEach(function (opt) {
            opt.addEventListener('click', function () {
                var step = this.closest('.quiz-step');
                var stepNum = parseInt(step.dataset.step);
                step.querySelectorAll('.quiz-opt').forEach(function (o) { o.classList.remove('selected'); });
                this.classList.add('selected');
                quizAnswers[stepNum] = this.dataset.value;

                setTimeout(function () {
                    if (stepNum < totalSteps) {
                        goToStep(stepNum + 1);
                    } else {
                        showQuizResult();
                    }
                }, 400);
            });
        });

        function goToStep(n) {
            quizCard.querySelectorAll('.quiz-step').forEach(function (s) { s.classList.remove('active'); });
            var target = quizCard.querySelector('.quiz-step[data-step="' + n + '"]');
            if (target) {
                target.classList.add('active');
                currentStep = n;
                var pct = n === 'result' ? 100 : Math.round((n / totalSteps) * 100);
                progressBar.style.width = pct + '%';
            }
        }

        function showQuizResult() {
            var profiles = {
                diamant: { icon: 'bi-gem', title: 'Diamant Éternel', jewel: 'Bague Solitaire en Or', desc: 'Vous êtes une personne d\'exception. Classique et raffinée, vous illuminez chaque pièce de votre présence. Le diamant est votre pierre de prédilection.' },
                saphir: { icon: 'bi-brightness-high', title: 'Saphir Royal', jewel: 'Collier Pendentif Saphir', desc: 'Mystérieuse et profonde, vous avez une aura royale. Vos choix sont toujours audacieux et votre style fait tourner les têtes.' },
                perle: { icon: 'bi-circle', title: 'Perle Précieuse', jewel: 'Bracelet de Perles', desc: 'Douce et lumineuse, votre beauté naturelle n\'a pas besoin d\'artifice. Comme la perle, vous êtes le fruit du temps et de la patience.' },
                emeraude: { icon: 'bi-flower1', title: 'Émeraude Naturelle', jewel: 'Boucles d\'Oreilles Émeraude', desc: 'Proche de la nature et pleine de vie, vous rayonnez d\'une énergie positive. L\'émeraude reflète votre âme verte et généreuse.' }
            };

            var score = { diamant: 0, saphir: 0, perle: 0, emeraude: 0 };
            var map = {
                elegant: 'diamant', gala: 'diamant', or: 'diamant', occasion: 'diamant',
                audace: 'saphir', aventure: 'saphir', argent: 'saphir', toujours: 'saphir',
                romantique: 'perle', diner: 'perle', rose: 'perle', special: 'perle',
                nature: 'emeraude', 'plein-air': 'emeraude', multi: 'emeraude', quotidien: 'emeraude'
            };

            Object.values(quizAnswers).forEach(function (v) {
                var p = map[v];
                if (p) score[p]++;
            });

            var best = 'diamant';
            Object.keys(score).forEach(function (k) { if (score[k] > score[best]) best = k; });
            var profile = profiles[best];

            var resultEl = document.getElementById('quizResult');
            resultEl.innerHTML =
                '<i class="bi ' + profile.icon + ' quiz-result-icon"></i>' +
                '<h3>' + profile.title + '</h3>' +
                '<p>' + profile.desc + '</p>' +
                '<div class="quiz-result-jewel">' + profile.jewel + '</div>' +
                '<small style="color:var(--gris-moyen);">Le bijou fait pour vous</small>';

            goToStep('result');

            setTimeout(function () { openGiftBox(profile.jewel, profile.title); }, 600);
        }

        var restartBtn = document.getElementById('quizRestart');
        if (restartBtn) {
            restartBtn.addEventListener('click', function () {
                quizAnswers = {};
                currentStep = 1;
                quizCard.querySelectorAll('.quiz-opt').forEach(function (o) { o.classList.remove('selected'); });
                goToStep(1);
            });
        }
    }

    // ================================================================
    //  GIFT BOX ANIMATION
    // ================================================================

    var giftboxOverlay = null;

    function createGiftBox() {
        if (giftboxOverlay) return giftboxOverlay;
        giftboxOverlay = document.createElement('div');
        giftboxOverlay.className = 'giftbox-overlay';
        giftboxOverlay.innerHTML =
            '<button class="giftbox-close"><i class="bi bi-x-lg"></i></button>' +
            '<div class="giftbox-scene">' +
                '<div class="giftbox-sparkles">' +
                    '<div class="giftbox-sparkle"></div><div class="giftbox-sparkle"></div>' +
                    '<div class="giftbox-sparkle"></div><div class="giftbox-sparkle"></div>' +
                    '<div class="giftbox-sparkle"></div><div class="giftbox-sparkle"></div>' +
                '</div>' +
                '<div class="giftbox-box">' +
                    '<div class="giftbox-lid"></div>' +
                    '<div class="giftbox-ribbon"><div class="giftbox-bow"></div></div>' +
                    '<div class="giftbox-base"></div>' +
                '</div>' +
                '<div class="giftbox-content">' +
                    '<div class="giftbox-content-text">' +
                        '<i class="bi bi-gift" style="font-size:1.5rem;color:var(--gold);"></i>' +
                        '<span class="giftbox-jewel-name" id="giftboxJewelName"></span>' +
                        '<small id="giftboxSubtext" style="color:var(--gris-moyen);display:block;margin-top:4px;"></small>' +
                    '</div>' +
                '</div>' +
            '</div>';
        document.body.appendChild(giftboxOverlay);
        giftboxOverlay.querySelector('.giftbox-close').addEventListener('click', closeGiftBox);
        giftboxOverlay.addEventListener('click', function (e) { if (e.target === giftboxOverlay) closeGiftBox(); });
        return giftboxOverlay;
    }

    function openGiftBox(jewelName, subtext) {
        var box = createGiftBox();
        document.getElementById('giftboxJewelName').textContent = jewelName || '';
        document.getElementById('giftboxSubtext').textContent = subtext || '';
        box.classList.remove('opened');
        requestAnimationFrame(function () {
            box.classList.add('active');
            setTimeout(function () { box.classList.add('opened'); }, 800);
        });
    }

    function closeGiftBox() {
        if (giftboxOverlay) {
            giftboxOverlay.classList.remove('opened');
            giftboxOverlay.classList.remove('active');
        }
    }

    window.openGiftBox = openGiftBox;
    window.closeGiftBox = closeGiftBox;
});

// ---- Toast notification ----
function showToast(message, type) {
    type = type || 'success';
    var toast = document.createElement('div');
    toast.className = 'toast-notification ' + type;
    toast.innerHTML = '<i class="bi bi-' + (type === 'success' ? 'check-circle' : 'exclamation-circle') + '"></i> ' + message;
    document.body.appendChild(toast);
    setTimeout(function () { toast.classList.add('show'); }, 10);
    setTimeout(function () {
        toast.classList.remove('show');
        setTimeout(function () { toast.remove(); }, 300);
    }, 3000);
}

// ---- Dynamic CSS ----
(function () {
    var style = document.createElement('style');
    style.textContent = '.toast-notification{position:fixed;bottom:30px;right:30px;background:var(--blanc-pur,#fff);color:var(--text,#5c4033);padding:16px 28px;font-size:.9rem;z-index:9999;transform:translateY(100px);opacity:0;transition:all .4s cubic-bezier(.22,1,.36,1);box-shadow:0 8px 30px rgba(92,64,51,.12);border-radius:50px}.toast-notification.show{transform:translateY(0);opacity:1}.toast-notification.success{border-left:4px solid #c9a84c}.toast-notification.error{border-left:4px solid #dc3545}.toast-notification i{margin-right:10px;color:#c9a84c}';
    document.head.appendChild(style);
})();

// ================================================================
//  STAR RATING INPUT (Reviews)
// ================================================================
(function () {
    var container = document.getElementById('starRatingInput');
    if (!container) return;

    var labels = container.querySelectorAll('label');
    var inputs = container.querySelectorAll('input');

    function updateStars(upTo) {
        labels.forEach(function (lbl) {
            var star = parseInt(lbl.getAttribute('data-star'), 10);
            var icon = lbl.querySelector('i');
            if (star <= upTo) {
                lbl.classList.add('active');
                icon.className = 'bi bi-star-fill';
            } else {
                lbl.classList.remove('active');
                icon.className = 'bi bi-star';
            }
        });
    }

    var selected = 0;
    labels.forEach(function (lbl) {
        lbl.addEventListener('mouseenter', function () {
            updateStars(parseInt(lbl.getAttribute('data-star'), 10));
        });
        lbl.addEventListener('click', function () {
            selected = parseInt(lbl.getAttribute('data-star'), 10);
            updateStars(selected);
        });
    });
    container.addEventListener('mouseleave', function () {
        updateStars(selected);
    });

    inputs.forEach(function (inp) {
        if (inp.checked) {
            selected = parseInt(inp.value, 10);
            updateStars(selected);
        }
    });
})();

// ================================================================
//  WELCOME FIREWORKS ANIMATION
// ================================================================
(function () {
    var overlay = document.getElementById('welcomeOverlay');
    var canvas = document.getElementById('fireworksCanvas');
    if (!overlay || !canvas) return;

    if (sessionStorage.getItem('eb-welcomed')) {
        overlay.remove();
        return;
    }

    overlay.style.display = 'flex';
    sessionStorage.setItem('eb-welcomed', '1');

    var ctx = canvas.getContext('2d');
    var W, H, particles = [], rockets = [], running = true;

    function resize() {
        W = canvas.width = window.innerWidth;
        H = canvas.height = window.innerHeight;
    }
    resize();
    window.addEventListener('resize', resize);

    var goldColors = [
        '#c9a84c', '#d4ba6a', '#e8d48b', '#f5e6b8',
        '#ffffff', '#fff5e0', '#ffecd2', '#a8893a',
        '#d4af37', '#f0d080', '#fff8dc', '#c0c0c0'
    ];

    function Particle(x, y, color) {
        this.x = x;
        this.y = y;
        this.color = color;
        var angle = Math.random() * Math.PI * 2;
        var speed = Math.random() * 5 + 2;
        this.vx = Math.cos(angle) * speed;
        this.vy = Math.sin(angle) * speed;
        this.alpha = 1;
        this.decay = Math.random() * 0.02 + 0.015;
        this.size = Math.random() * 3 + 1;
        this.trail = [];
    }
    Particle.prototype.update = function () {
        this.trail.push({ x: this.x, y: this.y, a: this.alpha });
        if (this.trail.length > 6) this.trail.shift();
        this.x += this.vx;
        this.y += this.vy;
        this.vy += 0.04;
        this.vx *= 0.99;
        this.alpha -= this.decay;
    };
    Particle.prototype.draw = function () {
        for (var i = 0; i < this.trail.length; i++) {
            var t = this.trail[i];
            ctx.beginPath();
            ctx.arc(t.x, t.y, this.size * 0.5, 0, Math.PI * 2);
            ctx.fillStyle = this.color;
            ctx.globalAlpha = t.a * 0.3;
            ctx.fill();
        }
        ctx.globalAlpha = this.alpha;
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
        ctx.fillStyle = this.color;
        ctx.shadowBlur = 15;
        ctx.shadowColor = this.color;
        ctx.fill();
        ctx.shadowBlur = 0;
        ctx.globalAlpha = 1;
    };

    function Rocket(x) {
        this.x = x;
        this.y = H;
        this.targetY = H * (0.15 + Math.random() * 0.35);
        this.speed = 4 + Math.random() * 3;
        this.alpha = 1;
        this.trail = [];
        this.exploded = false;
    }
    Rocket.prototype.update = function () {
        this.trail.push({ x: this.x, y: this.y });
        if (this.trail.length > 10) this.trail.shift();
        this.y -= this.speed;
        if (this.y <= this.targetY) {
            this.exploded = true;
            var count = 60 + Math.floor(Math.random() * 40);
            for (var i = 0; i < count; i++) {
                var c = goldColors[Math.floor(Math.random() * goldColors.length)];
                particles.push(new Particle(this.x, this.y, c));
            }
        }
    };
    Rocket.prototype.draw = function () {
        for (var i = 0; i < this.trail.length; i++) {
            var t = this.trail[i];
            ctx.beginPath();
            ctx.arc(t.x, t.y, 1.5, 0, Math.PI * 2);
            ctx.fillStyle = '#d4ba6a';
            ctx.globalAlpha = (i / this.trail.length) * 0.6;
            ctx.fill();
        }
        ctx.globalAlpha = 1;
        ctx.beginPath();
        ctx.arc(this.x, this.y, 2.5, 0, Math.PI * 2);
        ctx.fillStyle = '#fff';
        ctx.shadowBlur = 12;
        ctx.shadowColor = '#c9a84c';
        ctx.fill();
        ctx.shadowBlur = 0;
    };

    function launchRocket() {
        if (!running) return;
        var x = W * (0.15 + Math.random() * 0.7);
        rockets.push(new Rocket(x));
    }

    var launchCount = 0, maxLaunches = 18;
    function scheduleLaunch() {
        if (launchCount >= maxLaunches || !running) return;
        launchRocket();
        launchCount++;
        var delay = 150 + Math.random() * 350;
        setTimeout(scheduleLaunch, delay);
    }

    setTimeout(scheduleLaunch, 300);
    setTimeout(function () { scheduleLaunch(); }, 2000);
    setTimeout(function () { scheduleLaunch(); }, 4000);

    function animate() {
        if (!running && particles.length === 0) return;
        ctx.fillStyle = 'rgba(13,10,7,0.15)';
        ctx.fillRect(0, 0, W, H);

        for (var r = rockets.length - 1; r >= 0; r--) {
            rockets[r].update();
            if (rockets[r].exploded) {
                rockets.splice(r, 1);
            } else {
                rockets[r].draw();
            }
        }

        for (var p = particles.length - 1; p >= 0; p--) {
            particles[p].update();
            if (particles[p].alpha <= 0) {
                particles.splice(p, 1);
            } else {
                particles[p].draw();
            }
        }

        requestAnimationFrame(animate);
    }

    ctx.fillStyle = '#0d0a07';
    ctx.fillRect(0, 0, W, H);
    animate();

    setTimeout(function () {
        running = false;
        overlay.classList.add('fade-out');
        setTimeout(function () {
            overlay.remove();
        }, 900);
    }, 6000);
})();

// ================================================================
//  PROMO BANNER COUNTDOWN
// ================================================================
(function () {
    var timerEl = document.getElementById('promoTimer');
    var banner = document.getElementById('promoBanner');
    var closeBtn = document.getElementById('promoClose');
    if (!timerEl || !banner) return;

    if (sessionStorage.getItem('eb-promo-closed')) {
        banner.style.display = 'none';
        return;
    }

    var PROMO_KEY = 'eb-promo-end';
    var stored = localStorage.getItem(PROMO_KEY);
    var endTime;
    if (stored && parseInt(stored, 10) > Date.now()) {
        endTime = parseInt(stored, 10);
    } else {
        endTime = Date.now() + 24 * 60 * 60 * 1000;
        localStorage.setItem(PROMO_KEY, endTime.toString());
    }

    function pad(n) { return n < 10 ? '0' + n : '' + n; }

    function tick() {
        var diff = endTime - Date.now();
        if (diff <= 0) {
            endTime = Date.now() + 24 * 60 * 60 * 1000;
            localStorage.setItem(PROMO_KEY, endTime.toString());
            diff = endTime - Date.now();
        }
        var h = Math.floor(diff / 3600000);
        var m = Math.floor((diff % 3600000) / 60000);
        var s = Math.floor((diff % 60000) / 1000);
        timerEl.textContent = pad(h) + ':' + pad(m) + ':' + pad(s);
    }

    tick();
    setInterval(tick, 1000);

    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            banner.style.maxHeight = banner.offsetHeight + 'px';
            requestAnimationFrame(function () {
                banner.classList.add('hidden');
                banner.style.maxHeight = '0';
            });
            sessionStorage.setItem('eb-promo-closed', '1');
        });
    }
})();
