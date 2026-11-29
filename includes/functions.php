<?php
if (!defined('APP_INIT')) {
    exit('Doğrudan erişim engellendi.');
}

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function buildWhatsAppLink(string $productName = '', ?string $productUrl = null, ?string $phone = null): string {
    $targetPhone = $phone ?: (defined('WHATSAPP_PHONE') ? WHATSAPP_PHONE : '905301783454');
    $cleanPhone = preg_replace('/[^0-9]/', '', $targetPhone);

    if (!empty($productName)) {
        $message = 'Merhaba, Sinemle Pratik Yaşam web sitenizde bulunan ' . $productName . ' hakkında bilgi almak istiyorum.';
        if (!empty($productUrl)) {
            $message .= "\nÜrün bağlantısı: " . $productUrl;
        }
        return 'https://wa.me/' . $cleanPhone . '?text=' . rawurlencode($message);
    }

    return 'https://wa.me/' . $cleanPhone;
}

function getCategoryBySlug(string $slug): ?array {
    $categories = getCatalogCategories();
    foreach ($categories as $cat) {
        if (
            $cat['slug'] === $slug ||
            ($cat['legacy_slug'] ?? '') === $slug ||
            slugify($cat['name']) === $slug ||
            slugify($cat['full_name'] ?? '') === $slug
        ) {
            return $cat;
        }
    }
    return null;
}

function getCategoryDescendantIds(int $categoryId, ?array $categories = null): array {
    $categories = $categories ?? getCatalogCategories();
    $childrenByParent = [];
    foreach ($categories as $cat) {
        $pid = isset($cat['parent_id']) && $cat['parent_id'] !== null ? (int)$cat['parent_id'] : 0;
        $childrenByParent[$pid][] = (int)$cat['id'];
    }

    $ids = [];
    $stack = [$categoryId];
    $visited = [];
    while (!empty($stack)) {
        $cid = array_pop($stack);
        if (isset($visited[$cid])) {
            continue;
        }
        $visited[$cid] = true;
        $ids[] = $cid;
        foreach ($childrenByParent[$cid] ?? [] as $childId) {
            if (!isset($visited[$childId])) {
                $stack[] = $childId;
            }
        }
    }
    return $ids;
}

function filterProductsByCategoryHierarchy(array $products, int $categoryId, ?array $categories = null): array {
    $allowedIds = array_flip(getCategoryDescendantIds($categoryId, $categories));
    return array_values(array_filter($products, static function (array $p) use ($allowedIds): bool {
        return isset($allowedIds[(int)($p['category_id'] ?? 0)]);
    }));
}

function asset(string $path): string {
    $cleanPath = ltrim($path, '/');
    if (str_starts_with($cleanPath, 'assets/')) {
        $cleanPath = substr($cleanPath, 7);
        return BASE_URL . '/assets/' . $cleanPath;
    }
    if (str_starts_with($cleanPath, 'uploads/')) {
        return BASE_URL . '/' . $cleanPath;
    }
    return BASE_URL . '/assets/' . $cleanPath;
}

function strLimit(string $text, int $limit = 80, string $end = '...'): string {
    $len = function_exists('mb_strlen') ? mb_strlen($text, 'UTF-8') : strlen($text);
    if ($len <= $limit) {
        return $text;
    }
    return (function_exists('mb_substr') ? mb_substr($text, 0, $limit, 'UTF-8') : substr($text, 0, $limit)) . $end;
}

function slugify(string $text): string {
    $find = ['Ç', 'Ş', 'Ğ', 'Ü', 'İ', 'I', 'Ö', 'ç', 'ş', 'ğ', 'ü', 'ı', 'ö'];
    $replace = ['c', 's', 'g', 'u', 'i', 'i', 'o', 'c', 's', 'g', 'u', 'i', 'o'];
    $text = str_replace($find, $replace, $text);
    $text = function_exists('mb_strtolower') ? mb_strtolower($text, 'UTF-8') : strtolower($text);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', trim($text));
    return $text ?: 'urun';
}

function normalizeTurkishSearch(?string $str): string {
    if ($str === null || $str === '') {
        return '';
    }
    $find = ['Ç', 'Ş', 'Ğ', 'Ü', 'İ', 'I', 'Ö', 'ç', 'ş', 'ğ', 'ü', 'ı', 'ö', 'Â', 'â', 'Î', 'î', 'Û', 'û'];
    $replace = ['c', 's', 'g', 'u', 'i', 'i', 'o', 'c', 's', 'g', 'u', 'i', 'o', 'a', 'a', 'i', 'i', 'u', 'u'];
    $norm = str_replace($find, $replace, $str);
    $norm = function_exists('mb_strtolower') ? mb_strtolower($norm, 'UTF-8') : strtolower($norm);
    return preg_replace('/\s+/u', ' ', trim($norm));
}

function getProductById(int $id): ?array {
    $products = getCatalogProducts();
    foreach ($products as $p) {
        if ((int)$p['id'] === $id) {
            return enrichProductDetails($p);
        }
    }
    return null;
}

function getProductBySlug(string $slug): ?array {
    $products = getCatalogProducts();
    foreach ($products as $p) {
        if ($p['slug'] === $slug) {
            return enrichProductDetails($p);
        }
    }
    return null;
}

function enrichProductDetails(array $product): array {
    if (empty($product['gallery_images'])) {
        $product['gallery_images'] = !empty($product['images']) ? $product['images'] : [$product['image']];
    }

    if (!isset($product['features']) || !is_array($product['features'])) {
        $product['features'] = [];
    }

    if (!isset($product['full_description'])) {
        $product['full_description'] = $product['description'] ?? '';
    }

    return $product;
}

function getProductDefaultAdvantages(int $id): array {
    $advMap = [
        1 => [
            ['title' => 'Vakumlu Hava Sızdırmaz Kapak', 'desc' => 'Doğal bambu kapaktaki gıda uyumlu silikon conta gıdaları nem ve bayatlamaya karşı tam korur.'],
            ['title' => 'Isıya Dayanıklı Borosilikat Cam', 'desc' => '-20°C ile +150°C arası ısı şoklarına dayanıklı cam gövde koku ve leke tutmaz, makinede yıkanabilir.'],
            ['title' => '4 Farklı Modüler Hacim', 'desc' => '450 ml, 750 ml, 1100 ml ve 1600 ml boyları ile tuzdan spagettiye tüm kuru gıdalara tam uyum sağlar.'],
            ['title' => 'Şeffaf Düzen ve Ferahlık', 'desc' => 'Kiler ve dolap raflarında karmaşayı önler, içindekileri kapağı açmadan net görmenizi sağlar.']
        ],
        2 => [
            ['title' => '360° Sessiz Rulmanlı Dönüş', 'desc' => 'Pürüzsüz dönen bilyalı rulman tablası ile dolabın en arkasındaki kavanoz ve baharatlara tek hareketle ulaşın.'],
            ['title' => 'Elektrostatik Fırın Boyalı Çelik', 'desc' => 'Nem ve buhara karşı paslanmaz elektrostatik kaplama; yağ lekesi tutmaz, nemli bezle kolayca silinir.'],
            ['title' => 'Yüksek Kenar Emniyet Bariyeri', 'desc' => 'Her iki katın 5 cm yüksekliğindeki çelik kenarlıkları hızlı dönüşlerde bile eşyaların düşmesini engeller.'],
            ['title' => 'Kaymaz Koruyucu Taban Pedleri', 'desc' => 'Yüzeyleri çizmeyen silikon alt pedler, dönüş esnasında standın tezgâh üzerinde sabit kalmasını sağlar.']
        ],
        3 => [
            ['title' => 'Raylı Çekilebilir Alt Hazne', 'desc' => 'Alt sepet ray üzerinde öne kayarak lavabo altındaki derin dolaplarda arkadaki deterjanlara eğilmeden erişim sağlar.'],
            ['title' => 'Gider Borusu Baypas Tasarımı', 'desc' => 'Modüler U formundaki gövdesi lavabo gider borusunun etrafında yer kaybı olmadan dikey depolama alanı yaratır.'],
            ['title' => 'Neme ve Paslanmaya Tam Direnç', 'desc' => 'Banyo ve mutfak altı nemli ortamlara dayanıklı ağır hizmet tipi karbon çelik borular ve sağlam ABS hazneler.'],
            ['title' => 'Aletsiz 2 Dakikada Hızlı Kurulum', 'desc' => 'Vida, matkap veya alet gerektirmez. Geçmeli kilit parçaları el ile kolayca monte edilerek anında hazır olur.']
        ],
        4 => [
            ['title' => 'Kademesiz Ayarlanabilir Çift Kanat', 'desc' => '33 cm ile 52 cm arasında ihtiyacınıza göre açılarak dar veya geniş tüm mutfak çekmecelerine tam oturur.'],
            ['title' => '%100 Doğal Masif Bambu', 'desc' => 'Plastik ve kimyasal içermeyen, neme ve çatlamaya dirençli fırınlanmış masif doğal bambu malzeme.'],
            ['title' => '9 Bölmeye Kadar Organize Düzen', 'desc' => 'Kapalıyken 7, açıkken 9 geniş bölmeli kullanım ile çatal, kaşık, bıçak ve servis gereçlerini ayırır.'],
            ['title' => 'Organik Cilalı Hijyenik Yüzey', 'desc' => 'Gıda ile temasa uygun organik yağ ile cilalanmıştır, darbeye dayanıklıdır ve nemli bezle silinerek temizlenir.']
        ],
        5 => [
            ['title' => 'Kesme Tahtası Kapak', 'desc' => 'Doğal masif ahşap kapak aynı zamanda ekmek dilimleme tahtası olarak çift fonksiyon sunar.'],
            ['title' => 'Hava Sirkülasyon Kanalları', 'desc' => 'Kutunun arka gövdesindeki özel hava delikleri ekmeklerin küflenmeden taze kalmasını sağlar.'],
            ['title' => 'Geniş İç Hacim', 'desc' => 'Aynı anda 2-3 adet somun ekmek veya unlu mamulü sığdırabilecek ferah iç alan sunar.'],
            ['title' => 'Leke Tutmayan Çelik Gövde', 'desc' => 'Mat fırın boyalı çelik gövde mutfak tezgâhında parmak izi ve leke tutmaz.']
        ],
        6 => [
            ['title' => '230°C Isıya Dayanıklı Gıda Silikonu', 'desc' => 'Yüksek sıcaklıkta erimez, koku yapmaz ve BPA içermeyen %100 saf gıda silikonundan üretilmiştir.'],
            ['title' => 'Doğal Masif Kayın Saplar', 'desc' => 'Isı iletkenliğini engelleyen ergonomik doğal kayın ahşap saplar elde hafif ve dengeli tutuş sağlar.'],
            ['title' => 'Çizilmez Tava ve Tencere Koruması', 'desc' => 'Teflon, granit ve döküm tencerelerin yüzeyini kesinlikle çizmez, tencere ömrünü uzatır.'],
            ['title' => '8 Parça Eksiksiz Mutfak Seti', 'desc' => 'Kepçe, spatula, maşa, çırpıcı ve servis kaşıkları ile mutfakta ihtiyaç duyulan tüm araçları tamamlar.']
        ],
        7 => [
            ['title' => 'Nefes Alan Doğal Keten Dokuma', 'desc' => 'Hava geçirgen kumaşı sayesinde dolap içinde çorap ve iç giyim eşyalarının kokusuz ve havadar kalmasını sağlar.'],
            ['title' => 'Petek Bölmeli İntizam', 'desc' => 'Eşyaların birbirine karışmasını engeller, sabahları aradığınız parçayı saniyeler içinde bulmanızı sağlar.'],
            ['title' => 'Katlanabilir Pratik Yapı', 'desc' => 'Kullanılmadığında fermuarlı alt tabanı açılarak düz hale gelir ve yer kaplamadan saklanabilir.'],
            ['title' => 'Yıkanabilir Destekli Taban', 'desc' => 'Kırılmayan esnek iç çıtaları sayesinde formunu kaybetmez ve elde kolayca yıkanabilir.']
        ],
        8 => [
            ['title' => 'Çift Hazneli Yıkama ve Kurulama', 'desc' => 'Temizleme ve sıkma hazneleri suyu ayırır; bezi el değmeden tek hareketle yıkayıp sıkar.'],
            ['title' => '360° Dönen Ekstra İnce Başlık', 'desc' => 'Koltuk, yatak ve dolap altı gibi alçak alanlara başlığı eğerek rahatça girer.'],
            ['title' => 'Yüksek Emiş Güçlü Mikrofiber', 'desc' => 'Toz, kıl ve saçları mıknatıs gibi çeker; parke, fayans ve mermerde iz ve leke bırakmaz.'],
            ['title' => '2 Adet Çamaşır Makinesinde Yıkanabilir Bez', 'desc' => 'Yüzlerce kez yıkanabilen cırt cırtlı yedek bezleri ile uzun ömürlü kullanım sunar.']
        ],
        9 => [
            ['title' => 'Hava Supaplı Damlatmaz Akış Ağzı', 'desc' => 'Yağın kesintisiz ve damlamadan akmasını sağlayan özel paslanmaz kapak sistemi.'],
            ['title' => 'Tezgâh Lekesini Önleyen Bambu Altlık', 'desc' => 'Şişelerin altını kuru tutan doğal bambu stant, tezgâhınızda yağ halkası oluşmasını engeller.'],
            ['title' => '500 ml Şeffaf Kaliteli Cam', 'desc' => 'Gövdesi sayesinde kalan yağ miktarını kolayca takip edersiniz.'],
            ['title' => 'Hava Geçirmez Silikon Conta', 'desc' => 'Zeytinyağı ve sirkenin hava ile temasını keserek aromasını ve tazeliğini uzun süre korur.']
        ],
        10 => [
            ['title' => 'Güçlü 3M Bant ile Delmeden Montaj', 'desc' => 'Fayans ve dolap yüzeylerini delmeden sağlam tutuş sağlar; istenirse vidalı montaj da yapılabilir.'],
            ['title' => 'Elektrostatik Mat Siyah Paslanmaz Çelik', 'desc' => 'Su sıçramalarına ve neme dayanıklı kaplama ile banyo ve mutfaklarda uzun yıllar kararmaz.'],
            ['title' => 'Standart Havlu Rulolarına Uyumlu', 'desc' => 'Klasik veya jumbo boy kağıt havlu rulolarını tek elle rahatça koparmanıza imkan tanır.'],
            ['title' => 'Yatay veya Dikey Montaj İmkânı', 'desc' => 'Dolap kapağı altına yatay veya duvar kenarına dikey olarak ihtiyaca göre takılabilir.']
        ],
        11 => [
            ['title' => 'Şeffaf Toz Geçirmez 6 Bölme', 'desc' => 'Çantalarınızı tozdan ve deformasyondan korurken dolap içinde hepsini tek bakışta görmenizi sağlar.'],
            ['title' => '360° Dönen Krom Çelik Askı', 'desc' => 'Her yöne dönen kancası ile standart elbise askılığına kolayca asılır ve çevrilerek incelenir.'],
            ['title' => 'Dolap İçi Alan Tasarrufu', 'desc' => 'Tek bir askılık yerinde 6 adet çantayı dikey depolayarak raf alanını ferahlatır.'],
            ['title' => 'Katlanabilir ve Hafif Tasarım', 'desc' => 'Kullanılmadığında katlanarak düzleşir, seyahatlerde veya mevsim geçişlerinde kolayca kaldırılır.']
        ],
        12 => [
            ['title' => 'Yangına Dirençli Güvenli ABS Gövde', 'desc' => 'Priz ve adaptörlerin ısınmasına karşı dayanıklı alev geciktirici gövde malzemesi.'],
            ['title' => 'Telefon ve Tablet Yuvalı Ahşap Kapak', 'desc' => 'Üst kapağındaki oluklu kanallar şarj esnasında cihazlarınızı güvenle dik tutar.'],
            ['title' => 'Çift Yönlü Kablo Çıkış Kanalları', 'desc' => 'Her iki uçtaki havalandırmalı kablo yuvaları kabloların bükülmeden düzenli çıkışını sağlar.'],
            ['title' => 'Çocuk ve Evcil Hayvan Koruması', 'desc' => 'Açıkta duran elektrik kablolarını ve çoklu prizleri kutu içine alarak olası kazaları önler.']
        ]
    ];

    return $advMap[$id] ?? [
        ['title' => '1. Sınıf Kalite Malzeme', 'desc' => 'Dayanıklılık testlerinden geçirilmiş uzun ömürlü yapı.'],
        ['title' => 'Pratik ve Fonksiyonel Tasarım', 'desc' => 'Ev ve mutfak alanlarında maksimum alan tasarrufu ve intizam.'],
        ['title' => 'Özenli Kontrol ve Sevkiyat', 'desc' => 'Kendi depomuzdan tek tek incelenerek hazırlanan güvenli gönderim.'],
        ['title' => 'WhatsApp Canlı Destek', 'desc' => 'Sipariş öncesi ve sonrasında doğrudan birebir iletişim garantisi.']
    ];
}

function getProductDefaultFeatures(int $id): array {
    $specsMap = [
        1 => [
            'Materyal' => 'Isıya Dayanıklı Borosilikat Cam & Doğal Masif Bambu',
            'Set İçeriği' => '4 Adet Cam Saklama Kavanozu',
            'Kapak Özelliği' => 'Hava Sızdırmaz Gıda Uyumlu Silikon Conta',
            'Kullanım Alanı' => 'Kuru bakliyat, kahve, çay, makarna ve kuruyemiş saklama',
            'Temizlik & Bakım' => 'Cam gövde bulaşık makinesinde, kapaklar nemli bezle temizlenir',
            'Teslimat' => 'Kırılmaya karşı özel hava yastıklı straforlu kutu ile gönderim'
        ],
        2 => [
            'Materyal' => 'Elektrostatik Mat Siyah Karbon Çelik & Kaymaz Taban Pedi',
            'Mekanizma' => '360° Sessiz Bilyalı Rulman Dönüş Sistemi',
            'Taşıma Kapasitesi' => 'Dengeli çift katlı taşıma kapasitesi',
            'Kullanım Alanı' => 'Tezgâh üstü baharatlık, sosluk veya banyo kozmetik toparlayıcı',
            'Temizlik' => 'Nemli bezle kolayca silinebilir, paslanmaz fırın boyalı'
        ],
        3 => [
            'Materyal' => 'Ağır Hizmet Tipi Paslanmaz Çelik Boru & ABS Kayar Hazneler',
            'Mekanizma' => 'Çekilebilir Raylı Alt Çekmece & 4 Adet Asılabilir Yan Kanca',
            'Kurulum' => 'Alet gerektirmeyen pratik geçmeli kilit mekanizması',
            'Kullanım Alanı' => 'Mutfak lavabo altı deterjanlık veya banyo dolap içi düzenleyici',
            'Avantaj' => 'Gider borusunun etrafında alan kaybı olmadan maksimum dikey depolama'
        ],
        4 => [
            'Materyal' => '%100 Doğal Masif Bambu (Nem ve Çatlamaya Dayanıklı)',
            'Bölme Sayısı' => 'Fonksiyonel çok bölmeli kullanım',
            'Kullanım Alanı' => 'Çekmece içi çatal, kaşık ve servis gereçleri düzenleme',
            'Temizlik' => 'Gıda ile temasa uygun organik yağ ile cilalanmıştır, nemli bezle silinir'
        ]
    ];
    
    return $specsMap[$id] ?? [
        'Materyal' => '1. Sınıf Kalite Dayanıklı Malzeme & Özenli İşçilik',
        'Kullanım Amacı' => 'Ev ve Mutfak Alanlarında Pratik Düzen Sağlama',
        'Stok Durumu' => 'Stoklarımızda Mevcut, Özenle Kontrol Edilir',
        'Sipariş & Bilgi' => 'WhatsApp üzerinden doğrudan birebir iletişim'
    ];
}

function getProductDefaultDescription(array $product): string {
    return 'Evinizde ve mutfağınızda alan tasarrufu sağlayan, fonksiyonelliği şık bir tasarımla buluşturan özenle seçilmiş ürünlerimizdendir. Günlük kullanım koşullarında dayanıklılık testinden geçirilmiş olup, raflarınızdaki karmaşayı ortadan kaldırarak düzenli ve ferah bir yaşam alanı sunar. Bütün ürünler bizzat incelenmekte ve özenli koruyucu ambalajla paketlenmektedir.';
}

function getRelatedProducts(int $categoryId, int $currentProductId, int $limit = 4): array {
    $products = getCatalogProducts();
    $related = [];
    foreach ($products as $p) {
        if ((int)$p['id'] !== $currentProductId && (int)$p['category_id'] === $categoryId) {
            $related[] = $p;
            if (count($related) >= $limit) {
                break;
            }
        }
    }
    if (count($related) < $limit) {
        foreach ($products as $p) {
            if ((int)$p['id'] !== $currentProductId && !in_array($p['id'], array_column($related, 'id'))) {
                $related[] = $p;
                if (count($related) >= $limit) {
                    break;
                }
            }
        }
    }
    return $related;
}

function formatPrice(float|int|string|null $price): string {
    if (defined('SHOW_PRICES') && !SHOW_PRICES) {
        return '';
    }
    if ($price === null || $price === '') {
        return '';
    }
    $num = (float)$price;
    if ($num <= 0) {
        return '';
    }
    return number_format($num, 0, ',', '.') . ' TL';
}

function uiIcon(string $name, string $class = '', string $style = ''): string {
    $cls = $class !== '' ? ' class="' . e($class) . '"' : '';
    $sty = $style !== '' ? ' style="' . e($style) . '"' : '';
    $paths = [
        'menu'           => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'truck'          => '<path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>',
        'shield-check'   => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
        'tag'            => '<path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/>',
        'check-circle'   => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
        'sparkles'       => '<path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/>',
        'message-circle' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
        'zoom-in'        => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/>',
        'list'           => '<line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>',
        'star'           => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
        'help-circle'    => '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
        'info'           => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>',
        'check'          => '<polyline points="20 6 9 17 4 12"/>',
        'phone'          => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'mail'           => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
    ];
    $inner = $paths[$name] ?? '';
    return '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"' . $cls . $sty . '>' . $inner . '</svg>';
}

function getProductThumbRelPath(string $imageRel): string {
    $norm = ltrim(str_replace('\\', '/', $imageRel), '/');
    if (str_starts_with($norm, 'uploads/products/') && !str_contains($norm, '/thumbs/')) {
        $base = pathinfo($norm, PATHINFO_FILENAME);
        $thumbRel = 'uploads/products/thumbs/' . $base . '.webp';
        if (defined('BASE_DIR') && file_exists(BASE_DIR . '/' . $thumbRel)) {
            return $thumbRel;
        }
    }
    return $norm;
}

function getProductResponsiveImgAttrs(string $imageRel, string $sizes = '(max-width: 640px) 46vw, (max-width: 1024px) 30vw, 275px'): array {
    $fullRel = ltrim(str_replace('\\', '/', $imageRel), '/');
    $thumbRel = getProductThumbRelPath($fullRel);
    $src = asset($thumbRel);
    $srcset = '';
    if ($thumbRel !== $fullRel) {
        $srcset = asset($thumbRel) . ' 400w, ' . asset($fullRel) . ' 900w';
    }
    return ['src' => $src, 'srcset' => $srcset, 'sizes' => $srcset !== '' ? $sizes : ''];
}

function convertUploadedProductImageToWebp(string $tmpFile, string $baseSlug, string $uploadDir): ?string {
    $slugPart = $baseSlug !== '' ? preg_replace('/[^a-z0-9\-]/', '', $baseSlug) : 'product';
    if ($slugPart === '') $slugPart = 'product';
    $filenameBase = $slugPart . '_' . time() . '_' . bin2hex(random_bytes(3));
    $destFull = rtrim($uploadDir, '/\\') . '/' . $filenameBase . '.webp';
    $thumbDir = rtrim($uploadDir, '/\\') . '/thumbs';
    if (!is_dir($thumbDir)) {
        @mkdir($thumbDir, 0755, true);
    }
    $destThumb = $thumbDir . '/' . $filenameBase . '.webp';

    if (extension_loaded('gd') && function_exists('imagewebp')) {
        $bytes = @file_get_contents($tmpFile);
        $gd = $bytes ? @imagecreatefromstring($bytes) : false;
        if ($gd) {
            $saveResized = static function ($srcImg, string $outPath, int $maxDim, int $q): bool {
                $w = imagesx($srcImg);
                $h = imagesy($srcImg);
                if ($w <= 0 || $h <= 0) return false;
                $scale = min(1.0, $maxDim / max($w, $h));
                $nw = max(1, (int)round($w * $scale));
                $nh = max(1, (int)round($h * $scale));
                $canvas = imagecreatetruecolor($nw, $nh);
                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);
                $tr = imagecolorallocatealpha($canvas, 255, 255, 255, 127);
                imagefilledrectangle($canvas, 0, 0, $nw, $nh, $tr);
                imagecopyresampled($canvas, $srcImg, 0, 0, 0, 0, $nw, $nh, $w, $h);
                $ok = @imagewebp($canvas, $outPath, $q);
                imagedestroy($canvas);
                return $ok;
            };
            $okFull = $saveResized($gd, $destFull, 900, 85);
            if ($okFull) {
                $saveResized($gd, $destThumb, 400, 84);
                imagedestroy($gd);
                return 'uploads/products/' . $filenameBase . '.webp';
            }
            imagedestroy($gd);
        }
    }
    return null;
}

function renderProductCard(array $item, bool $isLcpPriority = false, bool $isAboveFold = false): string {
    $id = (int)($item['id'] ?? 0);
    $name = e($item['name'] ?? '');
    $price = (defined('SHOW_PRICES') && !SHOW_PRICES) ? '' : formatPrice($item['price'] ?? null);
    $rawImage = (string)($item['image'] ?? 'images/no-image-product.svg');
    $imgAttrs = getProductResponsiveImgAttrs($rawImage);
    $tag = e($item['tag'] ?? '');
    $tagType = e($item['tag_type'] ?? 'featured');
    $productUrl = 'product-detail.php?id=' . $id;

    $badgeHtml = '';
    if (defined('SHOW_PRODUCT_BADGES') && SHOW_PRODUCT_BADGES && !empty($tag)) {
        $tagType = ($tag === 'Çok Satan') ? 'best-seller' : (($tag === 'Yeni' || $tag === 'Yeni Eklenen') ? 'new' : 'featured');
        $badgeHtml = '<div class="product-badge-wrap"><div class="sticker-badge sticker-' . $tagType . '"><span class="sticker-text">' . $tag . '</span></div></div>';
    }

    $priceHtml = !empty($price)
        ? '<div class="product-price-row"><span class="product-price">' . $price . '</span></div>'
        : '';

    $loadingAttr = ($isLcpPriority || $isAboveFold) ? 'eager' : 'lazy';
    $fetchAttr = $isLcpPriority ? ' fetchpriority="high"' : '';
    $srcsetAttr = $imgAttrs['srcset'] !== '' ? ' srcset="' . $imgAttrs['srcset'] . '" sizes="' . $imgAttrs['sizes'] . '"' : '';

    return '
    <article class="product-card">
        <div class="product-img-box">
            ' . $badgeHtml . '
            <a href="' . $productUrl . '" class="product-img-link" aria-label="' . $name . '">
                <img src="' . $imgAttrs['src'] . '"' . $srcsetAttr . ' alt="' . $name . '" width="400" height="400" loading="' . $loadingAttr . '" decoding="async"' . $fetchAttr . '>
            </a>
        </div>
        <div class="product-content">
            <h3 class="product-name">
                <a href="' . $productUrl . '">' . $name . '</a>
            </h3>
            ' . $priceHtml . '
        </div>
    </article>';
}

function getCatalogCategories(bool $forceRefresh = false): array {
    static $cats = null;
    if ($forceRefresh) {
        $cats = null;
    }
    if ($cats !== null) {
        return $cats;
    }

    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->query("
                SELECT c.id, c.parent_id, c.name, c.slug, c.image_path, c.display_order
                FROM categories c
                WHERE c.is_active = 1
                ORDER BY c.display_order ASC, c.id ASC
            ");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if (!empty($rows)) {
                $directCounts = [];
                try {
                    $pRows = $db->query("SELECT category_id FROM products WHERE is_published = 1 AND is_draft = 0")->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($pRows as $pr) {
                        $cid = (int)$pr['category_id'];
                        $directCounts[$cid] = ($directCounts[$cid] ?? 0) + 1;
                    }
                } catch (Exception $e) {}

                $cats = array_map(function ($r) use ($directCounts) {
                    $cid = (int)$r['id'];
                    return [
                        'id' => $cid,
                        'parent_id' => isset($r['parent_id']) && $r['parent_id'] !== null ? (int)$r['parent_id'] : null,
                        'name' => $r['name'],
                        'full_name' => $r['name'],
                        'slug' => $r['slug'],
                        'image' => $r['image_path'],
                        'product_count' => $directCounts[$cid] ?? 0,
                    ];
                }, $rows);

                foreach ($cats as $idx => $cat) {
                    $descIds = getCategoryDescendantIds($cat['id'], $cats);
                    $sum = 0;
                    foreach ($descIds as $did) {
                        $sum += ($directCounts[$did] ?? 0);
                    }
                    $cats[$idx]['product_count'] = $sum;
                }

                return $cats;
            }
        } catch (Exception $e) {}
    }

    $cats = [
        ['id' => 1, 'parent_id' => null, 'name' => 'Mutfak & Saklama', 'full_name' => 'Mutfak & Saklama', 'slug' => 'mutfak-saklama', 'image' => 'images/categories/category-mutfak.svg', 'product_count' => 14],
        ['id' => 2, 'parent_id' => null, 'name' => 'Dolap & Çekmece', 'full_name' => 'Dolap & Çekmece', 'slug' => 'dolap-cekmece', 'image' => 'images/categories/category-dolap.svg', 'product_count' => 1],
        ['id' => 3, 'parent_id' => null, 'name' => 'Banyo & Temizlik', 'full_name' => 'Banyo & Temizlik', 'slug' => 'banyo-temizlik', 'image' => 'images/categories/category-banyo.svg', 'product_count' => 4],
        ['id' => 4, 'parent_id' => null, 'name' => 'Günlük Yaşam', 'full_name' => 'Günlük Yaşam', 'slug' => 'gunluk-yasam', 'image' => 'images/categories/category-yasam.svg', 'product_count' => 3]
    ];
    return $cats;
}

function getCatalogProducts(bool $forceRefresh = false): array {
    static $cached = null;
    if ($forceRefresh) {
        $cached = null;
    }
    if ($cached !== null) {
        return $cached;
    }

    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->query("
                SELECT p.id, p.category_id, p.name, p.slug, p.summary, p.description,
                       p.features, p.primary_image, p.price, p.stock_status,
                       p.is_featured, p.is_best_seller, p.is_new, p.is_published, p.is_draft, p.display_order,
                       c.name AS category_name, c.slug AS category_slug, c.parent_id AS category_parent_id
                FROM products p
                JOIN categories c ON p.category_id = c.id
                WHERE p.is_published = 1 AND p.is_draft = 0
                ORDER BY p.display_order ASC, p.id ASC
            ");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if (!empty($rows)) {
                $imagesByProduct = [];
                try {
                    $imgRows = $db->query("
                        SELECT product_id, image_path
                        FROM product_images
                        ORDER BY product_id ASC, is_primary DESC, display_order ASC, id ASC
                    ")->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($imgRows as $ir) {
                        $pid = (int)$ir['product_id'];
                        $path = trim((string)($ir['image_path'] ?? ''));
                        if ($path !== '' && !in_array($path, $imagesByProduct[$pid] ?? [], true)) {
                            $imagesByProduct[$pid][] = $path;
                        }
                    }
                } catch (Exception $e) {}

                $cached = array_map(function ($r) use ($imagesByProduct) {
                    $pid = (int)$r['id'];
                    $primary = trim((string)($r['primary_image'] ?? ''));
                    if ($primary === '') {
                        $primary = 'images/no-image-product.svg';
                    }
                    $allImages = $imagesByProduct[$pid] ?? [$primary];
                    if (!in_array($primary, $allImages, true)) {
                        array_unshift($allImages, $primary);
                    }

                    $features = [];
                    if (!empty($r['features'])) {
                        $decoded = json_decode($r['features'], true);
                        if (is_array($decoded)) {
                            $features = $decoded;
                        } else {
                            $features = array_values(array_filter(array_map('trim', explode("\n", $r['features']))));
                        }
                    }

                    $priceVal = ($r['price'] !== null && (float)$r['price'] > 0) ? (float)$r['price'] : null;

                    return [
                        'id' => $pid,
                        'category_id' => (int)$r['category_id'],
                        'category_parent_id' => isset($r['category_parent_id']) && $r['category_parent_id'] !== null ? (int)$r['category_parent_id'] : null,
                        'category_name' => $r['category_name'],
                        'category_slug' => $r['category_slug'],
                        'name' => $r['name'],
                        'slug' => $r['slug'],
                        'price' => $priceVal,
                        'image' => $primary,
                        'images' => $allImages,
                        'gallery_images' => $allImages,
                        'summary' => (string)($r['summary'] ?? ''),
                        'description' => (string)($r['description'] ?? ''),
                        'full_description' => (string)($r['description'] ?? ''),
                        'features' => $features,
                        'stock_status' => ($r['stock_status'] === 'in_stock' ? 'Stokta Var' : ($r['stock_status'] === 'limited' ? 'Sınırlı Stok' : 'Tükendi')),
                        'is_featured' => (bool)$r['is_featured'],
                        'is_best_seller' => (bool)$r['is_best_seller'],
                        'is_new' => (bool)$r['is_new'],
                        'tag' => $r['is_best_seller'] ? 'Çok Satan' : (!empty($r['is_new']) ? 'Yeni Eklenen' : ($r['is_featured'] ? 'Öne Çıkan' : '')),
                        'tag_type' => $r['is_best_seller'] ? 'best-seller' : (!empty($r['is_new']) ? 'new' : ($r['is_featured'] ? 'featured' : ''))
                    ];
                }, $rows);
                return $cached;
            }
        } catch (Exception $e) {}
    }

    $jsonFile = dirname(__DIR__) . '/database/products_data.json';
    if (file_exists($jsonFile)) {
        $raw = json_decode(file_get_contents($jsonFile), true);
        $rawProducts = $raw['products'] ?? (is_array($raw) ? $raw : []);
        if (!empty($rawProducts)) {
            $cached = array_map(function ($r) {
                $features = is_array($r['features'] ?? null) ? $r['features'] : (!empty($r['features']) ? explode("\n", $r['features']) : []);
                $isNew = (bool)($r['is_new'] ?? false);
                $isBest = (bool)($r['is_best_seller'] ?? false);
                $isFeat = (bool)($r['is_featured'] ?? false);
                $priceVal = (isset($r['price']) && $r['price'] !== null && (float)$r['price'] > 0) ? (float)$r['price'] : null;
                $primary = $r['primary_image'] ?? $r['image'] ?? 'images/no-image-product.svg';
                return [
                    'id' => (int)$r['id'],
                    'category_id' => (int)$r['category_id'],
                    'category_parent_id' => null,
                    'category_name' => $r['category_name'],
                    'category_slug' => $r['category_slug'],
                    'name' => $r['name'],
                    'slug' => $r['slug'],
                    'price' => $priceVal,
                    'image' => $primary,
                    'images' => $r['images'] ?? [$primary],
                    'gallery_images' => $r['images'] ?? [$primary],
                    'summary' => (string)($r['summary'] ?? ''),
                    'description' => (string)($r['description'] ?? ''),
                    'full_description' => (string)($r['description'] ?? ''),
                    'features' => $features,
                    'stock_status' => 'Stokta Var',
                    'is_featured' => $isFeat,
                    'is_best_seller' => $isBest,
                    'is_new' => $isNew,
                    'tag' => ($isBest ? 'Çok Satan' : ($isNew ? 'Yeni Eklenen' : ($isFeat ? 'Öne Çıkan' : ''))),
                    'tag_type' => ($isBest ? 'best-seller' : ($isNew ? 'new' : ($isFeat ? 'featured' : '')))
                ];
            }, $rawProducts);
            return $cached;
        }
    }

    return [];
}

function getCatalogProductsJson(bool $useRelativePaths = false, bool $forceRefresh = false): string {
    $products = getCatalogProducts($forceRefresh);
    $showPrices = defined('SHOW_PRICES') ? SHOW_PRICES : false;
    $showBadges = defined('SHOW_PRODUCT_BADGES') ? SHOW_PRODUCT_BADGES : false;
    $data = array_map(function ($p) use ($showPrices, $showBadges, $useRelativePaths) {
        $thumbRel = getProductThumbRelPath((string)($p['image'] ?? 'assets/images/no-image-product.svg'));
        $imgVal = $useRelativePaths ? ltrim($thumbRel, '/') : asset($thumbRel);
        $row = [
            'id' => (int)$p['id'],
            'category_id' => (int)($p['category_id'] ?? 0),
            'category_slug' => $p['category_slug'] ?? '',
            'category' => $p['category_name'] ?? '',
            'name' => $p['name'],
            'slug' => $p['slug'] ?? '',
            'image' => $imgVal,
            'is_featured' => !empty($p['is_featured']),
            'is_best_seller' => !empty($p['is_best_seller']),
            'is_new' => !empty($p['is_new']),
            'tag' => $showBadges ? ($p['tag'] ?? '') : '',
            'tag_type' => $showBadges ? ($p['tag_type'] ?? '') : '',
            'stock_status' => $p['stock_status'] ?? 'Stokta Var',
        ];
        if ($showPrices && $p['price'] !== null && (float)$p['price'] > 0) {
            $row['price'] = $p['price'];
            $row['formatted_price'] = formatPrice($p['price']);
        }
        return $row;
    }, $products);
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function syncStaticSearchBundles(): void {
    if (!defined('BASE_DIR')) return;
    $cats = getCatalogCategories(true);
    $siteConfigData = [
        'whatsappPhone'      => defined('WHATSAPP_PHONE') ? WHATSAPP_PHONE : '',
        'whatsappDisplay'    => defined('WHATSAPP_DISPLAY') ? WHATSAPP_DISPLAY : '',
        'showPrices'         => defined('SHOW_PRICES') ? SHOW_PRICES : false,
        'showReviews'        => defined('SHOW_REVIEWS') ? SHOW_REVIEWS : false,
        'showRatings'        => defined('SHOW_RATINGS') ? SHOW_RATINGS : false,
        'showProductQA'      => defined('SHOW_PRODUCT_QA') ? SHOW_PRODUCT_QA : false,
        'showContactSection' => defined('SHOW_CONTACT_SECTION') ? SHOW_CONTACT_SECTION : false,
        'showEmail'          => defined('SHOW_EMAIL') ? SHOW_EMAIL : false,
        'showProductBadges'  => defined('SHOW_PRODUCT_BADGES') ? SHOW_PRODUCT_BADGES : false,
        'categories'         => array_map(fn($c) => [
            'id'        => (int)$c['id'],
            'parent_id' => isset($c['parent_id']) && $c['parent_id'] !== null ? (int)$c['parent_id'] : null,
            'name'      => $c['name'],
            'slug'      => $c['slug'],
        ], $cats),
    ];
    $js = "window.SITE_CONFIG = " . json_encode($siteConfigData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ";\n"
        . "window.CATALOG_PRODUCTS = " . getCatalogProductsJson(true, true) . ";\n";
    @file_put_contents(BASE_DIR . '/assets/js/search-data.js', $js);
}

function getProductReviews(int $productId): array {
    $db = getDB();
    if (!$db) return [];
    try {
        $stmt = $db->prepare("SELECT * FROM product_reviews WHERE product_id = ? AND is_approved = 1 ORDER BY created_at DESC");
        $stmt->execute([$productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}

function getProductReviewStats(int $productId): array {
    $db = getDB();
    if (!$db) return ['total' => 0, 'avg_rating' => 0.0];
    try {
        $stmt = $db->prepare("SELECT COUNT(*) AS total, AVG(rating) AS avg_rating FROM product_reviews WHERE product_id = ? AND is_approved = 1");
        $stmt->execute([$productId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $total = (int)($row['total'] ?? 0);
        $avg = $total > 0 ? round((float)$row['avg_rating'], 1) : 0.0;
        return ['total' => $total, 'avg_rating' => $avg];
    } catch (Exception $e) {
        return ['total' => 0, 'avg_rating' => 0.0];
    }
}

function getProductQuestions(int $productId): array {
    $db = getDB();
    if (!$db) return [];
    try {
        $stmt = $db->prepare("SELECT * FROM product_questions WHERE product_id = ? AND is_approved = 1 ORDER BY created_at DESC");
        $stmt->execute([$productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}

function isAdminLoggedIn(): bool {
    return isset($_SESSION['admin_logged_in'])
        && $_SESSION['admin_logged_in'] === true
        && !empty($_SESSION['admin_id']);
}

function adminLogin(string $username, string $password): bool {
    $username = trim($username);
    if ($username === '' || $password === '') {
        return false;
    }

    $db = getDB();
    if (!$db) {
        return false;
    }

    try {
        $stmt = $db->prepare("SELECT id, username, password_hash, full_name FROM admins WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$admin || !password_verify($password, $admin['password_hash'])) {
            return false;
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_name'] = $admin['full_name'] ?: $admin['username'];

        try {
            $upd = $db->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
            $upd->execute([(int)$admin['id']]);
        } catch (Exception $e) {}

        return true;
    } catch (Exception $e) {
        error_log("adminLogin error: " . $e->getMessage());
        return false;
    }
}

function adminLogout(): void {
    unset(
        $_SESSION['admin_logged_in'],
        $_SESSION['admin_id'],
        $_SESSION['admin_username'],
        $_SESSION['admin_name']
    );
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
}

function ensureAdminProductColumns(PDO $db): void {
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;

    try {
        $cols = $db->query("SHOW COLUMNS FROM products")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('source_price', $cols, true)) {
            $db->exec("ALTER TABLE products ADD COLUMN source_price DECIMAL(10,2) NULL DEFAULT NULL AFTER price");
        }
        if (!in_array('source_url', $cols, true)) {
            $db->exec("ALTER TABLE products ADD COLUMN source_url VARCHAR(500) NULL DEFAULT NULL AFTER source_price");
        }
        if (!in_array('is_draft', $cols, true)) {
            $db->exec("ALTER TABLE products ADD COLUMN is_draft TINYINT(1) NOT NULL DEFAULT 0 AFTER is_published");
        }
    } catch (Exception $e) {
        error_log("ensureAdminProductColumns error: " . $e->getMessage());
    }
}

function normalizeAdminImagePath(?string $path): string {
    $img = trim((string)$path);
    if ($img === '') {
        return 'assets/images/logo.jpg';
    }
    $clean = ltrim($img, '/');
    if (str_starts_with($clean, 'images/') && !file_exists(BASE_DIR . '/' . $clean) && file_exists(BASE_DIR . '/assets/' . $clean)) {
        return 'assets/' . $clean;
    }
    return $clean;
}

function getAllProductsAdmin(): array {
    $db = getDB();
    if ($db) {
        try {
            ensureAdminProductColumns($db);
            $stmt = $db->query("
                SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                ORDER BY p.updated_at DESC, p.id DESC
            ");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return array_map(function($r) {
                $imageUrl = normalizeAdminImagePath($r['primary_image'] ?? '');
                return [
                    'id' => (int)$r['id'],
                    'category_id' => (int)$r['category_id'],
                    'category_name' => $r['category_name'] ?? 'Genel',
                    'category_slug' => $r['category_slug'] ?? '',
                    'name' => $r['name'],
                    'slug' => $r['slug'],
                    'price' => isset($r['price']) && $r['price'] !== null && (float)$r['price'] > 0 ? (float)$r['price'] : null,
                    'source_price' => isset($r['source_price']) && $r['source_price'] !== null ? (float)$r['source_price'] : null,
                    'source_url' => $r['source_url'] ?? null,
                    'image_url' => $imageUrl,
                    'primary_image' => $r['primary_image'] ?? $imageUrl,
                    'stock_status' => $r['stock_status'] ?? 'in_stock',
                    'summary' => $r['summary'] ?? '',
                    'description' => $r['description'] ?? '',
                    'features' => $r['features'] ?? null,
                    'is_featured' => (int)($r['is_featured'] ?? 0),
                    'is_best_seller' => (int)($r['is_best_seller'] ?? 0),
                    'is_new' => (int)($r['is_new'] ?? 0),
                    'is_active' => (int)($r['is_published'] ?? 0),
                    'is_draft' => (int)($r['is_draft'] ?? 0),
                ];
            }, $rows);
        } catch (Exception $e) {
            error_log("getAllProductsAdmin error: " . $e->getMessage());
        }
    }

    return array_map(function($p) {
        return [
            'id' => (int)$p['id'],
            'category_id' => (int)$p['category_id'],
            'category_name' => $p['category_name'] ?? 'Genel',
            'category_slug' => $p['category_slug'] ?? '',
            'name' => $p['name'],
            'slug' => $p['slug'],
            'price' => (float)($p['price'] ?? 0),
            'source_price' => null,
            'source_url' => null,
            'image_url' => normalizeAdminImagePath($p['image'] ?? ''),
            'primary_image' => $p['image'] ?? '',
            'stock_status' => 'in_stock',
            'summary' => $p['summary'] ?? '',
            'description' => $p['description'] ?? '',
            'features' => $p['features'] ?? null,
            'is_featured' => !empty($p['is_featured']) ? 1 : 0,
            'is_best_seller' => !empty($p['is_best_seller']) ? 1 : 0,
            'is_new' => !empty($p['is_new']) ? 1 : 0,
            'is_active' => 1,
            'is_draft' => 0,
        ];
    }, getCatalogProducts());
}

function saveProductToStorage(array $data): int {
    $db = getDB();
    if (!$db) {
        return 0;
    }

    ensureAdminProductColumns($db);

    $id = (int)($data['id'] ?? 0);
    $name = trim((string)($data['name'] ?? ''));
    if ($name === '') {
        return 0;
    }

    $categoryId = (int)($data['category_id'] ?? 1);
    $rawSlug = trim((string)($data['slug'] ?? ''));
    $baseSlug = $rawSlug !== '' ? slugify($rawSlug) : slugify($name);
    $slug = $baseSlug;

    $priceRaw = $data['price'] ?? null;
    $price = ($priceRaw !== null && trim((string)$priceRaw) !== '' && (float)$priceRaw > 0)
        ? (float)$priceRaw
        : null;
    $sourcePrice = isset($data['source_price']) && $data['source_price'] !== '' && $data['source_price'] !== null
        ? (float)$data['source_price']
        : null;
    $sourceUrl = isset($data['source_url']) && trim((string)$data['source_url']) !== ''
        ? trim((string)$data['source_url'])
        : null;

    $primaryImage = trim((string)($data['image_url'] ?? $data['primary_image'] ?? ''));
    if ($primaryImage === '') {
        $primaryImage = 'assets/images/logo.jpg';
    }

    $allowedStock = ['in_stock', 'limited', 'out_of_stock', 'pre_order'];
    $stockStatus = (string)($data['stock_status'] ?? 'in_stock');
    if (!in_array($stockStatus, $allowedStock, true)) {
        $stockStatus = 'in_stock';
    }

    $summary = trim((string)($data['summary'] ?? ''));
    $description = trim((string)($data['description'] ?? ''));
    $isFeatured = !empty($data['is_featured']) ? 1 : 0;
    $isBestSeller = !empty($data['is_best_seller']) ? 1 : 0;
    $isActive = !empty($data['is_active']) ? 1 : 0;
    $isDraft = !empty($data['is_draft']) ? 1 : 0;

    try {
        $checkSlugStmt = $db->prepare("SELECT id FROM products WHERE slug = ? AND id != ? LIMIT 1");
        $suffix = 2;
        while (true) {
            $checkSlugStmt->execute([$slug, $id]);
            if (!$checkSlugStmt->fetchColumn()) {
                break;
            }
            $slug = $baseSlug . '-' . $suffix;
            $suffix++;
        }

        if ($id > 0) {
            $stmt = $db->prepare("
                UPDATE products
                SET category_id = ?, name = ?, slug = ?, summary = ?, description = ?,
                    primary_image = ?, price = ?, source_price = ?, source_url = ?,
                    stock_status = ?, is_featured = ?, is_best_seller = ?,
                    is_published = ?, is_draft = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $categoryId,
                $name,
                $slug,
                $summary,
                $description,
                $primaryImage,
                $price,
                $sourcePrice,
                $sourceUrl,
                $stockStatus,
                $isFeatured,
                $isBestSeller,
                $isActive,
                $isDraft,
                $id
            ]);

            $primStmt = $db->prepare("SELECT id FROM product_images WHERE product_id = ? AND is_primary = 1 LIMIT 1");
            $primStmt->execute([$id]);
            $primId = $primStmt->fetchColumn();
            if ($primId) {
                $updImg = $db->prepare("UPDATE product_images SET image_path = ?, alt_text = ? WHERE id = ?");
                $updImg->execute([$primaryImage, $name, (int)$primId]);
            } else {
                $anyImgStmt = $db->prepare("SELECT id FROM product_images WHERE product_id = ? ORDER BY display_order ASC, id ASC LIMIT 1");
                $anyImgStmt->execute([$id]);
                $firstId = $anyImgStmt->fetchColumn();
                if ($firstId) {
                    $updImg = $db->prepare("UPDATE product_images SET image_path = ?, alt_text = ?, is_primary = 1 WHERE id = ?");
                    $updImg->execute([$primaryImage, $name, (int)$firstId]);
                } else {
                    $insImg = $db->prepare("INSERT INTO product_images (product_id, image_path, alt_text, display_order, is_primary) VALUES (?, ?, ?, 1, 1)");
                    $insImg->execute([$id, $primaryImage, $name]);
                }
            }

            syncStaticSearchBundles();
            return $id;
        }

        $nextOrder = (int)$db->query("SELECT COALESCE(MAX(display_order), 0) + 1 FROM products")->fetchColumn();
        $stmt = $db->prepare("
            INSERT INTO products (
                category_id, name, slug, summary, description, primary_image,
                price, source_price, source_url, stock_status,
                is_featured, is_best_seller, is_new, is_published, is_draft, display_order
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $categoryId,
            $name,
            $slug,
            $summary,
            $description,
            $primaryImage,
            $price,
            $sourcePrice,
            $sourceUrl,
            $stockStatus,
            $isFeatured,
            $isBestSeller,
            1,
            $isActive,
            $isDraft,
            $nextOrder
        ]);

        $newId = (int)$db->lastInsertId();
        if ($newId > 0) {
            $insImg = $db->prepare("INSERT INTO product_images (product_id, image_path, alt_text, display_order, is_primary) VALUES (?, ?, ?, 1, 1)");
            $insImg->execute([$newId, $primaryImage, $name]);
            syncStaticSearchBundles();
        }

        return $newId;
    } catch (Exception $e) {
        error_log("saveProductToStorage error: " . $e->getMessage());
        return 0;
    }
}

function deleteProductFromStorage(int $id): bool {
    $db = getDB();
    if (!$db || $id <= 0) {
        return false;
    }

    try {
        $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $ok = $stmt->rowCount() > 0;
        if ($ok) syncStaticSearchBundles();
        return $ok;
    } catch (Exception $e) {
        error_log("deleteProductFromStorage error: " . $e->getMessage());
        return false;
    }
}

function toggleProductFlag(int $id, string $flag): bool {
    $db = getDB();
    if (!$db || $id <= 0) {
        return false;
    }

    ensureAdminProductColumns($db);

    $columnMap = [
        'is_active' => 'is_published',
        'is_featured' => 'is_featured',
        'is_draft' => 'is_draft',
    ];
    if (!isset($columnMap[$flag])) {
        return false;
    }

    $col = $columnMap[$flag];
    try {
        if ($flag === 'is_draft') {
            $stmt = $db->prepare("SELECT is_draft FROM products WHERE id = ? LIMIT 1");
            $stmt->execute([$id]);
            $current = $stmt->fetchColumn();
            if ($current === false) {
                return false;
            }
            if ((int)$current === 1) {
                $upd = $db->prepare("UPDATE products SET is_draft = 0, is_published = 1 WHERE id = ?");
                $ok = $upd->execute([$id]);
                if ($ok) syncStaticSearchBundles();
                return $ok;
            }
            $upd = $db->prepare("UPDATE products SET is_draft = 1 WHERE id = ?");
            $ok = $upd->execute([$id]);
            if ($ok) syncStaticSearchBundles();
            return $ok;
        }

        $upd = $db->prepare("UPDATE products SET {$col} = IF({$col} = 1, 0, 1) WHERE id = ?");
        $ok = $upd->execute([$id]);
        if ($ok) syncStaticSearchBundles();
        return $ok;
    } catch (Exception $e) {
        error_log("toggleProductFlag error: " . $e->getMessage());
        return false;
    }
}
