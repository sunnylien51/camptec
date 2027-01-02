@extends('_layouts.main')

@section('body')
@php
    $heroSlides = array_map(
        fn ($item) => $page->asArray($item),
        $page->asArray($page->heroSlides ?? [])
    );
    $heroIntro = $page->asArray($page->heroIntro ?? []);
    $totalSlides = max(count($heroSlides), 1);
    $totalFormatted = str_pad((string) $totalSlides, 2, '0', STR_PAD_LEFT);
@endphp

<main class="w-full flex flex-col">
    {{-- ----------------------------------------------------------------------
         ★ SECTION · Hero - 首頁主視覺輪播
         ---------------------------------------------------------------------- --}}
    <section id="hero" class="relative z-0 w-full h-[calc(100svh-76px)] lg:h-[calc(100svh-92px)] min-h-[520px] max-h-[820px] bg-main1-deep select-none cursor-grab active:cursor-grabbing touch-pan-y">
        {{-- 媒體／文案裁切在內層；紙邊要往下疊進 about，不能被 section overflow 裁掉 --}}
        <div class="absolute inset-0 z-0 overflow-hidden">
            <div id="hero-slideshow" class="absolute inset-0 z-0 w-full h-full overflow-hidden">
                <div data-hero-parallax class="absolute left-0 top-[-12%] w-full h-[130%] will-change-transform">
                    @foreach ($heroSlides as $index => $slide)
                        @php
                            $heroDesktop = $slide['image'] ?? '';
                            $heroMobile = $slide['imageMobile'] ?? $heroDesktop;
                        @endphp
                        <div
                            class="hero-slide absolute inset-0 w-full h-full overflow-hidden {{ $index === 0 ? 'opacity-100 pointer-events-auto z-[2]' : 'opacity-0 pointer-events-none z-[1]' }}"
                            data-slide-index="{{ $index }}"
                        >
                            <div
                                class="hero-slide-img w-full h-full bg-cover bg-center will-change-transform"
                                style="--hero-img-mobile: url('{{ $heroMobile }}'); --hero-img-desktop: url('{{ $heroDesktop }}');"
                                aria-hidden="true"
                            ></div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Gradient Overlay（壓在圖片上、文字下方；左→右對齊內頁 banner） --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[5] bg-gradient-to-r from-main1-deep/90 via-main1-deep/40 to-main1-deep/15"></div>

            {{-- Content（pointer-events-none 讓整個 Hero 區域皆可直接滑鼠拖曳換圖） --}}
            <div class="pointer-events-none absolute inset-0 z-10">
                <div class="layout-grid h-full content-end gap-y-5 lg:gap-y-7 pb-10 md:pb-14 lg:pb-20 pt-20">
                    <h1 class="col-span-12 text-h1 text-white" data-aos="fade-up" data-aos-offset="0" data-aos-anchor="#hero">
                        {!! nl2br(e($heroIntro['title'] ?? '')) !!}
                    </h1>

                    <p class="col-span-12 lg:col-span-5 text-b2 text-white/85" data-aos="fade-up" data-aos-delay="100" data-aos-offset="0" data-aos-anchor="#hero">
                        {{ $heroIntro['body'] ?? '' }}
                    </p>

                    <div class="col-span-12 flex items-end justify-between pt-1" data-aos="fade-up" data-aos-delay="200" data-aos-offset="0" data-aos-anchor="#hero">
                        <div class="flex items-center gap-5" aria-label="Hero carousel progress">
                            <span id="hero-slide-current" class="text-h3 text-white tabular-nums">01</span>
                            <div class="relative w-[140px] md:w-[200px] h-[2px] bg-white/30 overflow-hidden">
                                <div id="hero-slide-progress" class="absolute left-0 top-0 h-full bg-white transition-all duration-500 ease-out" style="width: {{ round(100 / $totalSlides, 2) }}%;"></div>
                            </div>
                            <span class="text-b3 text-white/60 tabular-nums">/ {{ $totalFormatted }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 紙邊掛在 hero 底、z 高於色遮；data-edge-grow：未捲動時高度 0，hero 才會真正滿版 --}}
        <div data-paper-edge data-edge-grow data-fill="bg" data-anchor="bottom" data-source="#hero"></div>
    </section>

    {{-- ----------------------------------------------------------------------
         ★ SECTION · About - 首頁關於我們
         ---------------------------------------------------------------------- --}}
    @php
        $aboutIntro = $page->asArray($page->aboutIntro ?? []);
        $aboutStats = array_map(
            fn ($item) => $page->asArray($item),
            $page->asArray($page->aboutStats ?? [])
        );
        $aboutParagraphs = $page->splitParagraphs($aboutIntro['body'] ?? '');
    @endphp
    <section id="about" class="relative z-[2] w-full bg-bg pt-16 pb-20 md:pt-20 md:pb-28 lg:pt-[120px] lg:pb-[200px]">
        <div class="layout-grid gap-y-12 md:gap-y-16 lg:gap-y-[100px] items-center">
            {{-- Intro：手機直向圖上文下；桌機圖 1–5、空 6、文 7–12 --}}
            <div class="col-span-12 lg:col-span-5 relative overflow-hidden" data-aos="fade-right">
                <div class="w-full h-[280px] md:h-[420px] lg:h-[624px]">
                    <img
                        src="{{ $aboutIntro['image'] ?? '/images/about_index.jpg' }}"
                        alt=""
                        class="w-full h-full object-cover object-center"
                    >
                </div>
            </div>

            <div class="col-span-12 lg:col-start-7 lg:col-span-6 flex flex-col gap-6 md:gap-8 items-start min-w-0">
                <div class="section-head w-full">
                    <div class="section-eyebrow" data-aos="fade-up">
                        <span>01</span>
                        <span class="section-eyebrow-line" aria-hidden="true"></span>
                        <span>ABOUT</span>
                    </div>
                    <h2 class="text-h2 text-main1" data-aos="fade-up" data-aos-delay="50">
                        {{ $aboutIntro['title'] ?? '' }}
                    </h2>
                </div>

                <div class="text-b1 text-gray5 flex flex-col gap-4" data-aos="fade-up" data-aos-delay="100">
                    @foreach ($aboutParagraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>

            {{-- 數字區：列用 12 欄對齊隔線；sticky 圖整區左右置中 --}}
            <div id="about-stats" class="col-span-12 relative" data-aos="fade-up">
                <div class="pointer-events-none absolute inset-0 z-20 hidden md:flex md:justify-center md:items-start">
                    <div class="about-stats-photo relative sticky top-[calc(50vh-91px)] w-[200px] lg:w-[240px] aspect-[260/182] h-auto shrink-0 overflow-hidden shadow-[0_12px_40px_rgba(27,58,58,0.15)]">
                        @foreach ($aboutStats as $index => $row)
                            <img
                                src="{{ $row['image'] }}"
                                alt=""
                                data-about-photo="{{ $index }}"
                                class="about-stats-photo-img absolute inset-0 w-full h-full object-cover object-center {{ $index === 0 ? 'is-active' : '' }}"
                            >
                        @endforeach
                    </div>
                </div>

                <div class="relative z-10 flex flex-col w-full">
                    @foreach ($aboutStats as $index => $row)
                        <div
                            class="about-stats-row border-t border-main1/20 py-5 md:py-6 lg:py-7 grid grid-cols-1 md:grid-cols-12 md:gap-x-8 lg:gap-x-10 md:items-center {{ $index === 0 ? 'is-active' : '' }}"
                            data-about-row="{{ $index }}"
                        >
                            <div class="md:col-span-5 flex flex-wrap md:flex-nowrap items-start gap-x-3 gap-y-1 md:gap-x-3 lg:gap-x-4 min-w-0">
                                <span class="about-stats-serial text-b3 text-main2 shrink-0 w-5 md:w-8 lg:w-[60px] pt-3">{{ $index + 1 }}</span>
                                <span class="about-stats-num text-d1 text-main1 whitespace-nowrap">{{ $row['num'] }}</span>
                                <span class="about-stats-label text-b3 text-main2 shrink-0 whitespace-nowrap pt-3 ml-auto md:ml-0">{{ $row['label'] }}</span>
                            </div>
                            <div class="hidden md:block md:col-start-7 md:col-span-3 min-w-0" aria-hidden="true"></div>
                            <p class="about-stats-desc text-b2 text-main1 md:col-start-10 md:col-span-4 mt-3 md:mt-0 min-w-0">{{ $row['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ----------------------------------------------------------------------
         ★ SECTION · R&D - 首頁研發能力
         ---------------------------------------------------------------------- --}}
    @php
        $rdIntro = $page->asArray($page->rdIntro ?? []);
        $rdCapabilities = array_map(
            fn ($item) => $page->asArray($item),
            $page->asArray($page->rdCapabilities ?? [])
        );
        $rdTentLayers = [
            ['id' => 'rd-tent-fly', 'image' => '/images/structure1.webp', 'z' => 'z-30'],
            ['id' => 'rd-tent-inner', 'image' => '/images/structure2.webp', 'z' => 'z-20'],
            ['id' => 'rd-tent-footprint', 'image' => '/images/structure3.webp', 'z' => 'z-10'],
        ];
        $rdLeftCards = [];
        $rdRightCards = [];
        foreach ($rdCapabilities as $i => $card) {
            $card['_ord'] = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
            if ($i % 2 === 0) {
                $rdLeftCards[] = $card;
            } else {
                $rdRightCards[] = $card;
            }
        }
        $rdCapTotal = str_pad((string) max(count($rdCapabilities), 1), 2, '0', STR_PAD_LEFT);
    @endphp
    <section id="rd" class="relative z-[3] w-full bg-main1 text-white py-20 lg:py-[120px]">
        <div data-paper-edge data-fill="main1"></div>
        {{-- Subtle Engineering Grid Pattern --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-0"
            style="background-image: linear-gradient(to right, rgba(112, 172, 178, 0.04) 1px, transparent 1px), linear-gradient(to bottom, rgba(112, 172, 178, 0.04) 1px, transparent 1px); background-size: 28px 28px;"
        ></div>

        <div class="layout-grid relative z-10 gap-y-16 lg:gap-y-[100px] overflow-x-clip">
            {{-- Opener：eyebrow + H2 全寬；intro 7–12 --}}
            <div class="col-span-12 section-head">
                <div class="section-eyebrow" data-aos="fade-up">
                    <span>02</span>
                    <span class="section-eyebrow-line" aria-hidden="true"></span>
                    <span>R&D CENTER</span>
                </div>
                <h2 class="text-d2 text-white" data-aos="fade-up" data-aos-delay="50">
                    {!! nl2br(e($rdIntro['title'] ?? '')) !!}
                </h2>
            </div>

            <p class="col-span-12 lg:col-start-7 lg:col-span-6 text-b1 text-white/85" data-aos="fade-up" data-aos-delay="100">
                {{ $rdIntro['body'] ?? '' }}
            </p>

            <div class="col-span-12 flex items-center justify-between pb-6 border-b border-white/20" data-aos="fade-up">
                <span class="text-b3 text-main2">R&D CAPABILITIES</span>
                <span class="text-b3 text-white/70">01 — {{ $rdCapTotal }}</span>
            </div>

            {{-- 卡片 1–3／帳篷 4–9／卡片 10–12 --}}
            <div id="rd-orbit" class="col-span-12 grid grid-cols-1 lg:grid-cols-12 lg:gap-x-10 items-start">
                <div class="lg:col-span-3 flex flex-col gap-8 lg:gap-[240px] order-2 lg:order-1">
                    @foreach ($rdLeftCards as $card)
                        <article class="rd-scroll-card group relative h-[420px] lg:h-[480px] rounded-[4px] overflow-hidden flex flex-col justify-end items-start gap-3 p-6 pb-7 will-change-[transform,opacity]">
                            <div aria-hidden="true" class="absolute inset-0 pointer-events-none">
                                <img
                                    src="{{ $card['image'] }}"
                                    alt="{{ $card['title'] }}"
                                    class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105"
                                >
                                <div class="absolute inset-0 bg-gradient-to-b from-main1/0 from-[18%] via-main1/90 via-50% to-main1"></div>
                            </div>
                            <span class="relative z-10 text-h2 text-main3">{{ $card['_ord'] }}</span>
                            <h3 class="relative z-10 text-h3 text-white">{{ $card['title'] }}</h3>
                            <p class="relative z-10 text-b2 text-white/90 line-clamp-4">{{ $card['desc'] }}</p>
                        </article>
                    @endforeach
                </div>

                <div class="lg:col-span-6 lg:sticky lg:top-32 flex flex-col items-center justify-center py-16 lg:py-24 order-1 lg:order-2">
                    <div id="rd-tent-stack" class="relative w-full max-w-[420px] lg:max-w-[37vw] aspect-[3/2] mx-auto">
                        @foreach ($rdTentLayers as $layer)
                            <img
                                id="{{ $layer['id'] ?? '' }}"
                                src="{{ $layer['image'] ?? '' }}"
                                alt=""
                                class="absolute inset-0 {{ $layer['z'] ?? 'z-10' }} w-full h-full object-contain will-change-transform"
                                aria-hidden="true"
                            >
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-3 flex flex-col gap-8 lg:gap-[240px] lg:pt-[320px] order-3">
                    @foreach ($rdRightCards as $card)
                        <article class="rd-scroll-card group relative h-[420px] lg:h-[480px] rounded-[4px] overflow-hidden flex flex-col justify-end items-start gap-3 p-6 pb-7 will-change-[transform,opacity]">
                            <div aria-hidden="true" class="absolute inset-0 pointer-events-none">
                                <img
                                    src="{{ $card['image'] }}"
                                    alt="{{ $card['title'] }}"
                                    class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105"
                                >
                                <div class="absolute inset-0 bg-gradient-to-b from-main1/0 from-[18%] via-main1/90 via-50% to-main1"></div>
                            </div>
                            <span class="relative z-10 text-h2 text-main3">{{ $card['_ord'] }}</span>
                            <h3 class="relative z-10 text-h3 text-white">{{ $card['title'] }}</h3>
                            <p class="relative z-10 text-b2 text-white/90 line-clamp-4">{{ $card['desc'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Strengths - 首頁五大優勢
         ---------------------------------------------------------------------- --}}
    @php
        $strengthsPageIntro = $page->asArray(($page->asArray($page->strengthsPage ?? []))['intro'] ?? []);
        $strengthItems = array_map(
            fn ($item) => $page->asArray($item),
            $page->asArray($page->strengthItems ?? [])
        );
    @endphp
    <section id="strengths" class="relative z-[4] w-full bg-bg py-20 lg:py-[160px]">
        <div data-paper-edge></div>
        <div class="layout-grid items-start gap-y-12 lg:gap-y-0">
            {{-- 左 1–5 sticky；空第 6 欄 --}}
            <div class="col-span-12 lg:col-span-5 lg:sticky lg:top-28 flex flex-col gap-10 items-start" data-aos="fade-up">
                <div class="section-head w-full">
                    <div class="section-eyebrow">
                        <span>03</span>
                        <span class="section-eyebrow-line" aria-hidden="true"></span>
                        <span>WHY CAMPTEC</span>
                    </div>
                    <h2 class="text-h2 text-main1">
                        {{ $strengthsPageIntro['title'] ?? '' }}
                    </h2>
                </div>


                <a href="/strengths/" class="btn-outline">
                    <span>DISCOVER MORE</span>
                    <i data-lucide="arrow-right" class="w-5 h-5" aria-hidden="true"></i>
                </a>
            </div>

            {{-- 右 7–12：序號第 7 欄、標題／說明從第 8 欄 --}}
            <div id="strengths-list" class="col-span-12 lg:col-start-7 lg:col-span-6 flex flex-col" data-aos="fade-up" data-aos-delay="100">
                @foreach ($strengthItems as $index => $item)
                    <article class="strength-row flex flex-col lg:flex-row lg:gap-x-10 py-8 items-start">
                        <span class="text-b3 text-main2 shrink-0 lg:w-10 pt-1">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="flex flex-col gap-3 mt-2 lg:mt-0 min-w-0">
                            <h3 class="text-h3 text-main1">{{ $item['title'] }}</h3>
                            <p class="text-b2 text-gray5">{{ $item['desc'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Services - 首頁服務分頁
         ---------------------------------------------------------------------- --}}
    @php
        $serviceItems = array_slice(array_map(
            fn ($item) => $page->asArray($item),
            $page->asArray($page->serviceItems ?? [])
        ), 0, 5);
        $servicesJson = array_map(function ($item) {
            return [
                'title' => $item['title'] ?? '',
                'desc' => $item['desc'] ?? '',
            ];
        }, $serviceItems);
    @endphp
    {{-- Services：一般區塊高度；點擊 tab 切換（不做頁面滾動釘住）；首頁最多 5 筆 --}}
    <section
        id="services"
        class="relative w-full bg-main1-deep min-h-[100svh] flex flex-col overflow-hidden select-none cursor-grab active:cursor-grabbing"
        data-services-count="{{ count($serviceItems) }}"
        aria-roledescription="carousel"
    >
        <div id="services-slideshow" class="absolute inset-0 z-0 overflow-hidden" aria-hidden="true">
            @foreach ($serviceItems as $index => $item)
                <div
                    class="services-slide absolute inset-0 w-full h-full overflow-hidden {{ $index === 0 ? 'opacity-100 z-[2]' : 'opacity-0 z-[1]' }}"
                    data-services-slide="{{ $index }}"
                >
                    <div
                        class="services-slide-img w-full h-full bg-cover bg-center will-change-transform"
                        style="background-image: url('{{ $item['image'] }}');"
                    ></div>
                </div>
            @endforeach
            <div class="absolute inset-0 z-[5] bg-gradient-to-r from-[#0F2424]/90 to-[#0F2424]/15"></div>
            <div class="absolute inset-0 z-[5] bg-gradient-to-b from-transparent from-40% to-[#0F2626]/70"></div>
        </div>

        <div class="relative z-10 layout-grid flex-1 grid-rows-[1fr_auto] gap-y-12 pt-16 lg:pt-20 pb-12 lg:pb-16">
            <div
                id="services-panel"
                class="col-span-12 lg:col-span-6 flex flex-col justify-between gap-10 min-h-0 h-full items-start pb-6 lg:pb-12"
                role="tabpanel"
                aria-labelledby="services-tab-0"
            >
                <div id="services-panel-copy" class="section-head w-full">
                    <div class="section-eyebrow">
                        <span>04</span>
                        <span class="section-eyebrow-line" aria-hidden="true"></span>
                        <span>OUR SERVICES</span>
                    </div>
                    <div class="w-full flex flex-col gap-4 items-start">
                        <h2 id="services-title" class="text-h1 text-bg">
                            {{ $serviceItems[0]['title'] ?? '' }}
                        </h2>
                        <p id="services-desc" class="text-b2 text-bg/90 max-w-[600px]">
                            {{ $serviceItems[0]['desc'] ?? '' }}
                        </p>
                    </div>
                </div>
                <a href="/services/" class="btn-light pointer-events-auto cursor-pointer">
                    <span>DISCOVER MORE</span>
                    <i data-lucide="arrow-right" class="w-5 h-5" aria-hidden="true"></i>
                </a>
            </div>

            <div class="col-span-12 min-w-0 flex flex-col gap-5">
                {{-- 手機：橫滑；md+：均分（最多 5 筆） --}}
                <div id="services-tabs-viewport" class="services-tabs-viewport w-full min-w-0 overflow-x-auto overscroll-x-contain md:overflow-visible">
                    <div
                        id="services-tabs"
                        class="flex flex-nowrap gap-x-8 w-max md:w-full md:gap-x-4 lg:gap-x-10"
                        role="tablist"
                        aria-label="Our services"
                    >
                        @foreach ($serviceItems as $index => $item)
                            @php $isActive = $index === 0; @endphp
                            <button
                                type="button"
                                role="tab"
                                id="services-tab-{{ $index }}"
                                aria-selected="{{ $isActive ? 'true' : 'false' }}"
                                aria-controls="services-panel"
                                data-services-tab="{{ $index }}"
                                class="services-tab group shrink-0 w-[70vw] max-w-[260px] md:w-auto md:max-w-none md:flex-1 md:min-w-0 md:shrink flex gap-2.5 md:gap-2 lg:gap-3.5 items-center min-w-0 text-left cursor-pointer relative z-10 {{ $isActive ? 'is-active' : '' }}"
                            >
                                <span class="services-tab-num text-b3 shrink-0">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="services-tab-label text-b1 leading-[1.6]">{{ $item['title'] ?? '' }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
                <div class="services-progress w-full" aria-hidden="true">
                    <div id="services-progress-fill" class="services-progress-fill"></div>
                </div>
            </div>
        </div>

        <script type="application/json" id="services-data">{!! json_encode($servicesJson, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    </section>

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Facilities - 地圖與認證標章
         ---------------------------------------------------------------------- --}}
    @php
        $facilityIntro = $page->asArray($page->facilityIntro ?? []);
        $facilityLocations = array_map(
            fn ($item) => $page->asArray($item),
            $page->asArray($page->facilityLocations ?? [])
        );
        $facilityCerts = array_map(
            fn ($item) => $page->asArray($item),
            $page->asArray($page->facilityCerts ?? [])
        );
    @endphp
    <section id="facilities" class="w-full bg-main1-deep py-20 lg:py-[140px]">
        <div class="layout-grid gap-y-12 lg:gap-y-16 items-start">
            {{-- 文字 1–6／地圖 7–12 --}}
            <div class="col-span-12 lg:col-span-5 flex flex-col gap-16 lg:gap-20 items-start" data-aos="fade-up">
                <div class="section-head w-full">
                    <div class="section-eyebrow">
                        <span>04</span>
                        <span class="section-eyebrow-line" aria-hidden="true"></span>
                        <span>FACILITIES</span>
                    </div>
                    <h2 class="text-h1 text-bg">{{ $facilityIntro['title'] ?? '' }}</h2>
                </div>

                <div class="w-full flex flex-col">
                    @foreach ($facilityLocations as $index => $loc)
                        @php
                            $isLastLoc = $index === count($facilityLocations) - 1;
                            $locYear = $loc['year'] ?? '';
                        @endphp
                        <div class="w-full flex gap-5 md:gap-6 items-stretch">
                            <div class="shrink-0 flex flex-col items-start">
                                <span class="text-h4 text-main2 tabular-nums leading-none">{{ $locYear }}</span>
                                @if (!$isLastLoc)
                                    <span class="mt-5 self-center w-px flex-1 min-h-16 bg-bg/20" aria-hidden="true"></span>
                                @endif
                            </div>
                            <div class="min-w-0 flex flex-col gap-1 {{ $isLastLoc ? '' : 'pb-14' }}">
                                <span class="text-h4 text-bg leading-none">{{ $loc['title'] ?? '' }}</span>
                                <p class="text-b2 text-bg/60">{{ $loc['desc'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-span-12 lg:col-start-7 lg:col-span-6 min-w-0 flex justify-center lg:justify-end" data-aos="fade-up" data-aos-delay="100">
                <img
                    src="{{ $facilityIntro['map'] ?? '/images/facilities-map.png' }}"
                    alt=""
                    class="w-full h-auto object-contain"
                    width="613"
                    height="748"
                    loading="lazy"
                >
            </div>

            {{-- Compliance certs --}}
            <div
                class="col-span-12 bg-main1 flex flex-col md:flex-row md:items-center gap-8 md:gap-12 px-6 py-8 md:px-12 md:py-10"
                data-aos="fade-up"
                data-aos-delay="120"
            >
                <p class="text-b3 text-bg/70 md:w-[220px] md:shrink-0">
                    Social Compliance, Sustainability & Supply Chain Security
                </p>
                <div class="w-full flex flex-col md:flex-row flex-1 min-w-0">
                    @foreach ($facilityCerts as $cert)
                        <div class="flex-1 min-w-0 flex flex-col items-center gap-3.5 px-4 py-4 md:py-1">
                            <div class="h-[58px] w-full max-w-[168px] flex items-end justify-center">
                                <img
                                    src="{{ $cert['logo'] }}"
                                    alt="{{ $cert['name'] ?? '' }}"
                                    class="max-h-[58px] w-auto max-w-full object-contain"
                                    loading="lazy"
                                >
                            </div>
                            <span class="text-b3 text-main2 text-center">{{ $cert['caption'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-span-12" data-aos="fade-up" data-aos-delay="150">
                <a href="/facilities/" class="btn-outline-light">
                    <span>DISCOVER MORE</span>
                    <i data-lucide="arrow-right" class="w-5 h-5" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>

    @include('_components.contact-section', [
        'eyebrowNum' => '06',
        'eyebrow' => 'START A PROJECT',
        'formAction' => '/contact/',
        'sectionId' => 'contact',
    ])
</main>
@endsection
