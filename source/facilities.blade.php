---
title: Facilities
description: Two wholly-owned facilities, approx. 400,000 tents a year.
---
@extends('_layouts.main')

@section('body')
@php
    $facilitiesPage = $page->asArray($page->facilitiesPage ?? []);
    $banner = $page->asArray($facilitiesPage['banner'] ?? []);
    $compliance = $page->asArray($facilitiesPage['compliance'] ?? []);
    $complianceItems = array_map(
        fn ($item) => $page->asArray($item),
        $page->asArray($page->facilityCerts ?? [])
    );
@endphp

    @include('_components.page-banner', [
        'title' => 'Facilities',
        'intro' => $banner['intro'] ?? '',
        'image' => $banner['image'] ?? '/images/banner-facilities.webp',
        'crumbs' => [['name' => 'Facilities']],
        'showScroll' => true,
    ])

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Facilities operations - 廠區據點簡介
         （HTML 範本不含外層 section；Banner 紙邊由 page-banner 處理；範本自 layout-grid 起）
         ---------------------------------------------------------------------- --}}
    <section id="content" class="relative z-[2] w-full bg-bg pt-16 md:pt-20 lg:pt-[120px] pb-20 md:pb-28 lg:pb-[200px]">
        {{-- ----------------------------------------------------------------------
             ★ HTML 範本 · Facilities operations - 廠區據點簡介 start
             ---------------------------------------------------------------------- --}}
        <div class="layout-grid gap-y-20 md:gap-y-28 lg:gap-y-[200px]">
            <div class="col-span-12 flex flex-col gap-12 md:gap-16 lg:gap-16">
                <div class="section-head section-head--narrow">
                    <div class="section-eyebrow" data-aos="fade-up">
                        <span class="section-eyebrow-line" aria-hidden="true"></span>
                        <span>VIETNAM OPERATIONS</span>
                    </div>
                    <h2 class="text-h1 text-main1" data-aos="fade-up" data-aos-delay="50">
                        Resilient Vietnam Operations &amp; Craftsmanship
                    </h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10" data-aos="fade-up" data-aos-delay="100">
                    <div class="hidden lg:block" aria-hidden="true"></div>
                    <div class="flex gap-6 md:gap-8 items-stretch">
                        <div class="w-0.5 shrink-0 bg-main3 self-stretch" aria-hidden="true"></div>
                        <p class="text-b1 text-gray5 min-w-0">To provide a resilient, 100% Vietnam-based manufacturing footprint with tariff advantages, Camptec operates two wholly-owned production facilities in Vietnam with a combined annual capacity of approximately 400,000 tents. Both facilities are designed to provide safe, bright, and well-organized working environments that foster workforce stability and low operator turnover. Retaining experienced, skilled sewers is essential for technical seam taping, complex cut-and-sew construction, and consistent batch quality. Backed by decades of lean manufacturing discipline and multi-stage QA/QC checkpoints co-developed with leading global outdoor brands, we ensure every shipment meets exacting international standards.</p>
                    </div>
                </div>
            </div>

            <div class="col-span-12 grid grid-cols-1 lg:grid-cols-2 gap-14 md:gap-20 lg:gap-20 xl:gap-28 items-start">
                <div class="flex flex-col gap-12 md:gap-16 lg:gap-[100px]">
                    <div class="section-head">
                        <div class="section-eyebrow" data-aos="fade-up">
                            <span class="section-eyebrow-line" aria-hidden="true"></span>
                            <span>Production Footprint</span>
                        </div>
                        <h2 class="text-h1 text-main1" data-aos="fade-up" data-aos-delay="50">
                            Two Wholly-Owned Production Facilities
                        </h2>
                    </div>

                    <div class="flex flex-col gap-6 md:gap-8 lg:gap-10">
                        <article
                            class="bg-[#E6E4DF] p-6 md:p-8 lg:p-10 flex flex-col gap-5 md:gap-6 items-start"
                            data-aos="fade-up"
                        >
                            <div class="flex items-center gap-2">
                                <span class="text-b3 text-main2">01</span>
                                <span class="w-8 h-px bg-main2" aria-hidden="true"></span>
                                <span class="text-b3 text-main2">EST. 1997</span>
                            </div>
                            <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                                <h3 class="text-h3 text-main1">Ho Chi Minh City</h3>
                                <span class="text-b2 text-gray5">Vietnam Facility 1</span>
                            </div>
                            <p class="text-b2 text-gray5">Strategically located 30 minutes from Tan Son Nhat International Airport (SGN) and 10 minutes from downtown HCMC, with prime proximity to Saigon Ports. Anchored by a veteran workforce of skilled technical sewers specializing in complex tent construction and seam sealing.</p>
                        </article>

                        <article
                            class="bg-[#E6E4DF] p-6 md:p-8 lg:p-10 flex flex-col gap-5 md:gap-6 items-start"
                            data-aos="fade-up"
                            data-aos-delay="50"
                        >
                            <div class="flex items-center gap-2">
                                <span class="text-b3 text-main2">02</span>
                                <span class="w-8 h-px bg-main2" aria-hidden="true"></span>
                                <span class="text-b3 text-main2">EST. 2017</span>
                            </div>
                            <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                                <h3 class="text-h3 text-main1">Tien Giang Province</h3>
                                <span class="text-b2 text-gray5">Vietnam Facility 2</span>
                            </div>
                            <p class="text-b2 text-gray5">Located 2 hours from Ho Chi Minh City, providing dedicated expansion capacity, modern production lines, and operational flexibility for large-scale brand programs.</p>
                        </article>
                    </div>
                </div>

                <div class="min-w-0 flex justify-center lg:justify-end" data-aos="fade-up" data-aos-delay="100">
                    <img
                        src="/images/map-light.jpg"
                        alt="Camptec facilities map: Taoyuan HQ, Ho Chi Minh City, and Tien Giang"
                        class="w-full max-w-[560px] h-auto object-contain"
                        loading="lazy"
                    >
                </div>
            </div>
        </div>
        {{-- ----------------------------------------------------------------------
             ★ HTML 範本 · Facilities operations - 廠區據點簡介 end
             ---------------------------------------------------------------------- --}}
    </section>

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Compliance - 社會責任、永續與供應鏈安全
         ---------------------------------------------------------------------- --}}
    <section class="relative z-[3] w-full bg-main1 pt-16 md:pt-20 lg:pt-[160px] pb-16 md:pb-20 lg:pb-[200px]">
        <div data-paper-edge data-fill="main1"></div>

        <div class="layout-grid gap-y-12 md:gap-y-16 lg:gap-y-20">
            <div class="col-span-12 section-head w-full">
                <div class="section-eyebrow" data-aos="fade-up">
                    <span class="section-eyebrow-line" aria-hidden="true"></span>
                    <span>Compliance</span>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10 items-start w-full" data-aos="fade-up" data-aos-delay="50">
                    <h2 class="text-h1 text-bg">{{ $compliance['title'] ?? '' }}</h2>
                    <p class="text-b1 text-bg/75">{{ $compliance['body'] ?? '' }}</p>
                </div>
            </div>

            <div class="col-span-12 grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 lg:gap-10">
                @foreach ($complianceItems as $index => $item)
                    <article
                        class="bg-main1-deep/60 border border-bg/10 p-6 md:p-8 flex flex-col gap-5 md:gap-6 items-start"
                        data-aos="fade-up"
                        data-aos-delay="{{ $index * 50 }}"
                    >
                        @if (!empty($item['logo']))
                            <div class="h-[58px] w-full flex items-end justify-end">
                                <img
                                    src="{{ $item['logo'] }}"
                                    alt="{{ $item['name'] ?? ($item['title'] ?? '') }}"
                                    class="max-h-[58px] w-auto max-w-full object-contain"
                                    loading="lazy"
                                >
                            </div>
                        @endif
                        <div class="flex flex-col gap-3 items-start">
                            @if (!empty($item['caption']))
                                <span class="text-b3 text-main2">{{ $item['caption'] }}</span>
                            @endif
                            <p class="text-b2 text-bg/70">{{ $item['desc'] ?? '' }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @include('_components.page-cta', [
        'exclude' => 'facilities',
        'zClass' => 'z-[4]',
    ])
@endsection
