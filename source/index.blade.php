@extends('_layouts.main')

@section('body')
@php
    $heroSlides = [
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
    ];
    $totalSlides = count($heroSlides);
    $totalFormatted = str_pad((string) $totalSlides, 2, '0', STR_PAD_LEFT);
@endphp

<main class="w-full flex flex-col">
    {{-- 01_Hero --}}
    <section id="hero" class="relative w-full h-[calc(100svh-76px)] lg:h-[calc(100svh-92px)] min-h-[520px] max-h-[820px] bg-main1-deep overflow-hidden select-none cursor-grab active:cursor-grabbing">
        {{-- Slideshow Layer（Codrops Demo 6 左右水平拉伸轉場） --}}
        <div id="hero-slideshow" class="absolute inset-0 z-0 w-full h-full overflow-hidden">
            @foreach ($heroSlides as $index => $slide)
                <div
                    class="hero-slide absolute inset-0 w-full h-full overflow-hidden {{ $index === 0 ? 'opacity-100 pointer-events-auto z-[2]' : 'opacity-0 pointer-events-none z-[1]' }}"
                    data-slide-index="{{ $index }}"
                >
                    <div
                        class="hero-slide-img w-full h-full bg-cover bg-center will-change-transform"
                        style="background-image: url('{{ $slide['image'] }}');"
                        role="img"
                        aria-label="{{ $slide['alt'] }}"
                    ></div>
                </div>
            @endforeach
        </div>

        {{-- Gradient Overlay（壓在圖片上、文字下方的深色漸層遮罩） --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[5] bg-gradient-to-b from-[#0E1F1F]/0 to-[#0E1F1F]/75"></div>

        {{-- Content（pointer-events-none 讓整個 Hero 區域皆可直接滑鼠拖曳換圖） --}}
        <div class="pointer-events-none absolute inset-0 z-10">
            <div class="layout-grid lg:max-w-none h-full flex-col items-start justify-end gap-5 lg:gap-7 pb-10 md:pb-14 lg:pb-20 pt-20">
                <h1 class="text-h1 text-white" data-aos="fade-up" data-aos-offset="0" data-aos-anchor="#hero">
                    Engineering<br>
                    high-performance tents<br>
                    since 1952.
                </h1>

                <p class="text-b2 text-white/85 max-w-[500px]" data-aos="fade-up" data-aos-delay="100" data-aos-offset="0" data-aos-anchor="#hero">
                    Your trusted OEM and collaborative ODM partner—bridging Taiwan R&amp;D innovation with 100% Vietnam-owned large-scale manufacturing.
                </p>

                <div class="w-full flex items-end justify-between pt-1" data-aos="fade-up" data-aos-delay="200" data-aos-offset="0" data-aos-anchor="#hero">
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
    </section>

    {{-- 02_About --}}
    <section id="about" class="w-full bg-bg pt-20 pb-28 lg:pt-[120px] lg:pb-[160px]">
        <div class="w-full flex flex-col lg:flex-row items-center gap-20 lg:gap-0">
            {{-- Left Bleed Image + Overlap Droplets Inset --}}
            <div class="relative w-full lg:w-[42vw] shrink-0" data-aos="fade-right">
                <div class="w-full h-[460px] md:h-[580px] lg:h-[736px] overflow-hidden">
                    <img
                        src="/images/about_index.jpg"
                        alt="Outdoor camping tent fabric in forest"
                        class="w-full h-full object-cover object-center"
                    >
                </div>

                <div
                    class="absolute -bottom-10 right-6 md:right-10 lg:-bottom-[56px] lg:-right-[70px] w-[160px] h-[176px] md:w-[190px] md:h-[210px] lg:w-[220px] lg:h-[242px] border-8 border-bg bg-bg overflow-hidden"
                    data-aos="fade-up"
                    data-aos-delay="150"
                >
                    <img
                        src="/images/about_droplets.png"
                        alt="Waterproof tent fabric droplets detail"
                        class="w-full h-full object-cover object-center"
                    >
                </div>
            </div>

            {{-- Right Copy & Key Highlights --}}
            <div class="w-full lg:w-auto lg:flex-1 min-w-0 px-6 md:px-12 lg:px-32 flex flex-col gap-8 lg:gap-10 items-start">
                <div class="flex items-center gap-2" data-aos="fade-up">
                    <span class="text-b3 text-main2">01</span>
                    <span class="w-10 h-px bg-main2" aria-hidden="true"></span>
                    <span class="text-b3 text-main2">ABOUT</span>
                </div>

                <h2 class="text-h1 text-main1" data-aos="fade-up" data-aos-delay="50">
                    Seven Decades of Precision Tent Manufacturing
                </h2>

                <div class="text-b1 text-gray5 flex flex-col gap-4" data-aos="fade-up" data-aos-delay="100">
                    <p>
                        Founded in Taiwan in 1952, Camptec has spent over 70 years engineering and manufacturing high-performance tents for 30+ leading outdoor brands across North America, Europe, and Japan.
                    </p>
                    <p>
                        Moving beyond build-to-print OEM, our collaborative ODM model creates a clear division of labor: your team focuses on marketing and sales while Camptec handles R&amp;D, global material sourcing, and precision manufacturing—cutting development overhead and accelerating time to market.
                    </p>
                </div>

                <div class="w-full pt-4 lg:pt-6 grid grid-cols-1 md:grid-cols-3 gap-8" data-aos="fade-up" data-aos-delay="150">
                    <div class="flex flex-col gap-2 items-start">
                        <div class="flex flex-col gap-1.5 items-start">
                            <span class="text-h2 text-main1 whitespace-nowrap">70+</span>
                            <span class="text-b3 text-main3">YEARS</span>
                        </div>
                        <div class="w-full h-px bg-gray4/60" aria-hidden="true"></div>
                        <p class="text-b3 text-gray4">Experience</p>
                    </div>

                    <div class="flex flex-col gap-2 items-start">
                        <div class="flex flex-col gap-1.5 items-start">
                            <span class="text-h2 text-main1 whitespace-nowrap">400K+</span>
                            <span class="text-b3 text-main3">/YR</span>
                        </div>
                        <div class="w-full h-px bg-gray4/60" aria-hidden="true"></div>
                        <p class="text-b3 text-gray4">Tents per year</p>
                    </div>

                    <div class="flex flex-col gap-2 items-start">
                        <div class="flex flex-col gap-1.5 items-start">
                            <span class="text-h2 text-main1 whitespace-nowrap">30+</span>
                            <span class="text-b3 text-main3">BRANDS</span>
                        </div>
                        <div class="w-full h-px bg-gray4/60" aria-hidden="true"></div>
                        <p class="text-b3 text-gray4">Brands across USA, Canada, Europe &amp; Japan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 03_R&D --}}
    @php
        $rdCapabilities = array_map(
            fn ($item) => $page->asArray($item),
            $page->asArray($page->rdCapabilities ?? [])
        );
        $rdLeftCards = array_values(array_filter($rdCapabilities, fn ($_, $i) => $i % 2 === 0, ARRAY_FILTER_USE_BOTH));
        $rdRightCards = array_values(array_filter($rdCapabilities, fn ($_, $i) => $i % 2 === 1, ARRAY_FILTER_USE_BOTH));
    @endphp
    <section id="rd" class="relative w-full bg-main1 text-white py-20 lg:py-[120px] overflow-x-clip">
        {{-- Subtle Engineering Grid Pattern --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-0"
            style="background-image: linear-gradient(to right, rgba(112, 172, 178, 0.04) 1px, transparent 1px), linear-gradient(to bottom, rgba(112, 172, 178, 0.04) 1px, transparent 1px); background-size: 28px 28px;"
        ></div>

        <div class="layout-grid lg:max-w-none relative z-10 flex-col gap-16 lg:gap-[100px]">
            {{-- Opener Statement --}}
            <div class="w-full flex flex-col gap-8 lg:gap-10 items-start">
                <div class="flex items-center gap-2" data-aos="fade-up">
                    <span class="text-b3 text-main2">02</span>
                    <span class="w-10 h-px bg-main2" aria-hidden="true"></span>
                    <span class="text-b3 text-main2">R&amp;D CENTER</span>
                </div>

                <h2 class="text-d2 text-white" data-aos="fade-up" data-aos-delay="50">
                    From Concept to<br>
                    Production-Ready Prototypes.
                </h2>

                <div class="w-full flex justify-end" data-aos="fade-up" data-aos-delay="100">
                    <p class="text-b1 text-white/85 max-w-[640px]">
                        Acting as an extension of your internal team, our dedicated R&amp;D center turns design intent into production-ready samples on schedule—reducing development overhead under strict IP confidentiality protocols trusted by leading, competing global brands.
                    </p>
                </div>
            </div>

            {{-- Section Subheader --}}
            <div class="w-full flex items-center justify-between pb-6 border-b border-white/20" data-aos="fade-up">
                <span class="text-b3 text-main2">R&amp;D CAPABILITIES</span>
                <span class="text-b3 text-white/70">01 — 04</span>
            </div>

            {{-- Orbit Capabilities + 3-Layer Tent Structure --}}
            <div id="rd-orbit" class="relative w-full">
                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                    {{-- Left Column: 01 & 02 --}}
                    <div class="lg:col-span-3 flex flex-col gap-8 lg:gap-[100px] order-2 lg:order-1">
                        @foreach ($rdLeftCards as $card)
                            <article class="group relative h-[420px] lg:h-[480px] rounded-[4px] overflow-hidden flex flex-col justify-end items-start gap-3 p-6 pb-7" data-aos="fade-up">
                                <div aria-hidden="true" class="absolute inset-0 pointer-events-none">
                                    <img
                                        src="{{ $card['image'] }}"
                                        alt="{{ $card['title'] }}"
                                        class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105"
                                    >
                                    <div class="absolute inset-0 bg-gradient-to-b from-main1/0 from-[18%] via-main1/90 via-50% to-main1"></div>
                                </div>
                                <span class="relative z-10 text-h2 text-main3">{{ $card['num'] }}</span>
                                <h3 class="relative z-10 text-h3 text-white">{{ $card['title'] }}</h3>
                                <p class="relative z-10 text-b2 text-white/90">{{ $card['desc'] }}</p>
                            </article>
                        @endforeach
                    </div>

                    {{-- Center Column: 3-Layer Exploded Tent Structure（隨滾動慢慢疊合） --}}
                    <div class="lg:col-span-6 lg:sticky lg:top-32 flex flex-col items-center justify-center py-16 lg:py-24 order-1 lg:order-2">
                        <div id="rd-tent-stack" class="relative w-full max-w-[420px] lg:max-w-[35vw] aspect-[3/2] mx-auto">
                            <img
                                id="rd-tent-fly"
                                src="/images/structure1.webp"
                                alt="Tent outer fly layer"
                                class="absolute inset-0 z-30 w-full h-full object-contain will-change-transform"
                            >
                            <img
                                id="rd-tent-inner"
                                src="/images/structure2.webp"
                                alt="Tent inner tent and frame layer"
                                class="absolute inset-0 z-20 w-full h-full object-contain will-change-transform"
                            >
                            <img
                                id="rd-tent-footprint"
                                src="/images/structure3.webp"
                                alt="Tent footprint groundsheet layer"
                                class="absolute inset-0 z-10 w-full h-full object-contain will-change-transform"
                            >
                        </div>
                    </div>

                    {{-- Right Column: 03 & 04 --}}
                    <div class="lg:col-span-3 flex flex-col gap-8 lg:gap-[100px] lg:pt-[160px] order-3">
                        @foreach ($rdRightCards as $card)
                            <article class="group relative h-[420px] lg:h-[480px] rounded-[4px] overflow-hidden flex flex-col justify-end items-start gap-3 p-6 pb-7" data-aos="fade-up">
                                <div aria-hidden="true" class="absolute inset-0 pointer-events-none">
                                    <img
                                        src="{{ $card['image'] }}"
                                        alt="{{ $card['title'] }}"
                                        class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105"
                                    >
                                    <div class="absolute inset-0 bg-gradient-to-b from-main1/0 from-[18%] via-main1/90 via-50% to-main1"></div>
                                </div>
                                <span class="relative z-10 text-h2 text-main3">{{ $card['num'] }}</span>
                                <h3 class="relative z-10 text-h3 text-white">{{ $card['title'] }}</h3>
                                <p class="relative z-10 text-b2 text-white/90">{{ $card['desc'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 04_Strengths --}}
    @php
        $strengthItems = array_map(
            fn ($item) => $page->asArray($item),
            $page->asArray($page->strengthItems ?? [])
        );
        $strengthTotal = str_pad((string) count($strengthItems), 2, '0', STR_PAD_LEFT);
    @endphp
    <section id="strengths" class="w-full bg-bg py-20 lg:py-[140px]">
        <div class="layout-grid flex-col gap-12 lg:gap-14 items-start">
            {{-- Header --}}
            <div class="w-full flex items-end justify-between gap-6" data-aos="fade-up">
                <div class="flex flex-col gap-4 items-start">
                    <div class="flex items-center gap-2">
                        <span class="text-b3 text-main2">03</span>
                        <span class="w-10 h-px bg-main2" aria-hidden="true"></span>
                        <span class="text-b3 text-main2">STRENGTH</span>
                    </div>
                    <h2 class="text-h1 text-main1">Why Camptec</h2>
                </div>
                <span class="text-b3 text-main1/50 shrink-0">01 — {{ $strengthTotal }}</span>
            </div>

            {{-- Horizontal Accordion (Desktop) / Vertical Accordion (Mobile) --}}
            <div id="strengths-accordion" class="w-full flex flex-col lg:flex-row lg:h-[560px] items-stretch" data-aos="fade-up" data-aos-delay="100">
                @foreach ($strengthItems as $index => $item)
                    @php $isOpen = $index === 0; @endphp
                    <div
                        class="strength-item relative flex flex-col gap-5 border-main1/20 lg:border-l first:lg:border-l-0 py-5 lg:py-5 transition-all duration-500 ease-out cursor-pointer overflow-hidden {{ $isOpen ? 'is-open lg:flex-[2.2] lg:pr-8 lg:pl-0 first:lg:pl-0' : 'lg:flex-1 lg:px-5' }}"
                        data-index="{{ $index }}"
                        role="button"
                        tabindex="0"
                        aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                    >
                        {{-- Top 2px Indicator Bar --}}
                        <div
                            class="strength-bar absolute left-0 right-0 top-0 h-[2px] transition-colors duration-300 {{ $isOpen ? 'bg-main3' : 'bg-main1/90' }}"
                            aria-hidden="true"
                        ></div>

                        {{-- Meta Row --}}
                        <div class="w-full flex items-center justify-between">
                            <span class="strength-num text-b3 transition-colors duration-300 {{ $isOpen ? 'text-main3' : 'text-main2' }}">
                                {{ $item['num'] }}
                            </span>
                            <span class="strength-status text-b3 text-main3 {{ $isOpen ? '' : 'hidden' }}">
                                OPEN
                            </span>
                            <span class="strength-plus text-main1 {{ $isOpen ? 'hidden' : '' }}" aria-hidden="true">
                                <i data-lucide="plus" class="w-5 h-5"></i>
                            </span>
                        </div>

                        {{-- Title --}}
                        <h3 class="strength-title text-main1 transition-all duration-300 {{ $isOpen ? 'text-h2 lg:text-[44px] leading-[1.12]' : 'text-h3 leading-[1.15]' }}">
                            {{ $item['title'] }}
                        </h3>

                        {{-- Expandable Body --}}
                        <div class="strength-body flex-1 flex flex-col gap-5 min-h-0 {{ $isOpen ? 'flex' : 'hidden' }}">
                            <div class="relative w-full h-[220px] lg:h-auto lg:flex-1 min-h-0 rounded-[2px] overflow-hidden">
                                <img
                                    src="{{ $item['image'] }}"
                                    alt="{{ $item['title'] }}"
                                    class="w-full h-full object-cover object-center"
                                >
                            </div>
                            <p class="text-b2 text-main1/75">
                                {{ $item['desc'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- CTA --}}
            <div data-aos="fade-up" data-aos-delay="150">
                <a href="/#contact" class="btn-outline">
                    <span>DISCOVER MORE</span>
                    <i data-lucide="arrow-right" class="w-5 h-5" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>
</main>
@endsection
