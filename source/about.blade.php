---
title: About Camptec
description: Engineering and building high-performance tents for over 70 years.
---
@extends('_layouts.main')

@section('body')
@php
    $aboutPage = $page->asArray($page->aboutPage ?? []);
    $banner = $page->asArray($aboutPage['banner'] ?? []);
    $hq = $page->asArray($aboutPage['hq'] ?? []);
    $aboutStats = array_map(
        fn ($item) => $page->asArray($item),
        $page->asArray($page->aboutStats ?? [])
    );
@endphp

    @include('_components.page-banner', [
        'title' => 'About Camptec',
        'intro' => $banner['intro'] ?? '',
        'image' => $banner['image'] ?? '/images/banner-about.webp',
        'crumbs' => [['name' => 'About']],
        'showScroll' => true,
    ])

    {{-- ----------------------------------------------------------------------
         ★ SECTION · About manifesto - 品牌沿革與核心能力
         ---------------------------------------------------------------------- --}}
    <section id="content" class="relative z-[2] w-full bg-bg pt-16 md:pt-20 lg:pt-[120px] pb-20 md:pb-28 lg:pb-[200px]">
        <div class="layout-grid gap-y-16 md:gap-y-20 lg:gap-y-[160px]">
            {{-- ----------------------------------------------------------------------
                 ★ HTML 範本 · Brand Heritage - 品牌沿革與核心能力 start
                 （同 layout-grid 尚有數字列／HQ 欄位 → 範本自 col-span-12 起）
                 ---------------------------------------------------------------------- --}}
            <div class="col-span-12 flex flex-col gap-12 md:gap-16 lg:gap-20">
                <div class="section-head section-head--narrow">
                    <div class="section-eyebrow" data-aos="fade-up">
                        <span class="section-eyebrow-line" aria-hidden="true"></span>
                        <span>Brand Heritage &amp; Core Competency</span>
                    </div>
                    <h2 class="text-h2 text-main1" data-aos="fade-up" data-aos-delay="50">
                        Established in Taiwan in 1952, Camptec has spent more than 70 years perfecting the art and engineering of high-performance sewn outdoor shelters.
                    </h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10" data-aos="fade-up" data-aos-delay="100">
                    <div class="hidden lg:block" aria-hidden="true"></div>
                    <div class="flex gap-6 md:gap-8 items-stretch">
                        <div class="w-0.5 shrink-0 bg-main3 self-stretch" aria-hidden="true"></div>
                        <p class="text-b1 text-main1/85 min-w-0">Our core competency lies in designing, developing, and manufacturing exceptional tents—managing the complete OEM and ODM lifecycle with precision execution that turns complex shelter concepts into reliable, market-ready products. Over the past seven decades, we have manufactured tents for more than 30 leading international brands across the USA, Canada, Europe, and Japan, many of whom have maintained long-term partnerships with us for decades.</p>
                    </div>
                </div>
            </div>
            {{-- ----------------------------------------------------------------------
                 ★ HTML 範本 · Brand Heritage - 品牌沿革與核心能力 end
                 ---------------------------------------------------------------------- --}}

            {{-- Numbers（平板整區置中；桌機左緣對齊 12 欄第 6 條線） --}}
            <div id="about-stats" class="col-span-12 relative" data-aos="fade-up">
                <div class="pointer-events-none absolute inset-0 z-20 hidden md:flex md:justify-center md:items-start lg:grid lg:grid-cols-12 lg:gap-x-10 lg:items-start">
                    <div class="lg:col-start-7 lg:col-span-3 about-stats-photo relative sticky top-[calc(50vh-91px)] w-[200px] lg:w-[240px] max-w-full aspect-[260/182] h-auto shrink-0 overflow-hidden shadow-[0_12px_40px_rgba(27,58,58,0.15)]">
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

            {{-- ----------------------------------------------------------------------
         ★ SECTION · Taiwan HQ - 台灣總部
         ---------------------------------------------------------------------- --}}
            <div class="col-span-12 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-x-10 lg:gap-y-0 items-start">
                <div class="lg:col-span-5 relative overflow-hidden aspect-[510/425] lg:aspect-auto lg:h-[425px]" data-aos="fade-right">
                    <img
                        src="{{ $hq['image'] ?? '/images/about-hq.jpg' }}"
                        alt=""
                        class="absolute inset-0 w-full h-full object-cover object-center"
                    >
                    <div class="absolute inset-0 bg-main1/20" aria-hidden="true"></div>
                </div>

                <div class="lg:col-start-7 lg:col-span-6 flex flex-col gap-6 md:gap-8 items-start min-w-0">
                    <div class="section-head w-full">
                        <div class="section-eyebrow" data-aos="fade-up">
                            <span class="section-eyebrow-line" aria-hidden="true"></span>
                            <span>Taiwan HQ</span>
                        </div>
                        <h2 class="text-h2 text-main1" data-aos="fade-up" data-aos-delay="50">
                            {{ $hq['title'] ?? '' }}
                        </h2>
                    </div>
                    <p class="text-b2 text-main1/80" data-aos="fade-up" data-aos-delay="100">
                        {{ $hq['body'] ?? '' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    @include('_components.page-cta', ['exclude' => 'about'])
@endsection
