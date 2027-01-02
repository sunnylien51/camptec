---
title: R&D
description: An extension of your in-house R&D team, from concept to production-ready samples.
---
@extends('_layouts.main')

@section('body')
@php
    $rdPage = $page->asArray($page->rdPage ?? []);
    $banner = $page->asArray($rdPage['banner'] ?? []);
    $capabilities = array_map(
        fn ($item) => $page->asArray($item),
        $page->asArray($page->rdCapabilities ?? [])
    );
    $sourcing = $page->asArray($rdPage['sourcing'] ?? []);
@endphp

    @include('_components.page-banner', [
        'title' => 'R&D',
        'intro' => $banner['intro'] ?? '',
        'image' => $banner['image'] ?? '/images/banner-rd.webp',
        'crumbs' => [['name' => 'R&D']],
        'showScroll' => true,
    ])

    {{-- ----------------------------------------------------------------------
         ★ SECTION · R&D intro - 技術能力與四大能力
         （含 Technical Capabilities HTML 範本；技術能力卡仍為欄位）
         ---------------------------------------------------------------------- --}}
    <section id="content" class="relative z-[2] w-full bg-bg pt-16 md:pt-20 lg:pt-[120px] pb-20 md:pb-28 lg:pb-[200px]">
        <div class="layout-grid gap-y-16 md:gap-y-20 lg:gap-y-[160px]">
            {{-- ----------------------------------------------------------------------
                 ★ HTML 範本 · Technical Capabilities - 技術能力引言 start
                 （同 layout-grid 尚有技術能力卡欄位 → 範本自 col-span-12 起）
                 ---------------------------------------------------------------------- --}}
            <div class="col-span-12 flex flex-col gap-12 md:gap-16 lg:gap-16">
                <div class="section-head section-head--narrow">
                    <div class="section-eyebrow" data-aos="fade-up">
                        <span class="section-eyebrow-line" aria-hidden="true"></span>
                        <span>Technical Capabilities</span>
                    </div>
                    <h2 class="text-h1 text-main1" data-aos="fade-up" data-aos-delay="50">
                        Dedicated R&amp;D Center &amp; Technical Capabilities
                    </h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10" data-aos="fade-up" data-aos-delay="100">
                    <div class="hidden lg:block" aria-hidden="true"></div>
                    <div class="flex gap-6 md:gap-8 items-stretch">
                        <div class="w-0.5 shrink-0 bg-main3 self-stretch" aria-hidden="true"></div>
                        <p class="text-b1 text-gray5 min-w-0">Widely recognized by global outdoor brand partners for its scale, speed, and technical capability, Camptec’s dedicated R&amp;D department is equipped to prototype complex and unique shelter structures with accuracy and consistency.</p>
                    </div>
                </div>
            </div>
            {{-- ----------------------------------------------------------------------
                 ★ HTML 範本 · Technical Capabilities - 技術能力引言 end
                 ---------------------------------------------------------------------- --}}

            {{-- Capabilities：圖（左下偏移）→ 編號＋細線 → 標題 → 說明 --}}
            <div class="col-span-12 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-12 md:gap-x-10 md:gap-y-14 lg:gap-x-10 lg:gap-y-16">
                @foreach ($capabilities as $index => $cap)
                    <article class="group flex flex-col gap-5 items-start" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                        <div class="w-full pl-3 pb-3">
                            <div class="w-full flex items-center gap-4 pb-5">
                                <span class="shrink-0 text-b1 text-main3">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="flex-1 h-px bg-gray2/70" aria-hidden="true"></span>
                            </div>
                            <div class="relative w-full overflow-hidden">
                                <img
                                    src="{{ $cap['image'] ?? '' }}"
                                    alt="{{ $cap['title'] ?? '' }}"
                                    class="w-full aspect-[5/3] object-cover object-center transition-transform duration-700 group-hover:scale-105"
                                >
                                <div class="absolute inset-0 bg-main1/15" aria-hidden="true"></div>
                            </div>
                        </div>
                        <div class="w-full flex flex-col gap-2 items-start">
                            <h3 class="text-h3 text-main1">{{ $cap['title'] ?? '' }}</h3>
                            <p class="text-b2 text-gray5">{{ $cap['desc'] ?? '' }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Material sourcing - 多區域材料採購
         ---------------------------------------------------------------------- --}}
    <section class="relative z-[3] w-full bg-main1 pt-16 md:pt-20 lg:pt-[160px] pb-16 md:pb-20 lg:pb-[200px]">
        <div data-paper-edge data-fill="main1"></div>

        <div class="layout-grid">
            <div class="col-span-12 flex flex-col gap-12 md:gap-14 lg:gap-16">
                <div class="section-head w-full">
                    <div class="section-eyebrow" data-aos="fade-up">
                        <span class="section-eyebrow-line" aria-hidden="true"></span>
                        <span>Material Sourcing</span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10 items-start w-full" data-aos="fade-up" data-aos-delay="50">
                        <h2 class="text-h1 text-bg">{{ $sourcing['title'] ?? '' }}</h2>
                        <p class="text-b1 text-bg/75">{{ $sourcing['body'] ?? '' }}</p>
                    </div>
                </div>

                <div class="w-full overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                    <img
                        src="{{ $sourcing['image'] ?? '/images/rd-sourcing.jpg' }}"
                        alt=""
                        class="w-full aspect-[1280/460] object-cover object-center opacity-75"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Collaboration & IP - 協作與智財保密
         （HTML 範本不含外層 section／paper-edge；範本自 layout-grid 起）
         ---------------------------------------------------------------------- --}}
    <section class="relative z-[4] w-full bg-bg pt-16 md:pt-20 lg:pt-[120px] pb-20 md:pb-28 lg:pb-[200px]">
        <div data-paper-edge data-fill="bg"></div>

        {{-- ----------------------------------------------------------------------
             ★ HTML 範本 · Collaboration & IP - 協作與智財保密 start
             ---------------------------------------------------------------------- --}}
        <div class="layout-grid gap-y-12 md:gap-y-16 lg:gap-y-20">
            <div class="col-span-12 flex flex-col gap-12 md:gap-16 lg:gap-20">
                <div class="section-head section-head--narrow">
                    <div class="section-eyebrow" data-aos="fade-up">
                        <span class="section-eyebrow-line" aria-hidden="true"></span>
                        <span>IP Confidentiality</span>
                    </div>
                    <h2 class="text-h1 text-main1" data-aos="fade-up" data-aos-delay="50">
                        Seamless Cross-Team Collaboration &amp; Strict IP Confidentiality
                    </h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10" data-aos="fade-up" data-aos-delay="100">
                    <div class="hidden lg:block" aria-hidden="true"></div>
                    <div class="flex gap-6 md:gap-8 items-stretch">
                        <div class="w-0.5 shrink-0 bg-main3 self-stretch" aria-hidden="true"></div>
                        <p class="text-b1 text-gray5 min-w-0">In most programs, we collaborate closely with your team from the initial concept stage—turning design intent into production-ready samples on a reliable schedule while saving development overhead. Confidentiality is fundamental to how we work: we enforce strict intellectual property (IP) protocols that have earned the long-term trust of leading—and often competing—international outdoor brands.</p>
                    </div>
                </div>
            </div>

            <div class="col-span-12 grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 lg:gap-10">
                <div class="bg-[#E6E4DF] p-6 md:p-8 flex flex-col gap-4 items-start" data-aos="fade-up">
                    <span class="w-6 h-[2px] bg-main2" aria-hidden="true"></span>
                    <h3 class="text-h4 text-main1">For Designers</h3>
                    <p class="text-b2 text-gray5">A reliable, detail-driven sample builder that brings sketches and 3D concepts to life.</p>
                </div>
                <div class="bg-[#E6E4DF] p-6 md:p-8 flex flex-col gap-4 items-start" data-aos="fade-up" data-aos-delay="50">
                    <span class="w-6 h-[2px] bg-main2" aria-hidden="true"></span>
                    <h3 class="text-h4 text-main1">For Product Managers</h3>
                    <p class="text-b2 text-gray5">A dedicated development partner that keeps prototyping timelines and manufacturability on track.</p>
                </div>
                <div class="bg-[#E6E4DF] p-6 md:p-8 flex flex-col gap-4 items-start" data-aos="fade-up" data-aos-delay="100">
                    <span class="w-6 h-[2px] bg-main2" aria-hidden="true"></span>
                    <h3 class="text-h4 text-main1">For Material Procurement Teams</h3>
                    <p class="text-b2 text-gray5">An agile sourcing engine connecting your specs to vetted mills and global component suppliers.</p>
                </div>
            </div>
        </div>
        {{-- ----------------------------------------------------------------------
             ★ HTML 範本 · Collaboration & IP - 協作與智財保密 end
             ---------------------------------------------------------------------- --}}
    </section>

    @include('_components.page-cta', [
        'exclude' => 'rd',
        'zClass' => 'z-[5]',
    ])
@endsection
