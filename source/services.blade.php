---
title: Services
description: You focus on marketing and sales. We handle R&D, sourcing and manufacturing.
---
@extends('_layouts.main')

@section('body')
@php
    $servicesPage = $page->asArray($page->servicesPage ?? []);
    $banner = $page->asArray($servicesPage['banner'] ?? []);
    $scopeItems = array_map(
        fn ($item) => $page->asArray($item),
        $page->asArray($page->serviceItems ?? [])
    );
    $value = $page->asArray($servicesPage['value'] ?? []);
    $valueParagraphs = $page->splitParagraphs($value['body'] ?? '');
@endphp

    @include('_components.page-banner', [
        'title' => 'Services',
        'intro' => $banner['intro'] ?? '',
        'image' => $banner['image'] ?? '/images/banner-services.webp',
        'crumbs' => [['name' => 'Services']],
        'showScroll' => true,
    ])

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Services intro - 協作 ODM 與分工
         （HTML 範本不含外層 section；範本自 layout-grid 起）
         ---------------------------------------------------------------------- --}}
    <section id="content" class="relative z-[2] w-full bg-bg pt-16 md:pt-20 lg:pt-[120px] pb-20 md:pb-28 lg:pb-[200px]">
        {{-- ----------------------------------------------------------------------
             ★ HTML 範本 · Services intro - 協作 ODM 與分工 start
             ---------------------------------------------------------------------- --}}
        <div class="layout-grid gap-y-12 md:gap-y-14 lg:gap-y-16">
            <div class="col-span-12 flex flex-col gap-12 md:gap-16 lg:gap-16">
                <div class="section-head section-head--narrow">
                    <div class="section-eyebrow" data-aos="fade-up">
                        <span class="section-eyebrow-line" aria-hidden="true"></span>
                        <span>OUR SERVICES</span>
                    </div>
                    <h2 class="text-h1 text-main1" data-aos="fade-up" data-aos-delay="50">
                        Collaborative ODM Solutions: Clear Division of Labor
                    </h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10" data-aos="fade-up" data-aos-delay="100">
                    <div class="hidden lg:block" aria-hidden="true"></div>
                    <div class="flex gap-6 md:gap-8 items-stretch">
                        <div class="w-0.5 shrink-0 bg-main3 self-stretch" aria-hidden="true"></div>
                        <p class="text-b1 text-gray5 min-w-0">Today, Camptec is leading the way in collaborative ODM solutions. Moving beyond traditional build-to-print OEM, we operate as an active development partner capable of co-developing products in part or in whole alongside your brand team. This creates a streamlined sample development cycle and a clear, efficient division of labor: your team stays focused on marketing, brand building, and sales, while Camptec handles the time-consuming, technically demanding product development and manufacturing work—saving your brand substantial R&amp;D expenses and accelerating time to market.</p>
                    </div>
                </div>
            </div>

         
            <div class="col-span-12 lg:col-start-2 lg:col-span-7 flex flex-col gap-6 md:gap-8">
                <figure
                    class="flex flex-col gap-3 w-[88%] md:w-[78%] self-start items-start"
                    data-aos="fade-up"
                    data-aos-delay="100"
                >
                    <figcaption class="text-b3 text-main2">Your Brand Team</figcaption>
                    <blockquote class="w-full px-5 py-4 md:px-7 md:py-5 lg:px-8 lg:py-6 bg-[#E6E4DF] text-gray5 rounded-[20px] rounded-tl-none">
                        <p class="text-h4">Stay focused on marketing, brand building, and sales—the work that grows your market presence.</p>
                    </blockquote>
                </figure>
                <figure
                    class="flex flex-col gap-3 w-[88%] md:w-[78%] self-end items-end"
                    data-aos="fade-up"
                    data-aos-delay="200"
                >
                    <figcaption class="text-b3 text-main1">Camptec</figcaption>
                    <blockquote class="w-full px-5 py-4 md:px-7 md:py-5 lg:px-8 lg:py-6 bg-main1 text-bg rounded-[20px] rounded-tr-none">
                        <p class="text-h4">We take on the heavy lift—product development and manufacturing.</p>
                    </blockquote>
                </figure>
            </div>
        </div>
        {{-- ----------------------------------------------------------------------
             ★ HTML 範本 · Services intro - 協作 ODM 與分工 end
             ---------------------------------------------------------------------- --}}
    </section>

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Service scope - 四大服務項目
         ---------------------------------------------------------------------- --}}
    <section class="relative z-[3] w-full bg-bg pt-0 pb-20 md:pb-28 lg:pb-[200px]">
        <div class="layout-grid gap-y-12 md:gap-y-16 lg:gap-y-20">
            <div class="col-span-12 section-head section-head--narrow">
                <div class="section-eyebrow" data-aos="fade-up">
                    <span class="section-eyebrow-line" aria-hidden="true"></span>
                    <span>SERVICE SCOPE</span>
                </div>
                <h2 class="text-h1 text-main1" data-aos="fade-up" data-aos-delay="50">
                    What We Do
                </h2>
            </div>

            {{-- Scope cards：與 R&D capabilities 同構 — 編號＋細線 → 圖 → 標題 → 說明 --}}
            <div class="col-span-12 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-12 md:gap-x-10 md:gap-y-14 lg:gap-x-10 lg:gap-y-16">
                @foreach ($scopeItems as $index => $item)
                    <article class="group flex flex-col gap-5 items-start" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                        <div class="w-full pl-3 pb-3">
                            <div class="w-full flex items-center gap-4 pb-5">
                                <span class="shrink-0 text-b1 text-main3">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="flex-1 h-px bg-gray2/70" aria-hidden="true"></span>
                            </div>
                            <div class="relative w-full overflow-hidden">
                                <img
                                    src="{{ $item['image'] ?? '' }}"
                                    alt="{{ $item['title'] ?? '' }}"
                                    class="w-full aspect-[5/3] object-cover object-center transition-transform duration-700 group-hover:scale-105"
                                >
                                <div class="absolute inset-0 bg-main1/15" aria-hidden="true"></div>
                            </div>
                        </div>
                        <div class="w-full flex flex-col gap-2 items-start">
                            <h3 class="text-h3 text-main1">{{ $item['title'] ?? '' }}</h3>
                            <p class="text-b2 text-gray5">{{ $item['desc'] ?? '' }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Competitive value - 目標利潤下的競爭力
         ---------------------------------------------------------------------- --}}
    <section class="relative z-[4] w-full bg-main1 pt-16 md:pt-20 lg:pt-[160px] pb-16 md:pb-20 lg:pb-[200px]">
        <div data-paper-edge data-fill="main1"></div>

        <div class="layout-grid">
            <div class="col-span-12 flex flex-col gap-10 md:gap-12 lg:gap-16 items-start">
                <div class="section-head section-head--narrow w-full">
                    <div class="section-eyebrow" data-aos="fade-up">
                        <span class="section-eyebrow-line" aria-hidden="true"></span>
                        <span>Competitive Value</span>
                    </div>
                    <h2 class="text-h1 text-bg" data-aos="fade-up" data-aos-delay="50">
                        {{ $value['title'] ?? '' }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10 w-full" data-aos="fade-up" data-aos-delay="100">
                    <div class="hidden lg:block" aria-hidden="true"></div>
                    <div class="flex flex-col gap-6 md:gap-8">
                        @foreach ($valueParagraphs as $paragraph)
                            <p class="text-b1 text-bg/75">{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('_components.page-cta', [
        'exclude' => 'services',
        'zClass' => 'z-[5]',
    ])
@endsection
