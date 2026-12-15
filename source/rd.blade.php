---
title: R&D
description: An extension of your in-house R&D team, from concept to production-ready samples.
---
@extends('_layouts.main')

@section('body')
@php
    $rdPage = $page->asArray($page->rdPage ?? []);
    $banner = $page->asArray($rdPage['banner'] ?? []);
    $intro = $page->asArray($rdPage['intro'] ?? []);
    $capabilities = array_map(
        fn ($item) => $page->asArray($item),
        $page->asArray($rdPage['capabilities'] ?? [])
    );
    $sourcing = $page->asArray($rdPage['sourcing'] ?? []);
    $collaboration = $page->asArray($rdPage['collaboration'] ?? []);
    $audience = array_map(
        fn ($item) => $page->asArray($item),
        $page->asArray($collaboration['audience'] ?? [])
    );
@endphp

    @include('_components.page-banner', [
        'title' => $banner['title'] ?? 'R&D',
        'intro' => $banner['intro'] ?? '',
        'image' => $banner['image'] ?? '/images/rd-banner.jpg',
        'imageAlt' => $banner['imageAlt'] ?? 'Camptec R&D sample sewing',
        'crumbs' => [['name' => 'R&D']],
        'showScroll' => true,
    ])

    {{-- ----------------------------------------------------------------------
         ★ SECTION · R&D intro - 技術能力與四大能力
         ---------------------------------------------------------------------- --}}
    <section id="content" class="relative z-[2] w-full bg-bg pt-16 md:pt-20 lg:pt-[120px] pb-20 md:pb-28 lg:pb-[160px]">
        <div data-paper-edge data-source="#page-banner"></div>

        <div class="layout-grid gap-y-16 md:gap-y-20 lg:gap-y-[160px]">
            <div class="col-span-12 flex flex-col gap-12 md:gap-16 lg:gap-16">
                <div class="flex flex-col gap-8 md:gap-10 items-start max-w-[1030px]">
                    <div class="flex items-center gap-2" data-aos="fade-up">
                        <span class="w-10 h-px bg-main2" aria-hidden="true"></span>
                        <span class="text-b3 text-main2">{{ $intro['eyebrow'] ?? 'Technical Capabilities' }}</span>
                    </div>
                    <h2 class="text-h1 text-main1" data-aos="fade-up" data-aos-delay="50">
                        {{ $intro['title'] ?? '' }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10" data-aos="fade-up" data-aos-delay="100">
                    <div class="hidden lg:block" aria-hidden="true"></div>
                    <div class="flex gap-6 md:gap-8 items-stretch">
                        <div class="w-0.5 shrink-0 bg-main3 self-stretch" aria-hidden="true"></div>
                        <p class="text-b1 text-gray5 min-w-0">{{ $intro['body'] ?? '' }}</p>
                    </div>
                </div>
            </div>

            <div class="col-span-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-x-10 lg:gap-y-0">
                @foreach ($capabilities as $index => $cap)
                    <article class="flex flex-col gap-6 md:gap-7" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                        <div class="w-full overflow-hidden">
                            <img
                                src="{{ $cap['image'] ?? '' }}"
                                alt="{{ $cap['imageAlt'] ?? ($cap['title'] ?? '') }}"
                                class="w-full aspect-[290/235] object-cover object-center"
                            >
                        </div>
                        <div class="flex flex-col gap-3 items-start">
                            <span class="text-h2 text-main3">{{ $cap['num'] ?? '' }}</span>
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
    <section class="relative z-[3] w-full bg-main1 pt-16 md:pt-20 lg:pt-[160px] pb-16 md:pb-20 lg:pb-[160px]">
        <div data-paper-edge data-fill="main1"></div>

        <div class="layout-grid">
            <div class="col-span-12 flex flex-col gap-12 md:gap-14 lg:gap-16">
                <div class="flex flex-col gap-8 md:gap-10 items-start w-full">
                    <div class="flex items-center gap-2" data-aos="fade-up">
                        <span class="w-10 h-px bg-main2" aria-hidden="true"></span>
                        <span class="text-b3 text-main2">{{ $sourcing['eyebrow'] ?? 'Material Sourcing' }}</span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10 items-center w-full" data-aos="fade-up" data-aos-delay="50">
                        <h2 class="text-h1 text-bg">{{ $sourcing['title'] ?? '' }}</h2>
                        <p class="text-b1 text-bg/75">{{ $sourcing['body'] ?? '' }}</p>
                    </div>
                </div>

                <div class="w-full overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                    <img
                        src="{{ $sourcing['image'] ?? '/images/rd-sourcing.jpg' }}"
                        alt="{{ $sourcing['imageAlt'] ?? 'Material swatches and fabric sampling' }}"
                        class="w-full aspect-[1280/460] object-cover object-center"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Collaboration & IP - 協作與智財保密
         ---------------------------------------------------------------------- --}}
    <section class="relative z-[4] w-full bg-bg pt-16 md:pt-20 lg:pt-[120px] pb-20 md:pb-28 lg:pb-[180px]">
        <div data-paper-edge data-fill="bg"></div>

        <div class="layout-grid gap-y-12 md:gap-y-16 lg:gap-y-20">
            <div class="col-span-12 flex flex-col gap-12 md:gap-16 lg:gap-20">
                <div class="flex flex-col gap-8 md:gap-10 items-start max-w-[1030px]">
                    <div class="flex items-center gap-2" data-aos="fade-up">
                        <span class="w-10 h-px bg-main2" aria-hidden="true"></span>
                        <span class="text-b3 text-main2">{{ $collaboration['eyebrow'] ?? 'IP Confidentiality' }}</span>
                    </div>
                    <h2 class="text-h1 text-main1" data-aos="fade-up" data-aos-delay="50">
                        {{ $collaboration['title'] ?? '' }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10" data-aos="fade-up" data-aos-delay="100">
                    <div class="hidden lg:block" aria-hidden="true"></div>
                    <div class="flex gap-6 md:gap-8 items-stretch">
                        <div class="w-0.5 shrink-0 bg-main3 self-stretch" aria-hidden="true"></div>
                        <p class="text-b1 text-gray5 min-w-0">{{ $collaboration['body'] ?? '' }}</p>
                    </div>
                </div>
            </div>

            <div class="col-span-12 grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 lg:gap-10">
                @foreach ($audience as $index => $item)
                    <div class="bg-[#E6E4DF] p-6 md:p-7 flex flex-col gap-4 items-start" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                        <span class="w-6 h-px bg-main3" aria-hidden="true"></span>
                        <h3 class="text-h3 text-main1">{{ $item['title'] ?? '' }}</h3>
                        <p class="text-b2 text-gray5">{{ $item['desc'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('_components.page-cta', [
        'exclude' => 'rd',
        'zClass' => 'z-[5]',
    ])
@endsection
