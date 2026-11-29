document.addEventListener('DOMContentLoaded', function () {
    var page = window.STATIC_ADMIN_PAGE || '';
    var products = Array.isArray(window.STATIC_ADMIN_PRODUCTS) ? window.STATIC_ADMIN_PRODUCTS : [];

    function showNotice(msg, isError) {
        var container = document.querySelector('.admin-body-wrap .container');
        if (!container) return;
        var prev = container.querySelector('.admin-preview-notice');
        if (prev) prev.remove();
        var box = document.createElement('div');
        box.className = (isError ? 'admin-alert-error' : 'admin-alert-success') + ' admin-preview-notice';
        box.textContent = msg;
        var head = container.querySelector('.admin-page-head');
        if (head && head.nextSibling) {
            container.insertBefore(box, head.nextSibling);
        } else {
            container.prepend(box);
        }
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    if (page === 'login') {
        var loginForm = document.querySelector('form');
        if (loginForm) {
            loginForm.addEventListener('submit', function (e) {
                e.preventDefault();
                window.location.href = 'index.html';
            });
        }
        return;
    }

    if (page === 'products') {
        var params = new URLSearchParams(window.location.search);
        var search = (params.get('search') || '').trim();
        var catFilter = parseInt(params.get('category') || '0', 10) || 0;
        var statusFilter = params.get('status') || 'all';

        var searchInp = document.querySelector('.admin-filter-search');
        var catSel = document.querySelector('select[name="category"]');
        var statusSel = document.querySelector('select[name="status"]');
        if (searchInp) searchInp.value = search;
        if (catSel) catSel.value = String(catFilter);
        if (statusSel) statusSel.value = statusFilter;

        var filterActions = document.querySelector('.admin-filter-actions');
        if (filterActions && (search !== '' || catFilter > 0 || statusFilter !== 'all')) {
            if (!filterActions.querySelector('a[href="products.html"]')) {
                var resetLink = document.createElement('a');
                resetLink.href = 'products.html';
                resetLink.className = 'admin-action-btn';
                resetLink.style.padding = '8px 14px';
                resetLink.textContent = 'Sıfırla';
                filterActions.appendChild(resetLink);
            }
        }

        if (search !== '' || catFilter > 0 || statusFilter !== 'all') {
            var rows = Array.from(document.querySelectorAll('.admin-table tbody tr'));
            var term = search.toLowerCase();
            var visibleCount = 0;

            rows.forEach(function (tr) {
                var editLink = tr.querySelector('a[href*="product-edit.php?id="], a[href*="product-edit.html?id="]');
                if (!editLink) return;
                var m = (editLink.getAttribute('href') || '').match(/id=(\d+)/);
                var pid = m ? parseInt(m[1], 10) : 0;
                var p = products.find(function (item) { return Number(item.id) === pid; });
                if (!p) return;

                var ok = true;
                if (term !== '') {
                    var nMatch = (p.name || '').toLowerCase().indexOf(term) !== -1;
                    var cMatch = (p.category_name || '').toLowerCase().indexOf(term) !== -1;
                    if (!nMatch && !cMatch) ok = false;
                }
                if (ok && catFilter > 0 && Number(p.category_id) !== catFilter) ok = false;
                if (ok && statusFilter === 'active' && (!p.is_active || p.is_draft)) ok = false;
                if (ok && statusFilter === 'draft' && !p.is_draft) ok = false;
                if (ok && statusFilter === 'featured' && !p.is_featured) ok = false;
                if (ok && statusFilter === 'no_price' && p.price != null && Number(p.price) > 0) ok = false;

                tr.style.display = ok ? '' : 'none';
                if (ok) visibleCount++;
            });

            if (visibleCount === 0) {
                var tbody = document.querySelector('.admin-table tbody');
                if (tbody) {
                    var emptyTr = document.createElement('tr');
                    emptyTr.className = 'admin-empty-row';
                    emptyTr.innerHTML = '<td colspan="7" style="text-align:center;padding:36px;color:var(--color-text-muted);">Arama kriterlerine uygun ürün bulunamadı.</td>';
                    tbody.appendChild(emptyTr);
                }
            }
        }

        document.querySelectorAll('a[href*="action="]').forEach(function (a) {
            a.removeAttribute('onclick');
            a.addEventListener('click', function (e) {
                e.preventDefault();
                showNotice('Önizleme modunda ürün durumu değiştirme ve silme işlemleri devre dışıdır.');
            });
        });
        return;
    }

    if (page === 'product-edit') {
        var paramsEdit = new URLSearchParams(window.location.search);
        var idEdit = parseInt(paramsEdit.get('id') || '0', 10) || 0;
        var form = document.querySelector('form.admin-card');

        if (idEdit > 0) {
            var prod = products.find(function (item) { return Number(item.id) === idEdit; });
            if (prod && form) {
                var h1 = document.querySelector('.admin-page-title');
                var sub = document.querySelector('.admin-page-sub');
                var submitBtn = form.querySelector('button[type="submit"]');
                if (h1) h1.textContent = 'Ürün Düzenle';
                if (sub) sub.textContent = 'ID #' + prod.id + ' nolu ürünü düzenliyorsunuz.';
                if (submitBtn) submitBtn.textContent = 'Değişiklikleri Kaydet';
                document.title = 'Ürün Düzenle: ' + prod.name + ' | Yönetim Paneli';

                var setVal = function (sel, val) {
                    var el = form.querySelector(sel);
                    if (el) el.value = val != null ? String(val) : '';
                };
                var setChk = function (sel, flag) {
                    var el = form.querySelector(sel);
                    if (el) el.checked = Boolean(flag);
                };

                setVal('input[name="name"]', prod.name);
                setVal('select[name="category_id"]', prod.category_id);
                setVal('input[name="slug"]', prod.slug);
                setVal('input[name="price"]', (prod.price != null && Number(prod.price) > 0) ? prod.price : '');
                setVal('input[name="source_price"]', (prod.source_price != null && Number(prod.source_price) > 0) ? prod.source_price : '');
                setVal('textarea[name="summary"]', prod.summary);
                setVal('textarea[name="description"]', prod.description);
                setVal('input[name="source_url"]', prod.source_url || '');
                setVal('select[name="stock_status"]', prod.stock_status || 'in_stock');

                setChk('input[name="is_active"]', prod.is_active);
                setChk('input[name="is_draft"]', prod.is_draft);
                setChk('input[name="is_featured"]', prod.is_featured);
                setChk('input[name="is_best_seller"]', prod.is_best_seller);

                var imgPath = (prod.image_url || 'assets/images/logo.jpg').replace(/^\/+/, '');
                var previewImg = form.querySelector('img');
                if (previewImg) previewImg.src = '../' + imgPath;
                var imgSel = form.querySelector('select[name="image_url"]');
                if (imgSel) {
                    var hasOpt = Array.from(imgSel.options).some(function (o) { return o.value === imgPath; });
                    if (hasOpt) {
                        imgSel.value = imgPath;
                        setVal('input[name="custom_image_url"]', '');
                    } else {
                        setVal('input[name="custom_image_url"]', imgPath);
                    }
                }
            }
        }

        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                showNotice('Önizleme modunda ürün ekleme ve düzenleme devre dışıdır.');
            });
        }
        return;
    }

    if (page === 'import') {
        document.querySelectorAll('form').forEach(function (f) {
            f.addEventListener('submit', function (e) {
                e.preventDefault();
                showNotice('Önizleme modunda taslak ekleme ve onaylama devre dışıdır.');
            });
        });
    }
});
