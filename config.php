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
                ['label' => 'About', 'url' => '/about/'],
                ['label' => 'R&D', 'url' => '/rd/'],
                ['label' => 'Strengths', 'url' => '/strengths/'],
                ['label' => 'Services', 'url' => '/services/'],
                ['label' => 'Facilities', 'url' => '/facilities/'],
                ['label' => 'Contact', 'url' => '/#contact'],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 首頁 Hero 輪播
    |--------------------------------------------------------------------------
    */
    'heroSlides' => [
        [
            'image' => '/images/main1.webp',
            'alt' => 'CampTec high-performance tent in forest campsite',
        ],
        [
            'image' => '/images/main2.webp',
            'alt' => 'CampTec outdoor tent engineering showcase',
        ],
        [
            'image' => '/images/main1.webp',
            'alt' => 'CampTec OEM and ODM tent manufacturing',
        ],
    ],
    'heroIntro' => [
        'titleLines' => [
            'Engineering',
            'high-performance tents',
            'since 1952.',
        ],
        'body' => 'Your trusted OEM and collaborative ODM partner—bridging Taiwan R&D innovation with 100% Vietnam-owned large-scale manufacturing.',
    ],

    /*
    |--------------------------------------------------------------------------
    | 首頁 About（主圖＋文案＋數字列）
    |--------------------------------------------------------------------------
    */
    'aboutIntro' => [
        'image' => '/images/about_index.jpg',
        'imageAlt' => 'Outdoor camping tent fabric in forest',
        'title' => 'Seven Decades of Precision Tent Manufacturing',
        'paragraphs' => [
            'Founded in Taiwan in 1952, Camptec brings 70+ years of tent engineering expertise to 30+ leading outdoor brands across North America, Europe, and Japan.',
            'Beyond build-to-print OEM, our collaborative ODM model sets a clear division of labor: your team focuses on marketing and sales while we handle R&D, material sourcing, and precision manufacturing—cutting overhead and speeding up time to market.',
        ],
    ],
    'aboutStats' => [
        [
            'num' => '1952',
            'label' => 'FOUNDED',
            'desc' => 'Founded in Taiwan with a singular focus on sewn outdoor gear and tent craftsmanship',
            'image' => '/images/about_stat_1.jpg',
            'alt' => 'Outdoor camping tent in forest — placeholder for 1952 founding era',
        ],
        [
            'num' => '70+',
            'label' => 'YEARS',
            'desc' => 'Specialized industry experience across product engineering, sourcing, and mass production',
            'image' => '/images/about_stat_2.jpg',
            'alt' => 'Pattern and fabric work — placeholder for 70+ years of expertise',
        ],
        [
            'num' => '30+',
            'label' => 'BRANDS',
            'desc' => 'Trusted long-term manufacturing partner across North America, Europe, and Japan',
            'image' => '/images/about_stat_3.jpg',
            'alt' => 'Tent design review on tablet — placeholder for 30+ brand partnerships',
        ],
        [
            'num' => '400K',
            'label' => 'TENTS / YEAR',
            'desc' => 'Combined annual production capacity across two wholly-owned Vietnam facilities',
            'image' => '/images/about_stat_4.jpg',
            'alt' => 'Sewing technical tent fabric — placeholder for annual production capacity',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | About 內頁（Figma 1_ABOUT）
    |--------------------------------------------------------------------------
    */
    'aboutPage' => [
        'banner' => [
            'title' => 'About Camptec',
            'intro' => 'Engineering and building high-performance tents for over 70 years.',
            'image' => '/images/banner-about.jpg',
            'imageAlt' => 'Camptec team collaborating in the office',
        ],
        'heritage' => [
            'eyebrow' => 'Brand Heritage & Core Competency',
            'title' => 'Established in Taiwan in 1952, Camptec has spent more than 70 years perfecting the art and engineering of high-performance sewn outdoor shelters.',
            'body' => 'Our core competency lies in designing, developing, and manufacturing exceptional tents—managing the complete OEM and ODM lifecycle with precision execution that turns complex shelter concepts into reliable, market-ready products. Over the past seven decades, we have manufactured tents for more than 30 leading international brands across the USA, Canada, Europe, and Japan, many of whom have maintained long-term partnerships with us for decades.',
        ],
        'hq' => [
            'eyebrow' => 'Taiwan HQ',
            'title' => 'Taiwan Headquarters: R&D & Global Operations Nerve Center',
            'body' => 'Strategically located in Taoyuan City, Taiwan—just 20 minutes from Taoyuan International Airport (TPE) and 40 minutes from downtown Taipei—our headquarters serves as the nerve center for account management, order processing, R&D, material procurement, and sample development. Combining Taiwan’s leadership in technical innovation with 100% wholly-owned manufacturing facilities in Vietnam, Camptec bridges agile product development with resilient, tariff-advantaged production at scale.',
            'image' => '/images/about-hq.jpg',
            'imageAlt' => 'Highway near Taiwan headquarters — logistics and connectivity',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 內頁共用 CTA（About／R&D／Strengths／Services／Facilities）
    |--------------------------------------------------------------------------
    | 各頁 @include('_components.page-cta', ['exclude' => 'about'])
    | links.key 對應 exclude，當頁那一列不輸出；num 為固定章節編號
    */
    'pageCta' => [
        'eyebrow' => 'START A PROJECT',
        'title' => 'Ready to Build Your Next Tent Line?',
        'body' => 'From complimentary technical consultations and rapid prototyping in Taiwan to tariff-advantaged mass production in Vietnam, our dedicated teams are ready to support your brand.',
        'buttonLabel' => 'Request a Consultation',
        'buttonUrl' => '/#contact',
        'links' => [
            [
                'key' => 'about',
                'num' => '01',
                'title' => 'About',
                'desc' => 'Engineering and building high-performance tents for over 70 years.',
                'url' => '/about/',
            ],
            [
                'key' => 'rd',
                'num' => '02',
                'title' => 'R&D',
                'desc' => 'An extension of your in-house R&D team, from concept to production-ready samples.',
                'url' => '/rd/',
            ],
            [
                'key' => 'strengths',
                'num' => '03',
                'title' => 'Strengths',
                'desc' => 'Founded in 1952, with a dedicated team from sketch to delivery.',
                'url' => '/strengths/',
            ],
            [
                'key' => 'services',
                'num' => '04',
                'title' => 'Services',
                'desc' => 'You focus on marketing and sales. We handle R&D, sourcing and manufacturing.',
                'url' => '/services/',
            ],
            [
                'key' => 'facilities',
                'num' => '05',
                'title' => 'Facilities',
                'desc' => 'Two wholly-owned facilities, approx. 400,000 tents a year.',
                'url' => '/facilities/',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Facilities 內頁
    |--------------------------------------------------------------------------
    */
    'facilitiesPage' => [
        'banner' => [
            'title' => 'Facilities',
            'intro' => 'Two wholly-owned facilities, approx. 400,000 tents a year.',
            'image' => '/images/facilities-banner.jpg',
            'imageAlt' => 'Camptec Vietnam production facilities',
        ],
        'intro' => [
            'eyebrow' => 'VIETNAM OPERATIONS',
            'title' => 'Resilient Vietnam Operations & Craftsmanship',
            'body' => 'To provide a resilient, 100% Vietnam-based manufacturing footprint with tariff advantages, Camptec operates two wholly-owned production facilities in Vietnam with a combined annual capacity of approximately 400,000 tents. Both facilities are designed to provide safe, bright, and well-organized working environments that foster workforce stability and low operator turnover. Retaining experienced, skilled sewers is essential for technical seam taping, complex cut-and-sew construction, and consistent batch quality. Backed by decades of lean manufacturing discipline and multi-stage QA/QC checkpoints co-developed with leading global outdoor brands, we ensure every shipment meets exacting international standards.',
        ],
        'plants' => [
            'eyebrow' => 'Production Footprint',
            'title' => 'Two Wholly-Owned Production Facilities',
            'items' => [
                [
                    'num' => '01',
                    'est' => 'EST. 1997',
                    'title' => 'Vietnam Facility 1 — Ho Chi Minh City',
                    'subtitle' => '100% Camptec-owned',
                    'desc' => 'Strategically located 30 minutes from Tan Son Nhat International Airport (SGN) and 10 minutes from downtown HCMC, with prime proximity to Saigon Ports. Anchored by a veteran workforce of skilled technical sewers specializing in complex tent construction and seam sealing.',
                ],
                [
                    'num' => '02',
                    'est' => 'EST. 2017',
                    'title' => 'Vietnam Facility 2 — Tien Giang Province',
                    'subtitle' => '100% Camptec-owned',
                    'desc' => 'Located 2 hours from Ho Chi Minh City, providing dedicated expansion capacity, modern production lines, and operational flexibility for large-scale brand programs.',
                ],
            ],
        ],
        'compliance' => [
            'eyebrow' => 'Compliance',
            'title' => 'Social Compliance, Sustainability & Supply Chain Security',
            'body' => 'At Camptec, operational excellence goes hand in hand with ethical and sustainable manufacturing. We uphold strict standards across human rights, workplace safety, fair compensation, and environmental management—consistently passing rigorous brand audits across both Vietnam facilities.',
            'items' => [
                [
                    'title' => 'Better Work',
                    'caption' => 'ILO / IFC',
                    'desc' => 'Demonstrating verified labor standards, safe working conditions, and constructive worker-management dialogue across our operations.',
                    'logo' => '/images/cert1.png',
                ],
                [
                    'title' => 'Higg FEM',
                    'caption' => 'Facility Environmental Module',
                    'desc' => 'Validating our quantitative environmental management, energy and water tracking, and chemical compliance programs.',
                    'logo' => '/images/cert2.png',
                ],
                [
                    'title' => 'C-TPAT Certified',
                    'caption' => 'Supply chain security',
                    'desc' => 'Ensuring end-to-end supply chain and cargo security protocols for reliable international exports.',
                    'logo' => '/images/cert3.png',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | R&D 內頁（Figma 2_R&D）
    |--------------------------------------------------------------------------
    */
    'rdPage' => [
        'banner' => [
            'title' => 'R&D',
            'intro' => 'An extension of your in-house R&D team, from concept to production-ready samples.',
            'image' => '/images/rd-banner.jpg',
            'imageAlt' => 'Close-up of sample sewing on technical tent fabric',
        ],
        'intro' => [
            'eyebrow' => 'Technical Capabilities',
            'title' => 'Dedicated R&D Center & Technical Capabilities',
            'body' => 'Widely recognized by global outdoor brand partners for its scale, speed, and technical capability, Camptec’s dedicated R&D department is equipped to prototype complex and unique shelter structures with accuracy and consistency.',
        ],
        'capabilities' => [
            [
                'num' => '01',
                'title' => 'CAD Engineering',
                'desc' => 'Advanced computer-aided design and pattern-generating tools translate complex 3D tent geometry into exact flat templates.',
                'image' => '/images/rd-cap-01.jpg',
                'imageAlt' => 'Engineer reviewing 3D tent CAD on a tablet',
            ],
            [
                'num' => '02',
                'title' => 'Pattern Making',
                'desc' => 'Veteran pattern makers refine pole curvature, sleeve angles, fabric tension, and reinforcement points for optimal structural stability.',
                'image' => '/images/rd-cap-02.jpg',
                'imageAlt' => 'Hands working with paper patterns on a cutting table',
            ],
            [
                'num' => '03',
                'title' => 'Sample Sewing',
                'desc' => 'Dedicated prototype sewers skilled in handling ultralight coated textiles, bar-tack reinforcements, and technical seam construction.',
                'image' => '/images/rd-cap-03.jpg',
                'imageAlt' => 'Sewing machine needle stitching technical outdoor fabric',
            ],
            [
                'num' => '04',
                'title' => 'Material Library',
                'desc' => 'Immediate in-house access to a comprehensive library of waterproof fabrics, coatings, poles, zippers, and hardware for rapid prototyping.',
                'image' => '/images/rd-cap-04.jpg',
                'imageAlt' => 'Waterproof fabric with water droplets',
            ],
        ],
        'sourcing' => [
            'eyebrow' => 'Material Sourcing',
            'title' => 'Agile Multi-Region Material Sourcing',
            'body' => 'Leveraging Taiwan’s world-class technical textile ecosystem alongside an extensive, vetted network of global fabric and component suppliers, we deliver agile multi-region material sourcing. Whether your program requires high-tenacity, lightweight technical textiles from leading Taiwanese mills or specialized components sourced globally to meet specific performance, compliance, and target price requirements, our team tailors optimal material solutions for every product line.',
            'image' => '/images/rd-sourcing.jpg',
            'imageAlt' => 'Hands inspecting fabric swatches on a light table',
        ],
        'collaboration' => [
            'eyebrow' => 'IP Confidentiality',
            'title' => 'Seamless Cross-Team Collaboration & Strict IP Confidentiality',
            'body' => 'In most programs, we collaborate closely with your team from the initial concept stage—turning design intent into production-ready samples on a reliable schedule while saving development overhead. Confidentiality is fundamental to how we work: we enforce strict intellectual property (IP) protocols that have earned the long-term trust of leading—and often competing—international outdoor brands.',
            'audience' => [
                [
                    'title' => 'For Designers',
                    'desc' => 'A reliable, detail-driven sample builder that brings sketches and 3D concepts to life.',
                ],
                [
                    'title' => 'For Product Managers',
                    'desc' => 'A dedicated development partner that keeps prototyping timelines and manufacturability on track.',
                ],
                [
                    'title' => 'For Material Procurement Teams',
                    'desc' => 'An agile sourcing engine connecting your specs to vetted mills and global component suppliers.',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Services 內頁
    |--------------------------------------------------------------------------
    */
    'servicesPage' => [
        'banner' => [
            'title' => 'Services',
            'intro' => 'You focus on marketing and sales. We handle R&D, sourcing and manufacturing.',
            'image' => '/images/service1.webp',
            'imageAlt' => 'Camptec collaborative ODM product development',
        ],
        'intro' => [
            'eyebrow' => 'OUR SERVICES',
            'title' => 'Collaborative ODM Solutions: Clear Division of Labor',
            'body' => 'Today, Camptec is leading the way in collaborative ODM solutions. Moving beyond traditional build-to-print OEM, we operate as an active development partner capable of co-developing products in part or in whole alongside your brand team. This creates a streamlined sample development cycle and a clear, efficient division of labor: your team stays focused on marketing, brand building, and sales, while Camptec handles the time-consuming, technically demanding product development and manufacturing work—saving your brand substantial R&D expenses and accelerating time to market.',
        ],
        'division' => [
            'roles' => [
                [
                    'num' => '01',
                    'title' => 'Your Brand Team',
                    'desc' => 'Stay focused on marketing, brand building, and sales—the work that grows your market presence.',
                ],
                [
                    'num' => '02',
                    'title' => 'Camptec',
                    'desc' => 'We handle the time-consuming, technically demanding product development and manufacturing work.',
                ],
            ],
        ],
        'scope' => [
            'eyebrow' => 'SERVICE SCOPE',
            'title' => 'Integrated Service Scope',
            'items' => [
                [
                    'num' => '01',
                    'title' => 'Collaborative ODM',
                    'desc' => 'Co-engineering new shelter concepts from early sketches, 3D geometry, and structural optimization through production-ready prototypes.',
                    'image' => '/images/service1.webp',
                    'imageAlt' => 'Collaborative ODM tent concept development',
                ],
                [
                    'num' => '02',
                    'title' => 'OEM Manufacturing',
                    'desc' => 'High-consistency mass production executed strictly to your tech packs, tolerances, and brand quality standards.',
                    'image' => '/images/service2.webp',
                    'imageAlt' => 'OEM tent manufacturing production line',
                ],
                [
                    'num' => '03',
                    'title' => 'Material Sourcing',
                    'desc' => 'Agile procurement across Taiwan’s technical textile mills and vetted international suppliers to hit performance and target margin goals.',
                    'image' => '/images/service3.webp',
                    'imageAlt' => 'Technical textile material sourcing',
                ],
                [
                    'num' => '04',
                    'title' => 'QA & Export',
                    'desc' => 'Multi-stage QA/QC inspections, custom brand packaging, and C-TPAT compliant export logistics from Vietnam to global destinations.',
                    'image' => '/images/service4.webp',
                    'imageAlt' => 'Quality assurance and export packaging',
                ],
            ],
        ],
        'value' => [
            'eyebrow' => 'Competitive Value',
            'title' => 'Delivering Competitive Value at Target Margins',
            'body' => 'Camptec is synonymous with innovation, dependable quality, and competitive value—delivering top-tier products at target price points that protect your margins and keep your brand a step ahead in the outdoor market.',
            'ctaLabel' => 'CONTACT US',
            'ctaUrl' => '/#contact',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Strengths 內頁（Figma 3_STRENGTHS）
    |--------------------------------------------------------------------------
    */
    'strengthsPage' => [
        'banner' => [
            'title' => 'Strengths',
            'intro' => 'Founded in 1952, with a dedicated team from sketch to delivery.',
            'image' => '/images/strengths-banner.jpg',
            'imageAlt' => 'Hands arranging paper sewing patterns on tent fabric',
        ],
        'intro' => [
            'eyebrow' => 'WHY CAMPTEC',
            'title' => 'Five Pillars That Lower Your Total Cost.',
            'ctaLabel' => 'CONTACT US',
            'ctaUrl' => '/#contact',
        ],
        'pillars' => [
            [
                'num' => '01',
                'title' => 'Company History',
                'desc' => 'A company’s longevity reflects decades of navigating market shifts and engineering countless outdoor products. Established in 1952, Camptec offers over 70 years of accumulated expertise across structural design, materials, market trends, product functionality, sampling, and mass production. We share these high-impact technical consultations with our partners free of charge—helping optimize your products from day one.',
            ],
            [
                'num' => '02',
                'title' => 'Company Scale',
                'desc' => 'Large-scale manufacturing unlocks far-reaching advantages—from competitive raw material purchasing power and high line efficiency to operator proficiency and priority support from upstream textile mills. With an annual production capacity of approximately 400,000 tents, Camptec handles both steady seasonal programs and unexpected volume surges with confidence and ease.',
            ],
            [
                'num' => '03',
                'title' => 'Designated Business Team',
                'desc' => 'OEM and ODM tent production is both labor- and brain-intensive, requiring daily oversight to execute every detail right. Camptec assigns a dedicated business and project team to every partner—big or small—to shepherd your products from initial sketch pad all the way to warehouse delivery. Acting as an attentive project concierge, we eliminate operational hassles so your team can focus on brand growth.',
            ],
            [
                'num' => '04',
                'title' => 'Lowest TCO',
                'desc' => 'Evaluating a manufacturing partner requires looking beyond initial unit quotes to Total Cost of Ownership (TCO)—which encompasses purchasing cost, warranty and repair claims, brand reputation damage from quality defects, lost sales, and the high cost of switching vendors. By delivering consistent, reliable build quality at competitive target price points, Camptec minimizes your overall TCO.',
            ],
            [
                'num' => '05',
                'title' => 'Respect for People',
                'desc' => 'Great products come from well-supported people working in safe, dignified environments. Across our facilities, you will find fair management, spacious sunlit workshops, and landscaped garden grounds. We take pride in providing an exemplary workplace that consistently passes rigorous audits by leading international brands—and we warmly invite partners to visit our facilities and inspect our operations firsthand.',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 首頁 R&D（區塊文案 + 能力卡片 01–04，左欄 01/03、右欄 02/04）
    |--------------------------------------------------------------------------
    */
    'rdIntro' => [
        'titleLines' => [
            'From Concept to',
            'Production-Ready Prototypes.',
        ],
        'body' => 'Acting as an extension of your internal team, our dedicated R&D center turns design intent into production-ready samples on schedule—reducing development overhead under strict IP confidentiality protocols trusted by leading, competing global brands.',
        'capabilitiesLabel' => 'R&D CAPABILITIES',
    ],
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
    'rdTentLayers' => [
        [
            'id' => 'rd-tent-fly',
            'image' => '/images/structure1.webp',
            'alt' => 'Tent outer fly layer',
            'z' => 'z-30',
        ],
        [
            'id' => 'rd-tent-inner',
            'image' => '/images/structure2.webp',
            'alt' => 'Tent inner tent and frame layer',
            'z' => 'z-20',
        ],
        [
            'id' => 'rd-tent-footprint',
            'image' => '/images/structure3.webp',
            'alt' => 'Tent footprint groundsheet layer',
            'z' => 'z-10',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 首頁 Strengths（區塊文案 + 01–05）
    |--------------------------------------------------------------------------
    */
    'strengthIntro' => [
        'title' => 'Five Pillars That Lower Your Total Cost.',
        'ctaLabel' => 'DISCOVER MORE',
        'ctaUrl' => '/strengths/',
    ],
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

    /*
    |--------------------------------------------------------------------------
    | 首頁 Services Band（區塊文案 + 01–04 Tab）
    |--------------------------------------------------------------------------
    */
    'servicesIntro' => [
        'ctaLabel' => 'DISCOVER MORE',
        'ctaUrl' => '/services/',
    ],
    'serviceItems' => [
        [
            'num' => '01',
            'tab' => 'ODM Development',
            'desc' => 'Co-engineering new shelter concepts from early sketches, 3D geometry, and structural optimization through production-ready prototypes.',
            'image' => '/images/service1.webp',
        ],
        [
            'num' => '02',
            'tab' => 'OEM Manufacturing',
            'desc' => 'High-consistency mass production executed strictly to your tech packs, tolerances, and brand quality standards.',
            'image' => '/images/service2.webp',
        ],
        [
            'num' => '03',
            'tab' => 'Material Sourcing',
            'desc' => 'Agile procurement across Taiwan’s technical textile mills and vetted international suppliers to hit performance and target margin goals.',
            'image' => '/images/service3.webp',
        ],
        [
            'num' => '04',
            'tab' => 'QA & Export',
            'desc' => 'Multi-stage QA/QC inspections, custom brand packaging, and C-TPAT compliant export logistics from Vietnam to global destinations.',
            'image' => '/images/service4.webp',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 首頁 Facilities（地圖據點 + 認證標章）
    |--------------------------------------------------------------------------
    */
    'facilityIntro' => [
        'title' => 'From Taiwan HQ to Vietnam Production',
        'capacity' => '400,000',
        'capacityUnit' => '/YR',
        'capacityDesc' => "Approx. annual capacity · Vietnam\n100% owned · Tariff advantage",
        'map' => '/images/facilities-map.png',
        'mapAlt' => 'Camptec facilities map: Taoyuan HQ, Ho Chi Minh City, and Tien Giang',
        'complianceLabel' => 'Social Compliance, Sustainability & Supply Chain Security',
        'ctaLabel' => 'DISCOVER MORE',
        'ctaUrl' => '/facilities/',
    ],
    'facilityLocations' => [
        [
            'num' => '01',
            'title' => 'Taoyuan HQ, Taiwan',
            'est' => 'EST. 1952',
            'desc' => 'R&D, sourcing and sampling hub · 20 min from TPE',
        ],
        [
            'num' => '02',
            'title' => 'Ho Chi Minh City',
            'est' => 'EST. 1997',
            'desc' => 'SGN 30 min · Downtown 10 min · Near Saigon Ports',
        ],
        [
            'num' => '03',
            'title' => 'Tien Giang',
            'est' => 'EST. 2017',
            'desc' => '2 hrs from HCMC · Dedicated expansion capacity',
        ],
    ],
    'facilityCerts' => [
        [
            'name' => 'Better Work',
            'caption' => 'Labor standards',
            'logo' => '/images/cert1.png',
        ],
        [
            'name' => 'Higg FEM',
            'caption' => 'Environmental management',
            'logo' => '/images/cert2.png',
        ],
        [
            'name' => 'C-TPAT',
            'caption' => 'Supply chain security',
            'logo' => '/images/cert3.png',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 首頁 Contact（背景圖＋區塊文案；電話／信箱仍用 contactInfo）
    |--------------------------------------------------------------------------
    */
    'contactSection' => [
        'image' => '/images/bg-contact.webp',
        'titleLines' => [
            'Ready to Develop',
            'Your Next Tent',
            'Project?',
        ],
        'body' => 'From complimentary technical consultations and rapid prototyping in Taiwan to tariff-advantaged mass production in Vietnam, our dedicated teams are ready to support your brand.',
        'formTitle' => 'Send an inquiry',
        'submitLabel' => 'START A PROJECT',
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
];
