<?php

return [
    'production' => false,
    // 站掛在網域根目錄，連結一律寫根路徑（/about/），不要用 baseUrl；此欄位留空即可
    'baseUrl' => '',
    // 正式網址（無結尾斜線），用於 canonical／og:url／og:image；上線前在 config.production.php 覆寫
    'siteUrl' => '',
    // og:image 預設 /images/og.jpg（建議 1200x630），可在單頁 front matter 用 ogImage 覆寫
    'siteName' => '公司名稱',
    'siteDescription' => '公司描述',
    'description' => '公司描述',
    'language' => 'zh-Hant',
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
        'tel' => '02-1234-5678',
        'telHref' => '0212345678',
        'email' => 'info@example.com',
        'address' => '台北市示例區示例路 1 號',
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
        ['label' => '關於我們', 'url' => '/about/'],
        ['label' => '最新消息', 'url' => '/news/'],
        [
            'label' => '服務項目',
            'url' => '/services/',
            'children' => [
                ['label' => '服務項目一', 'url' => '/services/'],
                ['label' => '服務項目二', 'url' => '/services/'],
            ],
        ],
        ['label' => '聯絡我們', 'url' => '/contact/'],
    ],
    'navCta' => [
        'label' => '立即諮詢',
        'url' => '/contact/',
    ],

    /*
    |--------------------------------------------------------------------------
    | 頁尾連結欄（右側多欄）
    |--------------------------------------------------------------------------
    | 每欄可有 title + links；沒有 title 時 links 當頂層連結
    */
    'footerColumns' => [
        [
            'links' => [
                ['label' => '關於我們', 'url' => '/about/'],
                ['label' => '最新消息', 'url' => '/news/'],
            ],
        ],
        [
            'title' => '服務項目',
            'links' => [
                ['label' => '服務項目一', 'url' => '/services/'],
                ['label' => '服務項目二', 'url' => '/services/'],
            ],
        ],
        [
            'links' => [
                ['label' => '聯絡我們', 'url' => '/contact/'],
            ],
        ],
        [
            'title' => '條款',
            'links' => [
                ['label' => '隱私權聲明', 'url' => '/privacy/'],
                ['label' => '使用者條款', 'url' => '/terms/'],
            ],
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
