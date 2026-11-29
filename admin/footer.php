        </div>
    </main>
    <footer style="background:#ffffff;border-top:1px solid #e5e0d8;padding:16px 0;font-size:0.8rem;color:#717a74;margin-top:auto;">
        <div class="container" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
            <span>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?> &bull; Yönetim Paneli</span>
            <span>Designed &amp; Developed by <a href="https://www.linkedin.com/in/yusufodcglu" target="_blank" rel="noopener noreferrer" style="color:var(--color-brand);text-decoration:none;font-weight:600;">Yusuf Ege Odacıoğlu</a></span>
        </div>
    </footer>
    <?php
        $admMainMin = BASE_DIR . '/assets/js/main.min.js';
        $admMainUrl = file_exists($admMainMin) ? asset('js/main.min.js') . '?v=' . filemtime($admMainMin) : asset('js/main.js');
    ?>
    <script src="<?= e($admMainUrl) ?>" defer></script>
    <script>
        (function () {
            var toggle = document.getElementById('adminNavToggle');
            var menu = document.getElementById('adminNavMenu');
            if (!toggle || !menu) return;
            toggle.addEventListener('click', function () {
                var open = menu.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                var svg = toggle.querySelector('svg');
                if (svg) {
                    svg.innerHTML = open
                        ? '<path d="M18 6L6 18M6 6l12 12"/>'
                        : '<path d="M4 6h16M4 12h16M4 18h16"/>';
                }
            });
        })();
    </script>
</body>
</html>

