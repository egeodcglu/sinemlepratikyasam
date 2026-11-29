document.addEventListener('DOMContentLoaded', () => {
    const mobileToggle = document.getElementById('mobileNavToggle');
    const mobileDrawer = document.getElementById('mobileMenuDrawer');

    if (mobileToggle && mobileDrawer) {
        function closeDrawer() {
            if (mobileDrawer.classList.contains('is-open')) {
                mobileDrawer.classList.remove('is-open');
                mobileToggle.setAttribute('aria-expanded', 'false');
                const icon = mobileToggle.querySelector('svg');
                if (icon) {
                    icon.innerHTML = '<path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>';
                }
            }
        }

        mobileToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = mobileDrawer.classList.toggle('is-open');
            mobileToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            
            const icon = mobileToggle.querySelector('svg');
            if (icon) {
                if (isOpen) {
                    icon.innerHTML = '<path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>';
                } else {
                    icon.innerHTML = '<path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>';
                }
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeDrawer();
            }
        });

        document.addEventListener('click', (e) => {
            if (!mobileDrawer.contains(e.target) && !mobileToggle.contains(e.target)) {
                closeDrawer();
            }
        });

        const subnavToggles = mobileDrawer.querySelectorAll('.mobile-subnav-toggle-btn');
        subnavToggles.forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const group = btn.closest('.mobile-nav-group');
                if (group) {
                    const isOpen = group.classList.toggle('is-expanded');
                    btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                }
            });
        });
    }

    if (typeof Splide !== 'undefined' && document.getElementById('heroSplide')) {
        const heroSliderEl = document.getElementById('heroSplide');
        const heroSlider = new Splide('#heroSplide', {
            type: 'loop',
            drag: true,
            snap: true,
            autoplay: true,
            interval: 5000,
            pauseOnHover: true,
            pauseOnFocus: true,
            arrows: true,
            pagination: true,
            speed: 500,
            flickPower: 800,
            dragMinThreshold: { mouse: 5, touch: 10 },
            classes: {
                arrows: 'splide__arrows custom-slider-arrows',
                arrow : 'splide__arrow custom-slider-arrow',
                prev  : 'splide__arrow--prev custom-slider-prev',
                next  : 'splide__arrow--next custom-slider-next',
                pagination: 'splide__pagination custom-slider-pagination',
                page      : 'splide__pagination__page custom-slider-page',
            }
        });
        heroSlider.mount();

        // Mouse ve dokunmatik sürükleme (drag) geçiş güvencesi:
        // Kullanıcı slaytı belirli bir mesafe (>= 40px) sürükleyip bıraktığında
        // masaüstü ve mobilde kesin olarak sonraki / önceki slayta geçmesini sağlar.
        const track = heroSliderEl.querySelector('.splide__track');
        if (track) {
            let startX = 0;
            let startY = 0;
            let isDragging = false;

            track.addEventListener('pointerdown', (e) => {
                if (e.button === 0) {
                    startX = e.clientX;
                    startY = e.clientY;
                    isDragging = true;
                    heroSliderEl.classList.add('is-dragging');
                }
            }, { passive: true });

            window.addEventListener('pointerup', (e) => {
                if (!isDragging) return;
                isDragging = false;
                heroSliderEl.classList.remove('is-dragging');

                const diffX = e.clientX - startX;
                const diffY = e.clientY - startY;

                // Yatay sürükleme belirginse (en az 40px ve dikeyden büyük)
                if (Math.abs(diffX) >= 40 && Math.abs(diffX) > Math.abs(diffY)) {
                    setTimeout(() => {
                        if (diffX < 0) {
                            const nextBtn = heroSliderEl.querySelector('.splide__arrow--next');
                            if (nextBtn) {
                                nextBtn.click();
                            } else {
                                heroSlider.go('>');
                            }
                        } else {
                            const prevBtn = heroSliderEl.querySelector('.splide__arrow--prev');
                            if (prevBtn) {
                                prevBtn.click();
                            } else {
                                heroSlider.go('<');
                            }
                        }
                    }, 40);
                }
            }, { passive: true });
        }
    }
    if (typeof GLightbox !== 'undefined') {
        GLightbox({
            selector: '.glightbox',
            touchNavigation: true,
            loop: true,
            zoomable: true
        });
    }
    initSearchEngine();

    const phoneInput = document.getElementById('contact_phone');
    if (phoneInput) {
        function maskPhone(val) {
            let digits = val.replace(/\D/g, '');
            if (digits.startsWith('0')) {
                digits = digits.substring(1);
            }
            digits = digits.substring(0, 10);
            let formatted = '';
            if (digits.length > 0) {
                formatted += digits.substring(0, Math.min(3, digits.length));
            }
            if (digits.length > 3) {
                formatted += ' ' + digits.substring(3, Math.min(6, digits.length));
            }
            if (digits.length > 6) {
                formatted += ' ' + digits.substring(6, Math.min(8, digits.length));
            }
            if (digits.length > 8) {
                formatted += ' ' + digits.substring(8, Math.min(10, digits.length));
            }
            return formatted;
        }

        phoneInput.addEventListener('keydown', (e) => {
            if ([8, 9, 13, 27, 46, 37, 38, 39, 40].includes(e.keyCode) ||
                (e.ctrlKey || e.metaKey)) {
                return;
            }
            if ((e.keyCode < 48 || e.keyCode > 57) && (e.keyCode < 96 || e.keyCode > 105)) {
                e.preventDefault();
            }
        });

        phoneInput.addEventListener('input', function() {
            this.value = maskPhone(this.value);
        });

        phoneInput.addEventListener('paste', function(e) {
            e.preventDefault();
            const pasteData = (e.clipboardData || window.clipboardData).getData('text');
            this.value = maskPhone(pasteData);
        });
    }

    const waButtons = document.querySelectorAll('.product-action-btn, .btn-whatsapp');
    waButtons.forEach(btn => {
        btn.addEventListener('click', () => {});
    });

    const mainImg = document.getElementById('galleryMainImg');
    const mainLink = document.getElementById('galleryLightboxLink');
    const thumbBtns = document.querySelectorAll('.gallery-thumb-btn');

    if (mainImg && thumbBtns.length > 0) {
        thumbBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const newSrc = btn.getAttribute('data-img-src');
                if (newSrc && mainImg.getAttribute('src') !== newSrc) {
                    mainImg.style.opacity = '0.35';
                    setTimeout(() => {
                        mainImg.removeAttribute('srcset');
                        mainImg.removeAttribute('sizes');
                        mainImg.setAttribute('src', newSrc);
                        if (mainLink) {
                            mainLink.setAttribute('href', newSrc);
                        }
                        mainImg.style.opacity = '1';
                    }, 100);

                    thumbBtns.forEach(b => b.classList.remove('is-active'));
                    btn.classList.add('is-active');
                }
            });
        });
    }

    const tabButtons = document.querySelectorAll('.detail-tab-nav-btn');
    const tabPanes = document.querySelectorAll('.detail-tab-pane');

    if (tabButtons.length > 0 && tabPanes.length > 0) {
        tabButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const targetId = btn.getAttribute('data-tab-target');
                tabButtons.forEach(b => {
                    b.classList.remove('is-active');
                    b.setAttribute('aria-selected', 'false');
                });
                tabPanes.forEach(p => p.classList.remove('is-active'));

                btn.classList.add('is-active');
                btn.setAttribute('aria-selected', 'true');
                const activePane = document.getElementById(targetId);
                if (activePane) {
                    activePane.classList.add('is-active');
                }
            });
        });

        const ratingJumpLinks = document.querySelectorAll('.detail-rating-link, .detail-rating-camera, .detail-rating-stars');
        ratingJumpLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const reviewTabBtn = document.querySelector('.detail-tab-nav-btn[data-tab-target="tab-reviews"], .detail-tab-btn[data-tab-target="tab-reviews"]');
                if (reviewTabBtn) {
                    reviewTabBtn.click();
                }
                const targetSection = document.getElementById('tab-reviews') || document.querySelector('.detail-tabs-header');
                if (targetSection) {
                    targetSection.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    }
});

function getSiteConfig() {
    const cfg = window.SITE_CONFIG || {};
    return {
        whatsappPhone: String(cfg.whatsappPhone || '905301783454').replace(/\D/g, ''),
        whatsappDisplay: String(cfg.whatsappDisplay || '+90 530 178 34 54'),
        showPrices: Boolean(cfg.showPrices),
        showReviews: Boolean(cfg.showReviews),
        showRatings: Boolean(cfg.showRatings),
        showProductQA: Boolean(cfg.showProductQA),
        showContactSection: Boolean(cfg.showContactSection),
        showEmail: Boolean(cfg.showEmail),
        showProductBadges: Boolean(cfg.showProductBadges),
        categories: Array.isArray(cfg.categories) ? cfg.categories : []
    };
}

function buildWhatsAppUrl(productName) {
    const cfg = getSiteConfig();
    const base = 'https://wa.me/' + cfg.whatsappPhone;
    if (!productName) return base;
    const msg = 'Merhaba, Sinemle Pratik Yaşam web sitenizde bulunan ' + productName + ' hakkında bilgi almak istiyorum.';
    return base + '?text=' + encodeURIComponent(msg);
}

function getCategoryDescendantIdsJs(catSlug, categories) {
    if (!catSlug) return null;
    const list = Array.isArray(categories) && categories.length > 0
        ? categories
        : getSiteConfig().categories;
    const target = list.find(c => c.slug === catSlug);
    if (!target) return new Set([-1]);

    const childrenMap = {};
    list.forEach(c => {
        const pid = c.parent_id != null ? Number(c.parent_id) : 0;
        if (!childrenMap[pid]) childrenMap[pid] = [];
        childrenMap[pid].push(Number(c.id));
    });

    const allowed = new Set();
    const stack = [Number(target.id)];
    while (stack.length > 0) {
        const cid = stack.pop();
        if (allowed.has(cid)) continue;
        allowed.add(cid);
        (childrenMap[cid] || []).forEach(childId => stack.push(childId));
    }
    return allowed;
}

function filterProductsByCategoryJs(products, catSlug, categories) {
    if (!catSlug) return products;
    const list = Array.isArray(categories) && categories.length > 0
        ? categories
        : getSiteConfig().categories;
    const target = list.find(c => c.slug === catSlug);
    if (target) {
        const allowed = getCategoryDescendantIdsJs(catSlug, list);
        return products.filter(p => allowed.has(Number(p.category_id)));
    }
    return products.filter(p => p.category_slug === catSlug);
}

function isStaticHtmlMode() {
    return Boolean(window.STATIC_PREVIEW_MODE)
        || window.location.hostname.endsWith('github.io')
        || window.location.pathname.endsWith('.html');
}

function initSearchEngine() {
    const cfg = getSiteConfig();
    const staticMode = isStaticHtmlMode();
    const productsPage = staticMode ? 'products.html' : 'products.php';
    const detailPage = staticMode ? 'product-detail.html' : 'product-detail.php';
    const urlParams = new URLSearchParams(window.location.search);
    const isCatalogPage = /(^|\/)products\.(php|html)$/i.test(window.location.pathname);
    const urlCatSlug = isCatalogPage ? (urlParams.get('kategori') || '').trim() : '';
    const urlFilter = isCatalogPage ? (urlParams.get('filtre') || '').trim() : '';

    const getProductsList = () => Array.isArray(window.CATALOG_PRODUCTS)
        ? window.CATALOG_PRODUCTS
        : (window.STATIC_CATALOG_DATA && Array.isArray(window.STATIC_CATALOG_DATA.products) ? window.STATIC_CATALOG_DATA.products : []);

    const searchForms = document.querySelectorAll('.nav-search-form, .mobile-search-form-element, .hero-search-form, .catalog-search-form');

    searchForms.forEach(form => {
        const input = form.querySelector('.nav-search-input');
        const clearBtn = form.querySelector('.nav-search-clear-btn');
        const dropdown = form.querySelector('.nav-search-dropdown');

        if (!input || !dropdown) return;

        // Scope navbar & catalog searches to active category when browsing a category page
        if (!form.classList.contains('hero-search-form') && urlCatSlug) {
            let katInput = form.querySelector('input[type="hidden"][name="kategori"]');
            if (!katInput) {
                katInput = document.createElement('input');
                katInput.type = 'hidden';
                katInput.name = 'kategori';
                form.prepend(katInput);
            }
            katInput.value = urlCatSlug;
            if (!form.classList.contains('catalog-search-form')) {
                const catObj = cfg.categories.find(c => c.slug === urlCatSlug);
                input.placeholder = catObj ? (catObj.name + ' içinde ara...') : 'Bu kategoride ara...';
            }
        }

        let selectedIndex = -1;

        function getFormScope() {
            if (form.classList.contains('hero-search-form')) {
                return { catSlug: '', filter: '' };
            }
            const catEl = form.querySelector('input[name="kategori"]');
            const filEl = form.querySelector('input[name="filtre"]');
            return {
                catSlug: (catEl ? catEl.value : urlCatSlug).trim(),
                filter: (filEl ? filEl.value : urlFilter).trim()
            };
        }

        function updateClearBtn() {
            if (!clearBtn) return;
            if (input.value.trim().length > 0) {
                clearBtn.style.display = 'inline-flex';
            } else {
                clearBtn.style.display = 'none';
            }
        }

        function renderResults(query) {
            const products = getProductsList();
            const normalizedQ = normalizeTurkish(query);
            if (!normalizedQ || normalizedQ.length < 2) {
                dropdown.style.display = 'none';
                dropdown.innerHTML = '';
                return;
            }

            const scope = getFormScope();
            let scopedProducts = products;
            if (scope.catSlug) {
                scopedProducts = filterProductsByCategoryJs(scopedProducts, scope.catSlug);
            }
            if (scope.filter === 'cok-satanlar') {
                scopedProducts = scopedProducts.filter(p => Boolean(p.is_best_seller) || p.tag === 'Çok Satan');
            } else if (scope.filter === 'one-cikanlar') {
                scopedProducts = scopedProducts.filter(p => Boolean(p.is_featured) || p.tag === 'Öne Çıkan');
            } else if (scope.filter === 'yeni') {
                scopedProducts = scopedProducts.filter(p => Boolean(p.is_new) || p.tag === 'Yeni Eklenen');
            }

            const matches = scopedProducts.filter(p => {
                const normName = normalizeTurkish(p.name || '');
                const normSummary = normalizeTurkish(p.summary || '');
                return normName.includes(normalizedQ) || (normSummary && normSummary.includes(normalizedQ));
            });

            const buildAllUrl = () => {
                const next = new URLSearchParams();
                if (scope.catSlug) next.set('kategori', scope.catSlug);
                if (scope.filter) next.set('filtre', scope.filter);
                next.set('q', query.trim());
                return `${productsPage}?${next.toString()}`;
            };

            const resetUrl = scope.catSlug ? `${productsPage}?kategori=${encodeURIComponent(scope.catSlug)}` : productsPage;
            const resetLabel = scope.catSlug ? 'Bu Kategorideki Ürünler' : 'Tüm Kataloğu İncele';

            if (matches.length === 0) {
                const emptyHeadline = scope.catSlug
                    ? 'Bu kategoride aramanıza uygun ürün bulunamadı.'
                    : `"${escapeHtml(query)}" ile eşleşen ürün bulunamadı`;
                dropdown.innerHTML = `
                    <div class="search-dd-empty">
                        <svg class="search-dd-empty-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            <line x1="8" y1="11" x2="14" y2="11"></line>
                        </svg>
                        <div class="search-dd-empty-text">${emptyHeadline}</div>
                        <div class="search-dd-empty-sub">Farklı bir kelime deneyebilir veya seçili kategori dışındaki ürünlere göz atabilirsiniz.</div>
                        <a href="${resetUrl}" class="search-dd-empty-btn">${resetLabel}</a>
                    </div>
                `;
            } else {
                const topMatches = matches.slice(0, 6);
                dropdown.innerHTML = `
                    <div class="search-dd-section">
                        <div class="search-dd-results-list">
                            ${topMatches.map((item, idx) => {
                                const priceHtml = (cfg.showPrices && item.formatted_price)
                                    ? `<div class="search-dd-price-wrap"><span class="search-dd-price">${escapeHtml(item.formatted_price)}</span></div>`
                                    : '';
                                return `
                                <a href="${detailPage}?id=${item.id}" class="search-dd-item" data-index="${idx}">
                                    <div class="search-dd-thumb">
                                        <img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}" loading="lazy" decoding="async">
                                    </div>
                                    <div class="search-dd-info">
                                        <div class="search-dd-name">${highlightMatch(item.name, query)}</div>
                                    </div>
                                    ${priceHtml}
                                    <svg class="search-dd-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </a>`;
                            }).join('')}
                        </div>
                    </div>
                    <div class="search-dd-footer">
                        <a href="${buildAllUrl()}" class="search-dd-view-all">
                            <span>"<strong>${escapeHtml(query)}</strong>" için tüm sonuçları gör (${matches.length})</span>
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                `;
            }
            dropdown.style.display = 'block';
            selectedIndex = -1;
        }

        input.addEventListener('focus', () => {
            const val = input.value.trim();
            if (val.length >= 2) {
                renderResults(val);
            } else {
                dropdown.style.display = 'none';
                dropdown.innerHTML = '';
            }
            updateClearBtn();
        });

        input.addEventListener('input', () => {
            const val = input.value.trim();
            updateClearBtn();
            if (val.length >= 2) {
                renderResults(val);
            } else {
                dropdown.style.display = 'none';
                dropdown.innerHTML = '';
            }
        });

        if (clearBtn && clearBtn.tagName === 'BUTTON') {
            clearBtn.addEventListener('click', (e) => {
                e.preventDefault();
                input.value = '';
                updateClearBtn();
                dropdown.style.display = 'none';
                dropdown.innerHTML = '';
                if (isCatalogPage && (urlParams.get('q') || '').trim() !== '') {
                    const next = new URLSearchParams(window.location.search);
                    next.delete('q');
                    next.delete('sayfa');
                    const qs = next.toString();
                    window.location.href = productsPage + (qs ? '?' + qs : '');
                    return;
                }
                input.focus();
            });
        }

        input.addEventListener('keydown', (e) => {
            const items = dropdown.querySelectorAll('.search-dd-item');
            if (dropdown.style.display === 'block' && items.length > 0) {
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    selectedIndex = (selectedIndex + 1) % items.length;
                    highlightItem(items, selectedIndex);
                    return;
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    selectedIndex = (selectedIndex - 1 + items.length) % items.length;
                    highlightItem(items, selectedIndex);
                    return;
                } else if (e.key === 'Enter') {
                    if (selectedIndex >= 0 && items[selectedIndex]) {
                        e.preventDefault();
                        window.location.href = items[selectedIndex].getAttribute('href');
                        return;
                    }
                } else if (e.key === 'Escape') {
                    dropdown.style.display = 'none';
                    return;
                }
            }

            if (e.key === 'Escape') {
                dropdown.style.display = 'none';
            }
        });

        function highlightItem(items, index) {
            items.forEach((item, i) => {
                if (i === index) {
                    item.classList.add('is-selected');
                    item.scrollIntoView({ block: 'nearest' });
                } else {
                    item.classList.remove('is-selected');
                }
            });
        }

        document.addEventListener('click', (e) => {
            if (!form.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });

        updateClearBtn();
    });
}

function normalizeTurkish(str) {
    if (!str) return '';
    return String(str)
        .replace(/İ/g, 'i')
        .replace(/I/g, 'i')
        .replace(/ı/g, 'i')
        .replace(/ç/g, 'c')
        .replace(/Ç/g, 'c')
        .replace(/ğ/g, 'g')
        .replace(/Ğ/g, 'g')
        .replace(/ö/g, 'o')
        .replace(/Ö/g, 'o')
        .replace(/ş/g, 's')
        .replace(/Ş/g, 's')
        .replace(/ü/g, 'u')
        .replace(/Ü/g, 'u')
        .replace(/Â/g, 'a')
        .replace(/â/g, 'a')
        .replace(/Î/g, 'i')
        .replace(/î/g, 'i')
        .replace(/Û/g, 'u')
        .replace(/û/g, 'u')
        .toLowerCase()
        .replace(/\s+/g, ' ')
        .trim();
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function highlightMatch(text, query) {
    if (!query || !text) return escapeHtml(text || '');
    const normText = normalizeTurkish(text);
    const normQ = normalizeTurkish(query);
    if (!normQ) return escapeHtml(text);
    const idx = normText.indexOf(normQ);
    if (idx === -1) return escapeHtml(text);

    const before = text.substring(0, idx);
    const match = text.substring(idx, idx + query.trim().length);
    const after = text.substring(idx + query.trim().length);
    return `${escapeHtml(before)}<mark>${escapeHtml(match)}</mark>${escapeHtml(after)}`;
}

// Otomatik kapanan bildirim ve onay mesajları (4 saniye sonra kendiliğinden kaybolur)
document.addEventListener('DOMContentLoaded', function () {
    const flashAlerts = document.querySelectorAll('.detail-flash-alert, #detailFlashAlert, #contactSuccessAlert');
    flashAlerts.forEach(function (el) {
        setTimeout(function () {
            el.classList.add('fade-out');
            setTimeout(function () {
                if (el.parentElement) {
                    el.remove();
                }
            }, 450);
        }, 4000);
    });

    if (window.STATIC_PREVIEW_MODE) {
        initStaticPreviewPages();
    }
});

function formatTlPrice(price) {
    const cfg = getSiteConfig();
    if (!cfg.showPrices) return '';
    const num = Number(price);
    if (!Number.isFinite(num) || price === null || price === '' || num <= 0) {
        return '';
    }
    return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ' TL';
}

function getThumbPathJs(imgPath) {
    const clean = String(imgPath || 'assets/images/no-image-product.svg').replace(/^\/+/, '');
    if (clean.startsWith('uploads/products/') && !clean.includes('/thumbs/')) {
        const dotIdx = clean.lastIndexOf('.');
        const nameNoExt = dotIdx !== -1 ? clean.slice('uploads/products/'.length, dotIdx) : clean.slice('uploads/products/'.length);
        return 'uploads/products/thumbs/' + nameNoExt + '.webp';
    }
    return clean;
}

function buildStaticProductCardHtml(item, cardIndex = 99) {
    const cfg = getSiteConfig();
    const id = Number(item.id || 0);
    const name = escapeHtml(item.name || '');
    const price = cfg.showPrices ? formatTlPrice(item.price) : '';
    const rawImg = String(item.image || 'assets/images/no-image-product.svg').replace(/^\/+/, '');
    const thumbImg = getThumbPathJs(rawImg);
    const srcAttr = escapeHtml(thumbImg);
    const srcsetAttr = thumbImg !== rawImg
        ? ` srcset="${escapeHtml(thumbImg)} 400w, ${escapeHtml(rawImg)} 900w" sizes="(max-width: 640px) 46vw, (max-width: 1024px) 30vw, 275px"`
        : '';
    const loadingVal = cardIndex < 4 ? 'eager' : 'lazy';
    const fetchAttr = cardIndex === 0 ? ' fetchpriority="high"' : '';
    const tag = escapeHtml(item.tag || '');
    const url = 'product-detail.html?id=' + id;

    let badgeHtml = '';
    if (cfg.showProductBadges && tag) {
        const tagType = tag === 'Çok Satan' ? 'best-seller' : (tag === 'Yeni' || tag === 'Yeni Eklenen' ? 'new' : 'featured');
        badgeHtml = `<div class="product-badge-wrap"><div class="sticker-badge sticker-${tagType}"><span class="sticker-text">${tag}</span></div></div>`;
    }

    const priceRowHtml = price
        ? `<div class="product-price-row"><span class="product-price">${price}</span></div>`
        : '';

    return `
    <article class="product-card">
        <div class="product-img-box">
            ${badgeHtml}
            <a href="${url}" class="product-img-link" aria-label="${name}">
                <img src="${srcAttr}"${srcsetAttr} alt="${name}" width="400" height="400" loading="${loadingVal}" decoding="async"${fetchAttr}>
            </a>
        </div>
        <div class="product-content">
            <h3 class="product-name">
                <a href="${url}">${name}</a>
            </h3>
            ${priceRowHtml}
        </div>
    </article>`;
}

function showStaticPreviewAlert(container, message) {
    if (!container) return;
    const prev = container.querySelector('.static-preview-notice');
    if (prev) prev.remove();
    const box = document.createElement('div');
    box.className = 'detail-flash-alert alert-success static-preview-notice';
    box.style.marginBottom = '16px';
    box.innerHTML = `<span>${escapeHtml(message)}</span><button type="button" class="alert-dismiss-btn" aria-label="Kapat">&times;</button>`;
    box.querySelector('.alert-dismiss-btn').addEventListener('click', () => box.remove());
    container.prepend(box);
}

function initStaticPreviewPages() {
    const pageType = window.STATIC_PAGE_TYPE || '';
    const data = window.STATIC_CATALOG_DATA || {};

    if (pageType === 'products' && Array.isArray(data.products)) {
        initStaticCatalogPage(data);
    } else if (pageType === 'detail' && Array.isArray(data.products)) {
        initStaticDetailPage(data);
    } else if (pageType === 'contact') {
        const form = document.querySelector('.contact-actual-form');
        if (form) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                showStaticPreviewAlert(form.parentElement, 'Önizleme modunda form gönderimi devre dışıdır. WhatsApp üzerinden doğrudan ulaşabilirsiniz.');
            });
        }
    }
}

function initStaticCatalogPage(data) {
    const cfg = getSiteConfig();
    const params = new URLSearchParams(window.location.search);
    const searchQuery = (params.get('q') || '').trim();
    const activeCatSlug = (params.get('kategori') || '').trim();
    const activeFilter = (params.get('filtre') || '').trim();
    let sortBy = (params.get('sira') || 'onerilen').trim();
    if (!cfg.showPrices && (sortBy === 'fiyat_artan' || sortBy === 'fiyat_azalan')) {
        sortBy = 'onerilen';
    }
    const perPage = 16;

    let products = data.products.slice();
    const categories = Array.isArray(data.categories) ? data.categories : cfg.categories;
    let activeCategoryName = 'Tüm Ürünler';
    let activeCategory = null;

    if (activeCatSlug) {
        activeCategory = categories.find(c => c.slug === activeCatSlug) || null;
        if (activeCategory) {
            activeCategoryName = activeCategory.name;
            products = filterProductsByCategoryJs(products, activeCatSlug, categories);
        } else {
            products = [];
        }
    }

    if (activeFilter === 'cok-satanlar') {
        products = products.filter(p => Boolean(p.is_best_seller));
        activeCategoryName = activeCategory ? (activeCategory.name + ' — Çok Satanlar') : 'Çok Satanlar';
    } else if (activeFilter === 'one-cikanlar') {
        products = products.filter(p => Boolean(p.is_featured));
        activeCategoryName = activeCategory ? (activeCategory.name + ' — Öne Çıkanlar') : 'Öne Çıkanlar';
    } else if (activeFilter === 'yeni') {
        products = products.filter(p => Boolean(p.is_new));
        activeCategoryName = activeCategory ? (activeCategory.name + ' — Yeni Eklenenler') : 'Yeni Eklenenler';
    }

    if (searchQuery) {
        const qNorm = normalizeTurkish(searchQuery);
        const qLower = searchQuery.toLowerCase();
        products = products.filter(p => {
            const name = p.name || '';
            const summary = p.summary || '';
            return name.toLowerCase().includes(qLower)
                || normalizeTurkish(name).includes(qNorm)
                || (summary && normalizeTurkish(summary).includes(qNorm));
        });
    }

    if (cfg.showPrices && sortBy === 'fiyat_artan') {
        products.sort((a, b) => Number(a.price || 0) - Number(b.price || 0));
    } else if (cfg.showPrices && sortBy === 'fiyat_azalan') {
        products.sort((a, b) => Number(b.price || 0) - Number(a.price || 0));
    } else if (sortBy === 'yeni') {
        products.sort((a, b) => (b.is_new ? 1 : 0) - (a.is_new ? 1 : 0));
    } else if (sortBy === 'ad_az') {
        products.sort((a, b) => normalizeTurkish(a.name).localeCompare(normalizeTurkish(b.name), 'tr'));
    } else if (sortBy === 'ad_za') {
        products.sort((a, b) => normalizeTurkish(b.name).localeCompare(normalizeTurkish(a.name), 'tr'));
    }

    const totalProducts = products.length;
    const totalPages = Math.max(1, Math.ceil(totalProducts / perPage));
    let currentPage = Math.max(1, parseInt(params.get('sayfa') || '1', 10) || 1);
    if (currentPage > totalPages) currentPage = totalPages;
    const offset = (currentPage - 1) * perPage;
    const pageItems = products.slice(offset, offset + perPage);

    document.title = activeCategoryName + ' Kataloğu | Sinemle Pratik Yaşam';
    const titleEl = document.querySelector('.catalog-main-title');
    if (titleEl) titleEl.textContent = activeCategoryName;
    const countEl = document.querySelector('.catalog-count-badge');
    if (countEl) countEl.textContent = totalProducts + ' ürün listeleniyor';

    document.querySelectorAll('.nav-search-input').forEach(inp => {
        inp.value = searchQuery;
    });
    const catInput = document.querySelector('.catalog-search-input');
    if (catInput) {
        catInput.placeholder = activeCategoryName && activeCategoryName !== 'Tüm Ürünler'
            ? activeCategoryName + ' içinde ara...'
            : 'Katalogda ürün ara...';
    }
    const catSelect = document.querySelector('.catalog-filter-select-form select[name="kategori"]');
    if (catSelect) catSelect.value = activeCatSlug;
    const sortSelect = document.querySelector('.catalog-sort-form select[name="sira"]');
    if (sortSelect) {
        if (!cfg.showPrices) {
            sortSelect.querySelectorAll('option[value="fiyat_artan"], option[value="fiyat_azalan"]').forEach(o => o.remove());
        }
        sortSelect.value = sortBy;
    }

    function syncHiddenInputs(formEl, fields) {
        if (!formEl) return;
        formEl.querySelectorAll('input[type="hidden"]').forEach(h => h.remove());
        Object.entries(fields).forEach(([k, v]) => {
            if (v) {
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = k;
                inp.value = v;
                formEl.prepend(inp);
            }
        });
    }
    syncHiddenInputs(document.querySelector('.catalog-search-form'), {
        kategori: activeCatSlug,
        filtre: activeFilter,
        sira: sortBy !== 'onerilen' ? sortBy : ''
    });
    syncHiddenInputs(document.querySelector('.catalog-filter-select-form'), {
        filtre: activeFilter,
        q: searchQuery,
        sira: sortBy !== 'onerilen' ? sortBy : ''
    });
    syncHiddenInputs(document.querySelector('.catalog-sort-form'), {
        kategori: activeCatSlug,
        filtre: activeFilter,
        q: searchQuery
    });

    if (searchQuery) {
        const searchGroup = document.querySelector('.catalog-search-group');
        const oldClear = searchGroup ? searchGroup.querySelector('.nav-search-clear-btn') : null;
        if (oldClear) {
            oldClear.style.display = 'flex';
        }
    }

    document.querySelectorAll('.nav-links-desktop .nav-dropdown-item, .mobile-menu-drawer .mobile-subnav-link').forEach(link => {
        link.classList.remove('active');
        const href = link.getAttribute('href') || '';
        const catSlugAttr = link.getAttribute('data-cat-slug') || '';
        if (searchQuery && catSlugAttr) {
            link.setAttribute('href', 'products.html?kategori=' + encodeURIComponent(catSlugAttr) + '&q=' + encodeURIComponent(searchQuery));
        }
        if (activeFilter && href.includes('filtre=' + activeFilter)) link.classList.add('active');
        if (activeCatSlug && (catSlugAttr === activeCatSlug || href.includes('kategori=' + activeCatSlug))) link.classList.add('active');
    });

    function buildUrl(overrides) {
        const next = new URLSearchParams(window.location.search);
        Object.entries(overrides).forEach(([k, v]) => {
            if (v === null || v === '') next.delete(k);
            else next.set(k, String(v));
        });
        if (!('sayfa' in overrides)) next.delete('sayfa');
        const qs = next.toString();
        return 'products.html' + (qs ? '?' + qs : '');
    }

    const wrap = document.querySelector('.page-products-catalog .section-wrap .container');
    if (wrap) {
        if (totalProducts > 0) {
            let pagHtml = '';
            if (totalPages > 1) {
                const pageWindow = [1];
                for (let i = Math.max(2, currentPage - 2); i <= Math.min(totalPages - 1, currentPage + 2); i++) {
                    pageWindow.push(i);
                }
                if (totalPages > 1) pageWindow.push(totalPages);
                const uniqPages = Array.from(new Set(pageWindow)).sort((a, b) => a - b);

                pagHtml += '<nav class="catalog-pagination" aria-label="Sayfalama">';
                if (currentPage > 1) {
                    pagHtml += `<a href="${buildUrl({ sayfa: currentPage - 1 })}" class="page-link" aria-label="Önceki Sayfa">&laquo; Önceki</a>`;
                } else {
                    pagHtml += '<span class="page-link disabled" aria-disabled="true">&laquo; Önceki</span>';
                }

                let prevShown = 0;
                uniqPages.forEach(p => {
                    if (prevShown > 0 && (p - prevShown) > 1) {
                        pagHtml += '<span class="page-link page-ellipsis" aria-hidden="true">&hellip;</span>';
                    }
                    if (p === currentPage) {
                        pagHtml += `<span class="page-link is-active" aria-current="page">${p}</span>`;
                    } else {
                        pagHtml += `<a href="${buildUrl({ sayfa: p })}" class="page-link">${p}</a>`;
                    }
                    prevShown = p;
                });

                if (currentPage < totalPages) {
                    pagHtml += `<a href="${buildUrl({ sayfa: currentPage + 1 })}" class="page-link" aria-label="Sonraki Sayfa">Sonraki &raquo;</a>`;
                } else {
                    pagHtml += '<span class="page-link disabled" aria-disabled="true">Sonraki &raquo;</span>';
                }
                pagHtml += '</nav>';
            }
            wrap.innerHTML = `<h2 class="visually-hidden">Ürün Listesi</h2><div class="product-grid">${pageItems.map((it, idx) => buildStaticProductCardHtml(it, idx)).join('')}</div>${pagHtml}`;
        } else {
            const isCatSearch = Boolean(activeCatSlug && searchQuery);
            const headline = isCatSearch
                ? 'Bu kategoride aramanıza uygun ürün bulunamadı.'
                : 'Aramanıza Uygun Ürün Bulunamadı';
            const subtext = isCatSearch
                ? `<strong>${escapeHtml(activeCategoryName)}</strong> kategorisinde <strong>"${escapeHtml(searchQuery)}"</strong> için sonuç bulunamadı. Arama kelimesini temizleyebilir veya tüm kataloğa göz atabilirsiniz.`
                : (searchQuery ? `<strong>"${escapeHtml(searchQuery)}"</strong> aramasıyla eşleşen ürün bulunamadı.` : 'Seçilen kriterde henüz ürün bulunmuyor.');
            const primaryAction = isCatSearch
                ? `<a href="${buildUrl({ q: null })}" class="btn btn-primary">${escapeHtml(activeCategory ? activeCategory.name : activeCategoryName)} Ürünlerini Listele</a>
                   <a href="products.html?q=${encodeURIComponent(searchQuery)}" class="btn btn-secondary">Tüm Kategorilerde Ara</a>`
                : `<a href="products.html" class="btn btn-primary">Tüm Kataloğu Göster</a>`;
            wrap.innerHTML = `
                <div class="catalog-empty-box">
                    <h2 class="empty-title">${headline}</h2>
                    <p style="font-size: 0.9rem; color: var(--color-text-muted); margin-top: 8px;">${subtext}</p>
                    <div style="margin-top: 18px; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                        ${primaryAction}
                        <a href="${buildWhatsAppUrl()}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">WhatsApp ile Sor</a>
                    </div>
                </div>`;
        }
    }
}

function initStaticDetailPage(data) {
    const cfg = getSiteConfig();
    const params = new URLSearchParams(window.location.search);
    const idParam = params.get('id');
    const slugParam = (params.get('slug') || '').trim();
    const products = data.products;

    let product = null;
    if (slugParam) {
        product = products.find(p => p.slug === slugParam) || null;
    }
    if (!product && idParam !== null) {
        const pid = parseInt(idParam, 10);
        product = products.find(p => Number(p.id) === pid) || null;
    } else if (!product && !slugParam && idParam === null) {
        product = products[0] || null;
    }

    const mainEl = document.querySelector('main.page-product-detail');
    if (!product) {
        document.title = 'Ürün Bulunamadı (404) | Sinemle Pratik Yaşam';
        if (mainEl) {
            mainEl.className = 'page-not-found';
            mainEl.innerHTML = `
                <div class="container">
                    <div class="not-found-card">
                        <span class="not-found-badge">Hata 404</span>
                        <h1 class="not-found-title">Ürün Bulunamadı</h1>
                        <p class="not-found-desc">İncelemek istediğiniz ürün kataloğumuzda yer almamaktadır veya adresi değişmiş olabilir. Dilerseniz tüm ürünlerimize göz atabilir veya WhatsApp üzerinden doğrudan danışabilirsiniz.</p>
                        <div class="not-found-actions">
                            <a href="products.html" class="btn btn-primary"><span>Tüm Kataloğu İncele</span></a>
                            <a href="${buildWhatsAppUrl()}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary"><span>WhatsApp'tan Yazın</span></a>
                        </div>
                    </div>
                </div>`;
        }
        return;
    }

    document.title = product.name + ' | Sinemle Pratik Yaşam';
    const metaDesc = document.querySelector('meta[name="description"]');
    if (metaDesc) metaDesc.setAttribute('content', product.summary || (product.name + ' — ' + (product.category || 'Sinemle Pratik Yaşam')));

    const images = Array.isArray(product.gallery_images) && product.gallery_images.length > 0
        ? product.gallery_images
        : [product.image || 'assets/images/no-image-product.svg'];

    const mainFrame = document.querySelector('.gallery-main-frame');
    if (mainFrame) {
        const oldBadge = mainFrame.querySelector('.gallery-badge-wrap');
        if (oldBadge) oldBadge.remove();
        if (cfg.showProductBadges && product.tag) {
            const tagType = product.tag_type || 'best-seller';
            const badgeWrap = document.createElement('div');
            badgeWrap.className = 'gallery-badge-wrap';
            badgeWrap.innerHTML = `<div class="sticker-badge sticker-${escapeHtml(tagType)}"><span class="sticker-text">${escapeHtml(product.tag)}</span></div>`;
            mainFrame.prepend(badgeWrap);
        }
    }

    const mainImg = document.getElementById('galleryMainImg');
    const mainLink = document.getElementById('galleryLightboxLink');
    if (mainImg) {
        const thumb0 = getThumbPathJs(images[0]);
        mainImg.src = images[0];
        if (thumb0 !== images[0]) {
            mainImg.srcset = `${thumb0} 400w, ${images[0]} 900w`;
            mainImg.sizes = '(max-width: 768px) 94vw, 520px';
        } else {
            mainImg.removeAttribute('srcset');
            mainImg.removeAttribute('sizes');
        }
        mainImg.alt = product.name;
    }
    if (mainLink) {
        mainLink.href = images[0];
    }

    const galleryCard = document.querySelector('.detail-gallery-card');
    if (galleryCard) {
        const oldThumbs = document.getElementById('galleryThumbs');
        if (oldThumbs) oldThumbs.remove();
        const hiddenContainer = galleryCard.querySelector('div[aria-hidden="true"]');
        if (hiddenContainer) hiddenContainer.remove();

        if (images.length > 1) {
            const thumbsRow = document.createElement('div');
            thumbsRow.className = 'gallery-thumbs-row';
            thumbsRow.id = 'galleryThumbs';
            thumbsRow.innerHTML = images.map((img, idx) => `
                <button type="button" class="gallery-thumb-btn ${idx === 0 ? 'is-active' : ''}" data-img-src="${escapeHtml(img)}" aria-label="Ürün fotoğrafı ${idx + 1}">
                    <img src="${escapeHtml(getThumbPathJs(img))}" alt="Önizleme ${idx + 1}" width="72" height="72" loading="lazy" decoding="async">
                </button>`).join('');
            galleryCard.appendChild(thumbsRow);

            const hiddenDiv = document.createElement('div');
            hiddenDiv.style.display = 'none';
            hiddenDiv.setAttribute('aria-hidden', 'true');
            hiddenDiv.innerHTML = images.slice(1).map((gImg, idx) =>
                `<a href="${escapeHtml(gImg)}" class="glightbox" data-gallery="product-gallery" aria-label="${escapeHtml(product.name)} - Görsel ${idx + 2}"></a>`
            ).join('');
            galleryCard.appendChild(hiddenDiv);

            thumbsRow.querySelectorAll('.gallery-thumb-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const newSrc = btn.getAttribute('data-img-src');
                    if (newSrc && mainImg && mainImg.getAttribute('src') !== newSrc) {
                        mainImg.style.opacity = '0.35';
                        setTimeout(() => {
                            mainImg.removeAttribute('srcset');
                            mainImg.removeAttribute('sizes');
                            mainImg.setAttribute('src', newSrc);
                            if (mainLink) mainLink.setAttribute('href', newSrc);
                            mainImg.style.opacity = '1';
                        }, 100);
                        thumbsRow.querySelectorAll('.gallery-thumb-btn').forEach(b => b.classList.remove('is-active'));
                        btn.classList.add('is-active');
                    }
                });
            });
        }
    }

    if (typeof GLightbox !== 'undefined') {
        GLightbox({ selector: '.glightbox', touchNavigation: true, loop: true, zoomable: true });
    }

    const catTag = document.querySelector('.detail-category-tag');
    if (catTag) catTag.textContent = product.category || '';
    const titleEl = document.querySelector('.detail-title');
    if (titleEl) titleEl.textContent = product.name;

    if (cfg.showRatings) {
        const score = Number(product.rating_score || 0);
        const revCount = Number(product.review_count || 0);
        const scoreEl = document.querySelector('.detail-rating-score');
        if (scoreEl) scoreEl.textContent = score.toFixed(1);
        const starsEl = document.querySelector('.detail-rating-stars');
        if (starsEl) {
            starsEl.setAttribute('aria-label', score.toFixed(1) + ' / 5');
            let starsHtml = '';
            for (let s = 1; s <= 5; s++) {
                if (score >= s) starsHtml += '<span class="star-filled">★</span>';
                else if (score >= s - 0.5) starsHtml += '<span class="star-half">★</span>';
                else starsHtml += '<span class="star-empty">★</span>';
            }
            starsEl.innerHTML = starsHtml;
        }
        const revLink = document.querySelector('.detail-rating-link');
        if (revLink) revLink.textContent = revCount + ' Değerlendirme';
    }

    const priceBox = document.querySelector('.detail-price-box');
    if (priceBox) {
        const priceStr = cfg.showPrices ? formatTlPrice(product.price) : '';
        if (priceStr) {
            const priceEl = priceBox.querySelector('.detail-price-main');
            if (priceEl) priceEl.textContent = priceStr;
        } else {
            priceBox.remove();
        }
    }

    const stockEl = document.querySelector('.stock-status-text strong');
    if (stockEl) stockEl.textContent = product.stock_status || 'Stokta Var';
    const summaryEl = document.querySelector('.detail-summary-text');
    if (summaryEl) {
        if (product.summary) {
            summaryEl.textContent = product.summary;
            summaryEl.style.display = '';
        } else {
            summaryEl.textContent = '';
            summaryEl.style.display = 'none';
        }
    }

    const waBtn = document.querySelector('.detail-wa-btn');
    if (waBtn) {
        waBtn.href = buildWhatsAppUrl(product.name);
    }

    const specsCard = document.querySelector('.product-specs-card');
    if (specsCard) {
        const iconInfo = '<svg class="specs-title-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>';
        const iconCheckCircle = '<svg class="specs-title-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>';
        const iconCheck = '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>';
        const descHtml = product.description
            ? `<div class="specs-intro-section">
                    <h3 class="specs-card-title">${iconInfo}<span>Ürün Açıklaması ve Detayları</span></h3>
                    <p class="specs-intro-text">${escapeHtml(product.description).replace(/\n/g, '<br>')}</p>
               </div>`
            : '';
        const featList = Array.isArray(product.features) ? product.features : [];
        const featItemsHtml = featList.map(f => `
            <div class="specs-feature-item">
                <span class="specs-feature-icon" aria-hidden="true">${iconCheck}</span>
                <div class="specs-feature-content"><span class="specs-feature-text">${escapeHtml(String(f))}</span></div>
            </div>`).join('');
        const featSection = featList.length > 0
            ? `<div class="specs-features-section">
                   <h3 class="specs-card-title">${iconCheckCircle}<span>Öne Çıkan Ürün Özellikleri</span></h3>
                   <div class="specs-features-grid">${featItemsHtml}</div>
               </div>`
            : (!product.description
                ? `<div class="specs-intro-section" style="border-bottom: none; padding-bottom: 0;">
                       <h3 class="specs-card-title">${iconInfo}<span>Ürün Bilgilendirmesi</span></h3>
                       <p class="specs-intro-text"><strong>${escapeHtml(product.name)}</strong> hakkında güncel stok bilgisi ve kullanım detayları için WhatsApp hattımız üzerinden doğrudan bilgi alabilirsiniz.</p>
                   </div>`
                : '');
        specsCard.innerHTML = `${descHtml}${featSection}`;
    }

    const related = products.filter(p => Number(p.id) !== Number(product.id) && Number(p.category_id) === Number(product.category_id)).slice(0, 4);
    if (related.length < 4) {
        for (const p of products) {
            if (Number(p.id) !== Number(product.id) && !related.some(r => Number(r.id) === Number(p.id))) {
                related.push(p);
                if (related.length >= 4) break;
            }
        }
    }
    const relGrid = document.querySelector('.page-product-detail .section-wrap .product-grid');
    if (relGrid) {
        relGrid.innerHTML = related.map((it, idx) => buildStaticProductCardHtml(it, idx + 4)).join('');
    }
    const relMore = document.querySelector('.page-product-detail .section-wrap .section-more-link');
    if (relMore && product.category_slug) {
        relMore.href = 'products.html?kategori=' + encodeURIComponent(product.category_slug);
    }

    document.querySelectorAll('.actual-review-form, .actual-qa-form').forEach(f => {
        f.addEventListener('submit', (e) => {
            e.preventDefault();
            showStaticPreviewAlert(f.parentElement, 'Önizleme modunda değerlendirme ve soru gönderimi devre dışıdır.');
        });
    });
}
