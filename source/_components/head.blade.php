<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
@php
    $pageTitle = $page->title ? $page->title . ' | ' . $page->siteName : $page->siteName;
    $pageDescription = $page->description ?? $page->siteDescription;
    // canonical／og 需要完整網址；config.php 的 siteUrl 留空時就不輸出這幾個標籤
    $siteUrl = rtrim($page->siteUrl ?? '', '/');
    $pagePath = '/' . trim($page->getPath(), '/');
    $canonicalUrl = $siteUrl . ($pagePath === '/' ? '/' : $pagePath . '/');
    $features = $page->asArray($page->features ?? []);
    $useLenis = ($features['lenis'] ?? true) !== false;
    $useSwiper = ($features['swiper'] ?? true) !== false;
    $useFancybox = ($features['fancybox'] ?? true) !== false;
@endphp
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDescription }}">
@if ($siteUrl)
<link rel="canonical" href="{{ $canonicalUrl }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:image" content="{{ $siteUrl }}{{ $page->ogImage ?? '/images/og.jpg' }}">
@endif
<meta property="og:type" content="website">
<meta property="og:locale" content="en_US">
<meta property="og:site_name" content="{{ $page->siteName }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
<meta name="twitter:card" content="summary_large_image">

<link rel="icon" type="image/png" href="/favicon.png?v=2" sizes="32x32">
<link rel="icon" type="image/png" href="/images/favicon.png?v=2" sizes="32x32">
<link rel="shortcut icon" type="image/png" href="/favicon.png?v=2">
<link rel="apple-touch-icon" href="/images/favicon.png?v=2">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
{{-- 字重精簡：常用 400/500/600/700；新站若 Figma 還要 italic 再加回來 --}}
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet" />
@if ($useSwiper)
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11.2.10/swiper-bundle.min.css" />
@endif
@if ($useFancybox)
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0.36/dist/fancybox/fancybox.css" />
@endif
@if ($useLenis)
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lenis@1.3.27/dist/lenis.css" />
@endif

@viteRefresh()
<link rel="stylesheet" href="{{ vite('source/_assets/css/main.css', '/static') }}">

{{-- CDN 一律鎖版 + defer，避免 @latest 某天改壞全站、並減少阻塞 --}}
<script defer src="https://cdn.jsdelivr.net/npm/lucide@0.474.0/dist/umd/lucide.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js"></script>
@if ($useSwiper)
<script defer src="https://cdn.jsdelivr.net/npm/swiper@11.2.10/swiper-bundle.min.js"></script>
@endif
@if ($useFancybox)
<script defer src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0.36/dist/fancybox/fancybox.umd.js"></script>
@endif
@if ($useLenis)
<script defer src="https://cdn.jsdelivr.net/npm/lenis@1.3.27/dist/lenis.min.js"></script>
@endif

<script defer type="module" src="{{ vite('source/_assets/js/main.js', '/static') }}"></script>
