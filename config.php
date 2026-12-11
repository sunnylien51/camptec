<?php

return [
    'production' => false,
    // 站掛在網域根目錄，連結一律寫根路徑（/about/），不要用 baseUrl；此欄位留空即可
    'baseUrl' => '',
    // 正式網址（無結尾斜線），用於 canonical／og:url／og:image；上線前在 config.production.php 覆寫
    'siteUrl' => '',
    // og:image 預設 /images/og.jpg（建議 1200x630），可在單頁 front matter 用 ogImage 覆寫
    'siteName' => 'CampTec',
    'companyName' => 'Tai Chung Canvas Co., Ltd.',
    'siteDescription' => 'Engineering high-performance tents since 1952. Tai Chung Canvas Co., Ltd. (CampTec) — The Tent Creating Company.',
    'description' => 'Engineering high-performance tents since 1952. Tai Chung Canvas Co., Ltd. (CampTec) — The Tent Creating Company.',
    'language' => 'en',
    'collections' => [],

    /*
    |--------------------------------------------------------------------------
    | 功能開關（決定 head 是否載入對應 CDN）
    |--------------------------------------------------------------------------
    | 新站沒用到的套件改 false，減少多餘請求。lucide／aos 幾乎每站都用，預設開。
    */
    'features' => [
        'lenis' => true,
        'swiper' => true,
        'fancybox' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | 聯絡資訊（頁尾／聯絡頁共用）
    |--------------------------------------------------------------------------
    */
    'contactInfo' => [
        'tel' => '+886-3-3250080',
        'telHref' => '+88633250080',
        'fax' => '+886-3-3255845',
        'email' => 'vivien_tai@camptec.com',
        'address' => 'No.19, Ho Ai St., Taoyuan City, Taiwan (R.O.C.)',
    ],

    /*
    |--------------------------------------------------------------------------
    | 社群連結（頁尾）
    |--------------------------------------------------------------------------
    | icon：facebook / instagram / youtube（footer 內建 SVG）
    | url 留空或 '#' 時該顆不輸出
    */
    'socialLinks' => [
        ['label' => 'Facebook', 'url' => '', 'icon' => 'facebook'],
        ['label' => 'Instagram', 'url' => '', 'icon' => 'instagram'],
        ['label' => 'YouTube', 'url' => '', 'icon' => 'youtube'],
    ],

    /*
    |--------------------------------------------------------------------------
    | 主選單
    |--------------------------------------------------------------------------
    | children 有值時渲染下拉；cta 是選單右側按鈕
    */
    'navItems' => [
        ['label' => 'ABOUT', 'url' => '/#about'],
        ['label' => 'R&D', 'url' => '/#rd'],
        ['label' => 'STRENGTHS', 'url' => '/#strengths'],
        ['label' => 'SERVICES', 'url' => '/#services'],
        ['label' => 'FACILITIES', 'url' => '/#facilities'],
    ],
    'navCta' => [
        'label' => 'Contact us',
        'url' => '/#contact',
    ],

    /*
    |--------------------------------------------------------------------------
    | 頁尾連結欄（右側 NAVIGATE）
    |--------------------------------------------------------------------------
    | 每欄可有 title + links；沒有 title 時 links 當頂層連結
    */
    'footerColumns' => [
        [
            'title' => 'NAVIGATE',
            'links' => [
                ['label' => 'About', 'url' => '/#about'],
                ['label' => 'R&D', 'url' => '/#rd'],
                ['label' => 'Strengths', 'url' => '/#strengths'],
                ['label' => 'Services', 'url' => '/#services'],
                ['label' => 'Facilities', 'url' => '/#facilities'],
                ['label' => 'Contact', 'url' => '/#contact'],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 首頁 R&D 能力卡片（01–04，進頁面時左欄顯示 01/03、右欄顯示 02/04）
    |--------------------------------------------------------------------------
    */
    'rdCapabilities' => [
        [
            'num' => '01',
            'title' => 'CAD Engineering',
            'desc' => 'Advanced pattern-generating tools translate complex 3D tent geometry into exact flat templates.',
            'image' => '/images/rd1.webp',
        ],
        [
            'num' => '02',
            'title' => 'Pattern Technicians',
            'desc' => 'Veteran pattern makers refine pole curvature, sleeve angles, fabric tension, and reinforcement points for structural stability.',
            'image' => '/images/rd2.webp',
        ],
        [
            'num' => '03',
            'title' => 'Sample Sewing',
            'desc' => 'Dedicated prototype sewers skilled in ultralight coated textiles, bar-tack reinforcements, and technical seam construction.',
            'image' => '/images/rd3.webp',
        ],
        [
            'num' => '04',
            'title' => 'Material Library',
            'desc' => 'Immediate in-house access to waterproof fabrics, coatings, poles, zippers, and hardware for rapid prototyping without sourcing delays.',
            'image' => '/images/rd4.webp',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 首頁 Strengths 手風琴（01–05）
    |--------------------------------------------------------------------------
    */
    'strengthItems' => [
        [
            'num' => '01',
            'title' => 'Company History',
            'desc' => 'Founded in 1952, we share seven decades of practical insight across design, materials, sampling, and mass production—offering free technical consultations to optimize your products from day one.',
            'image' => '/images/rd3.webp',
        ],
        [
            'num' => '02',
            'title' => 'Company Scale',
            'desc' => 'With 100% Vietnam-owned manufacturing facilities and over 400,000 tents produced annually, we deliver consistent quality and scalable capacity for global outdoor brands.',
            'image' => '/images/about_index.jpg',
        ],
        [
            'num' => '03',
            'title' => 'Designated Business Team',
            'desc' => 'Each partner is supported by a dedicated account and engineering team ensuring clear communication, fast sampling turnaround, and seamless production tracking.',
            'image' => '/images/rd1.webp',
        ],
        [
            'num' => '04',
            'title' => 'Lowest TCO',
            'desc' => 'Vertical material sourcing, optimized pattern efficiency, and lean Vietnam manufacturing work together to lower your total cost of ownership without compromising performance.',
            'image' => '/images/rd2.webp',
        ],
        [
            'num' => '05',
            'title' => 'Respect for People',
            'desc' => 'We uphold ethical labor standards, safe working environments, and long-term employee welfare—building a stable, experienced workforce dedicated to craftsmanship.',
            'image' => '/images/rd4.webp',
        ],
    ],

    'isActive' => function ($page, $path) {
        $current = trim($page->getPath(), '/');
        $target = trim($path, '/');

        if ($target === '') {
            return $current === '' ? 'active' : '';
        }

        return ($current === $target || str_starts_with($current . '/', $target . '/'))
            ? 'active'
            : '';
    },

    // Jigsaw 設定常為 IterableObject；丟進 foreach／empty 前先轉純陣列
    'asArray' => function ($page, $value) {
        if (is_null($value)) {
            return [];
        }

        if (is_object($value) && method_exists($value, 'toArray')) {
            $value = $value->toArray();
        }

        return is_array($value) ? $value : (array) $value;
    },
];
