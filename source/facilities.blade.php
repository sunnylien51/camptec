---
title: Facilities
description: Two wholly-owned facilities, approx. 400,000 tents a year.
---
@extends('_layouts.main')

@section('body')
@php
    $facilitiesPage = $page->asArray($page->facilitiesPage ?? []);
    $banner = $page->asArray($facilitiesPage['banner'] ?? []);
    $intro = $page->asArray($facilitiesPage['intro'] ?? []);
    $plants = $page->asArray($facilitiesPage['plants'] ?? []);
    $plantItems = array_map(
        fn ($item) => $page->asArray($item),
        $page->asArray($plants['items'] ?? [])
    );
    $compliance = $page->asArray($facilitiesPage['compliance'] ?? []);
    $complianceItems = array_map(
        fn ($item) => $page->asArray($item),
        $page->asArray($compliance['items'] ?? [])
    );
@endphp

    @include('_components.page-banner', [
        'title' => $banner['title'] ?? 'Facilities',
        'intro' => $banner['intro'] ?? '',
        'image' => $banner['image'] ?? '/images/facilities-banner.jpg',
        'imageAlt' => $banner['imageAlt'] ?? 'Camptec Vietnam production facilities',
        'crumbs' => [['name' => 'Facilities']],
        'showScroll' => true,
    ])

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Facilities intro - 越南營運與工藝
         ---------------------------------------------------------------------- --}}
    <section id="content" class="relative z-[2] w-full bg-bg pt-16 md:pt-20 lg:pt-[120px] pb-20 md:pb-28 lg:pb-[160px]">
        <div data-paper-edge data-source="#page-banner"></div>

        <div class="layout-grid gap-y-16 md:gap-y-20 lg:gap-y-[120px]">
            <div class="col-span-12 flex flex-col gap-12 md:gap-16 lg:gap-16">
                <div class="section-head section-head--narrow">
                    <div class="section-eyebrow" data-aos="fade-up">
                        <span class="section-eyebrow-line" aria-hidden="true"></span>
                        <span>{{ $intro['eyebrow'] ?? 'VIETNAM OPERATIONS' }}</span>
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

            {{-- ----------------------------------------------------------------------
                 ★ SECTION · Production plants - 兩座自有工廠
                 ---------------------------------------------------------------------- --}}
            <div class="col-span-12 flex flex-col gap-12 md:gap-16 lg:gap-20">
                <div class="section-head section-head--narrow">
                    <div class="section-eyebrow" data-aos="fade-up">
                        <span class="section-eyebrow-line" aria-hidden="true"></span>
                        <span>{{ $plants['eyebrow'] ?? 'Production Footprint' }}</span>
                    </div>
                    <h2 class="text-h1 text-main1" data-aos="fade-up" data-aos-delay="50">
                        {{ $plants['title'] ?? '' }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 lg:gap-10">
                    @foreach ($plantItems as $index => $plant)
                        <article
                            class="bg-[#E6E4DF] p-6 md:p-8 lg:p-10 flex flex-col gap-5 md:gap-6 items-start"
                            data-aos="fade-up"
                            data-aos-delay="{{ $index * 50 }}"
                        >
                            <div class="flex items-center gap-2">
                                <span class="text-b3 text-main2">{{ $plant['num'] ?? '' }}</span>
                                <span class="w-8 h-px bg-main3" aria-hidden="true"></span>
                                @if (!empty($plant['est']))
                                    <span class="text-b3 text-main2">{{ $plant['est'] }}</span>
                                @endif
                            </div>
                            <div class="flex flex-col gap-2 items-start">
                                <h3 class="text-h3 text-main1">{{ $plant['title'] ?? '' }}</h3>
                                @if (!empty($plant['subtitle']))
                                    <p class="text-b3 text-main2">{{ $plant['subtitle'] }}</p>
                                @endif
                            </div>
                            <p class="text-b2 text-gray5">{{ $plant['desc'] ?? '' }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Compliance - 社會責任、永續與供應鏈安全
         ---------------------------------------------------------------------- --}}
    <section class="relative z-[3] w-full bg-main1 pt-16 md:pt-20 lg:pt-[160px] pb-16 md:pb-20 lg:pb-[160px]">
        <div data-paper-edge data-fill="main1"></div>

        <div class="layout-grid gap-y-12 md:gap-y-16 lg:gap-y-20">
            <div class="col-span-12 section-head w-full">
                <div class="section-eyebrow" data-aos="fade-up">
                    <span class="section-eyebrow-line" aria-hidden="true"></span>
                    <span>{{ $compliance['eyebrow'] ?? 'Compliance' }}</span>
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
                            <div class="h-[58px] w-full max-w-[168px] flex items-end justify-start">
                                <img
                                    src="{{ $item['logo'] }}"
                                    alt="{{ $item['title'] ?? '' }}"
                                    class="max-h-[58px] w-auto max-w-full object-contain"
                                    loading="lazy"
                                >
                            </div>
                        @endif
                        <div class="flex flex-col gap-3 items-start">
                            <h3 class="text-h3 text-bg">{{ $item['title'] ?? '' }}</h3>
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
