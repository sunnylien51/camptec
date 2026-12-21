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
        ['label' => 'ABOUT', 'url' => '/about/'],
        ['label' => 'R&D', 'url' => '/rd/'],
        ['label' => 'STRENGTHS', 'url' => '/strengths/'],
        ['label' => 'SERVICES', 'url' => '/services/'],
        ['label' => 'FACILITIES', 'url' => '/facilities/'],
    ],
    // navCta（Contact us → /contact/）寫死於 nav Blade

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
                ['label' => 'About', 'url' => '/about/'],
                ['label' => 'R&D', 'url' => '/rd/'],
                ['label' => 'Strengths', 'url' => '/strengths/'],
                ['label' => 'Services', 'url' => '/services/'],
                ['label' => 'Facilities', 'url' => '/facilities/'],
                ['label' => 'Contact', 'url' => '/contact/'],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 首頁 Hero 輪播（每張：桌機圖 image／手機圖 imageMobile；未填手機圖則沿用桌機圖）
    |--------------------------------------------------------------------------
    */
    'heroSlides' => [
        ['image' => '/images/main1.webp', 'imageMobile' => '/images/main1.webp'],
        ['image' => '/images/main2.webp', 'imageMobile' => '/images/main2.webp'],
        ['image' => '/images/main1.webp', 'imageMobile' => '/images/main1.webp'],
    ],
    'heroIntro' => [
        'title' => "Engineering\nhigh-performance tents\nsince 1952.",
        'body' => 'Your trusted OEM and collaborative ODM partner—bridging Taiwan R&D innovation with 100% Vietnam-owned large-scale manufacturing.',
    ],

    /*
    |--------------------------------------------------------------------------
    | 首頁 About（主圖＋文案＋數字列）
    |--------------------------------------------------------------------------
    */
    'aboutIntro' => [
        'image' => '/images/about_index.jpg',
        'title' => 'Seven Decades of Precision Tent Manufacturing',
        'body' => "Founded in Taiwan in 1952, Camptec brings 70+ years of tent engineering expertise to 30+ leading outdoor brands across North America, Europe, and Japan.\n\nBeyond build-to-print OEM, our collaborative ODM model sets a clear division of labor: your team focuses on marketing and sales while we handle R&D, material sourcing, and precision manufacturing—cutting overhead and speeding up time to market.",
    ],
    'aboutStats' => [
        [
            'num' => '1952',
            'label' => 'FOUNDED',
            'desc' => 'Founded in Taiwan with a singular focus on sewn outdoor gear and tent craftsmanship',
            'image' => '/images/about_stat_1.jpg',
        ],
        [
            'num' => '70+',
            'label' => 'YEARS',
            'desc' => 'Specialized industry experience across product engineering, sourcing, and mass production',
            'image' => '/images/about_stat_2.jpg',
        ],
        [
            'num' => '30+',
            'label' => 'BRANDS',
            'desc' => 'Trusted long-term manufacturing partner across North America, Europe, and Japan',
            'image' => '/images/about_stat_3.jpg',
        ],
        [
            'id' => 'capacity',
            'num' => '400K',
            'label' => 'TENTS / YEAR',
            'desc' => 'Combined annual production capacity across two wholly-owned Vietnam facilities',
            'image' => '/images/about_stat_4.jpg',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | About 內頁（Figma 1_ABOUT）
    |--------------------------------------------------------------------------
    */
    'aboutPage' => [
        'banner' => [
            'intro' => 'Engineering and building high-performance tents for over 70 years.',
            'image' => '/images/banner-about.webp',
        ],
        // Brand Heritage：寫在 about.blade.php（HTML 編輯器範本）
        'hq' => [
            'title' => 'Taiwan Headquarters: R&D & Global Operations Nerve Center',
            'body' => 'Strategically located in Taoyuan City, Taiwan—just 20 minutes from Taoyuan International Airport (TPE) and 40 minutes from downtown Taipei—our headquarters serves as the nerve center for account management, order processing, R&D, material procurement, and sample development. Combining Taiwan’s leadership in technical innovation with 100% wholly-owned manufacturing facilities in Vietnam, Camptec bridges agile product development with resilient, tariff-advantaged production at scale.',
            'image' => '/images/about-hq.jpg',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 內頁共用 CTA（About／R&D／Strengths／Services／Facilities）
    |--------------------------------------------------------------------------
    | 各頁 @include('_components.page-cta', ['exclude' => 'about'])
    | links.key 對應 exclude，當頁那一列不輸出
    | 各列簡介與該頁 banner.intro 共用（前台引用，勿在此重複存 desc）
    */
    'pageCta' => [
        // eyebrow START A PROJECT 寫死於 page-cta Blade
        'title' => 'Ready to Build Your Next Tent Line?',
        'body' => 'From complimentary technical consultations and rapid prototyping in Taiwan to tariff-advantaged mass production in Vietnam, our dedicated teams are ready to support your brand.',
        // 按鈕 Request a Consultation → /contact/ 寫死於 page-cta Blade
        'links' => [
            ['key' => 'about', 'title' => 'About', 'url' => '/about/'],
            ['key' => 'rd', 'title' => 'R&D', 'url' => '/rd/'],
            ['key' => 'strengths', 'title' => 'Strengths', 'url' => '/strengths/'],
            ['key' => 'services', 'title' => 'Services', 'url' => '/services/'],
            ['key' => 'facilities', 'title' => 'Facilities', 'url' => '/facilities/'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Facilities 內頁
    |--------------------------------------------------------------------------
    */
    'facilitiesPage' => [
        'banner' => [
            'intro' => 'Two wholly-owned facilities, approx. 400,000 tents a year.',
            'image' => '/images/banner-facilities.webp',
        ],
        // 廠區據點簡介：寫在 facilities.blade.php（HTML 編輯器範本）
        // 認證列表與首頁共用 facilityCerts
        'compliance' => [
            'title' => 'Social Compliance, Sustainability & Supply Chain Security',
            'body' => 'At Camptec, operational excellence goes hand in hand with ethical and sustainable manufacturing. We uphold strict standards across human rights, workplace safety, fair compensation, and environmental management—consistently passing rigorous brand audits across both Vietnam facilities.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | R&D 內頁（Figma 2_R&D）
    |--------------------------------------------------------------------------
    */
    'rdPage' => [
        'banner' => [
            'intro' => 'An extension of your in-house R&D team, from concept to production-ready samples.',
            'image' => '/images/banner-rd.webp',
        ],
        // Technical Capabilities 引言：寫在 rd.blade.php（HTML 編輯器範本）
        // 技術能力卡與首頁共用 rdCapabilities
        'sourcing' => [
            'title' => 'Agile Multi-Region Material Sourcing',
            'body' => 'Leveraging Taiwan’s world-class technical textile ecosystem alongside an extensive, vetted network of global fabric and component suppliers, we deliver agile multi-region material sourcing. Whether your program requires high-tenacity, lightweight technical textiles from leading Taiwanese mills or specialized components sourced globally to meet specific performance, compliance, and target price requirements, our team tailors optimal material solutions for every product line.',
            'image' => '/images/rd-sourcing.jpg',
        ],
        // Collaboration & IP：寫在 rd.blade.php（HTML 編輯器範本）
    ],

    /*
    |--------------------------------------------------------------------------
    | Services 內頁
    |--------------------------------------------------------------------------
    */
    'servicesPage' => [
        'banner' => [
            'intro' => 'You focus on marketing and sales. We handle R&D, sourcing and manufacturing.',
            'image' => '/images/banner-services.webp',
        ],
        // Services intro＋分工對談：寫在 services.blade.php（HTML 編輯器範本）
        // 服務項目列表與首頁共用 serviceItems；區塊標題 What We Do、eyebrow 寫死於 services Blade
        'value' => [
            'title' => 'Delivering Competitive Value at Target Margins',
            'body' => "Camptec is synonymous with innovation, dependable quality, and competitive value—delivering top-tier products at target price points that protect your margins.\n\nBy integrating product development, global material sourcing, precision manufacturing, and dedicated service, we deliver unmatched value backed by decades of long-term partnerships with 30+ leading outdoor brands—keeping your brand a step ahead in the market.",
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Strengths 內頁（Figma 3_STRENGTHS）
    |--------------------------------------------------------------------------
    */
    'strengthsPage' => [
        'banner' => [
            'intro' => 'Founded in 1952, with a dedicated team from sketch to delivery.',
            'image' => '/images/banner-strengths.webp',
        ],
        'intro' => [
            'title' => 'Five Pillars That Lower Your Total Cost.',
            // eyebrow WHY CAMPTEC、CTA CONTACT US → /contact/ 寫死於 strengths Blade
        ],
        // 五大優勢與首頁共用 strengthItems
    ],

    /*
    |--------------------------------------------------------------------------
    | 首頁 R&D（區塊文案；技術能力卡見 rdCapabilities；帳篷分層圖寫死於 Blade）
    |--------------------------------------------------------------------------
    */
    'rdIntro' => [
        'title' => "From Concept to\nProduction-Ready Prototypes.",
        'body' => 'Acting as an extension of your internal team, our dedicated R&D center turns design intent into production-ready samples on schedule—reducing development overhead under strict IP confidentiality protocols trusted by leading, competing global brands.',
    ],
    // 首頁＋R&D 內頁共用同一張圖
    'rdCapabilities' => [
        [
            'title' => 'CAD Engineering',
            'desc' => 'Advanced computer-aided design and pattern-generating tools translate complex 3D tent geometry into exact flat templates.',
            'image' => '/images/rd1.webp',
        ],
        [
            'title' => 'Pattern Making',
            'desc' => 'Veteran pattern makers refine pole curvature, sleeve angles, fabric tension, and reinforcement points for optimal structural stability.',
            'image' => '/images/rd2.webp',
        ],
        [
            'title' => 'Sample Sewing',
            'desc' => 'Dedicated prototype sewers skilled in handling ultralight coated textiles, bar-tack reinforcements, and technical seam construction.',
            'image' => '/images/rd3.webp',
        ],
        [
            'title' => 'Material Library',
            'desc' => 'Immediate in-house access to a comprehensive library of waterproof fabrics, coatings, poles, zippers, and hardware for rapid prototyping.',
            'image' => '/images/rd4.webp',
        ],
    ],

    // 首頁 Strengths CTA（DISCOVER MORE → /strengths/）寫死於 index Blade
    // 首頁＋Strengths 內頁共用；desc＝首頁短文、descLong＝內頁長文（無圖）
    'strengthItems' => [
        [
            'title' => 'Company History',
            'desc' => 'Founded in 1952, we share seven decades of practical insight across design, materials, sampling, and mass production—offering free technical consultations to optimize your products from day one.',
            'descLong' => 'A company’s longevity reflects decades of navigating market shifts and engineering countless outdoor products. Established in 1952, Camptec offers over 70 years of accumulated expertise across structural design, materials, market trends, product functionality, sampling, and mass production. We share these high-impact technical consultations with our partners free of charge—helping optimize your products from day one.',
        ],
        [
            'title' => 'Company Scale',
            'desc' => 'With 100% Vietnam-owned manufacturing facilities and over 400,000 tents produced annually, we deliver consistent quality and scalable capacity for global outdoor brands.',
            'descLong' => 'Large-scale manufacturing unlocks far-reaching advantages—from competitive raw material purchasing power and high line efficiency to operator proficiency and priority support from upstream textile mills. With an annual production capacity of approximately 400,000 tents, Camptec handles both steady seasonal programs and unexpected volume surges with confidence and ease.',
        ],
        [
            'title' => 'Designated Business Team',
            'desc' => 'Each partner is supported by a dedicated account and engineering team ensuring clear communication, fast sampling turnaround, and seamless production tracking.',
            'descLong' => 'OEM and ODM tent production is both labor- and brain-intensive, requiring daily oversight to execute every detail right. Camptec assigns a dedicated business and project team to every partner—big or small—to shepherd your products from initial sketch pad all the way to warehouse delivery. Acting as an attentive project concierge, we eliminate operational hassles so your team can focus on brand growth.',
        ],
        [
            'title' => 'Lowest TCO',
            'desc' => 'Vertical material sourcing, optimized pattern efficiency, and lean Vietnam manufacturing work together to lower your total cost of ownership without compromising performance.',
            'descLong' => 'Evaluating a manufacturing partner requires looking beyond initial unit quotes to Total Cost of Ownership (TCO)—which encompasses purchasing cost, warranty and repair claims, brand reputation damage from quality defects, lost sales, and the high cost of switching vendors. By delivering consistent, reliable build quality at competitive target price points, Camptec minimizes your overall TCO.',
        ],
        [
            'title' => 'Respect for People',
            'desc' => 'We uphold ethical labor standards, safe working environments, and long-term employee welfare—building a stable, experienced workforce dedicated to craftsmanship.',
            'descLong' => 'Great products come from well-supported people working in safe, dignified environments. Across our facilities, you will find fair management, spacious sunlit workshops, and landscaped garden grounds. We take pride in providing an exemplary workplace that consistently passes rigorous audits by leading international brands—and we warmly invite partners to visit our facilities and inspect our operations firsthand.',
        ],
    ],

    // 首頁 Services CTA（DISCOVER MORE → /services/）寫死於 index Blade
    'serviceItems' => [
        [
            'title' => 'Collaborative ODM',
            'desc' => 'Co-engineering new shelter concepts from early sketches, 3D geometry, and structural optimization through production-ready prototypes.',
            'image' => '/images/service1.webp',
        ],
        [
            'title' => 'OEM Manufacturing',
            'desc' => 'High-consistency mass production executed strictly to your tech packs, tolerances, and brand quality standards.',
            'image' => '/images/service2.webp',
        ],
        [
            'title' => 'Material Sourcing',
            'desc' => 'Agile procurement across Taiwan’s technical textile mills and vetted international suppliers to hit performance and target margin goals.',
            'image' => '/images/service3.webp',
        ],
        [
            'title' => 'QA & Export',
            'desc' => 'Multi-stage QA/QC inspections, custom brand packaging, and C-TPAT compliant export logistics from Vietnam to global destinations.',
            'image' => '/images/service4.webp',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 首頁 Facilities（地圖據點 + 認證標章；列表與內頁共用）
    |--------------------------------------------------------------------------
    */
    'facilityIntro' => [
        'title' => 'From Taiwan HQ to Vietnam Production',
        'map' => '/images/facilities-map.png',
        // compliance 小標、CTA DISCOVER MORE → /facilities/ 寫死於 index Blade
    ],
    // 僅供首頁 Facilities 時間軸（不與內頁廠區據點簡介連動）
    'facilityLocations' => [
        [
            'title' => 'Taoyuan HQ, Taiwan',
            'year' => '1952',
            'desc' => 'Our global nerve center for account management, R&D, and rapid prototyping—just 40 minutes from Taipei.',
        ],
        [
            'title' => 'Ho Chi Minh City, Vietnam',
            'year' => '1997',
            'desc' => 'Our 100% wholly-owned flagship Vietnam plant, strategically positioned near major air and sea logistics hubs.',
        ],
        [
            'title' => 'Tien Giang Province, Vietnam',
            'year' => '2017',
            'desc' => 'A 100% wholly-owned sister facility built to expand our Vietnam manufacturing footprint and tariff advantages.',
        ],
    ],
    // 固定 3 筆（首頁＋Facilities Compliance 共用）
    'facilityCerts' => [
        [
            'name' => 'Better Work',
            'caption' => 'ILO / IFC',
            'desc' => 'Demonstrating verified labor standards, safe working conditions, and constructive worker-management dialogue across our operations.',
            'logo' => '/images/cert1.png',
        ],
        [
            'name' => 'Higg FEM',
            'caption' => 'Facility Environmental Module',
            'desc' => 'Validating our quantitative environmental management, energy and water tracking, and chemical compliance programs.',
            'logo' => '/images/cert2.png',
        ],
        [
            'name' => 'C-TPAT',
            'caption' => 'Supply chain security',
            'desc' => 'Ensuring end-to-end supply chain and cargo security protocols for reliable international exports.',
            'logo' => '/images/cert3.png',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Contact 內頁（Figma 6_聯絡我們 · Text Banner）
    |--------------------------------------------------------------------------
    */
    'contactPage' => [
        'banner' => [
            'intro' => 'Engineering and building high-performance tents for over 70 years.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 首頁／Contact 共用表單區（背景圖＋區塊文案；電話／信箱仍用 contactInfo）
    |--------------------------------------------------------------------------
    */
    'contactSection' => [
        'image' => '/images/bg-contact.webp',
        'title' => "Ready to Develop\nYour Next Tent\nProject?",
        'body' => 'From complimentary technical consultations and rapid prototyping in Taiwan to tariff-advantaged mass production in Vietnam, our dedicated teams are ready to support your brand.',
        // formTitle「Send an inquiry」、送出鈕 START A PROJECT 寫死於 contact-section Blade
        'placeholders' => [
            'firstName' => 'Your first name',
            'lastName' => 'Your last name',
            'phone' => '+886 900 000 000',
            'email' => 'you@company.com',
            'message' => 'Tell us about your project, timeline, or quantity needs…',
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

    // 可斷行文字欄位：空行分段成多個段落
    'splitParagraphs' => function ($page, $text) {
        if (! is_string($text) || trim($text) === '') {
            return [];
        }

        return array_values(array_filter(
            array_map('trim', preg_split("/\R\s*\R/u", $text) ?: []),
            fn ($part) => $part !== ''
        ));
    },
];
