---
title: Services
description: You focus on marketing and sales. We handle R&D, sourcing and manufacturing.
---
@extends('_layouts.main')

@section('body')
@php
    $servicesPage = $page->asArray($page->servicesPage ?? []);
    $banner = $page->asArray($servicesPage['banner'] ?? []);
    $intro = $page->asArray($servicesPage['intro'] ?? []);
    $division = $page->asArray($servicesPage['division'] ?? []);
    $roles = array_map(
        fn ($item) => $page->asArray($item),
        $page->asArray($division['roles'] ?? [])
    );
    $scope = $page->asArray($servicesPage['scope'] ?? []);
    $scopeItems = array_map(
        fn ($item) => $page->asArray($item),
        $page->asArray($scope['items'] ?? [])
    );
    $value = $page->asArray($servicesPage['value'] ?? []);
@endphp

    @include('_components.page-banner', [
        'title' => $banner['title'] ?? 'Services',
        'intro' => $banner['intro'] ?? '',
        'image' => $banner['image'] ?? '/images/service1.webp',
        'imageAlt' => $banner['imageAlt'] ?? 'Camptec collaborative ODM and OEM services',
        'crumbs' => [['name' => 'Services']],
        'showScroll' => true,
    ])

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Services intro - 協作 ODM 與分工
         ---------------------------------------------------------------------- --}}
    <section id="content" class="relative z-[2] w-full bg-bg pt-16 md:pt-20 lg:pt-[120px] pb-20 md:pb-28 lg:pb-[160px]">
        <div data-paper-edge data-source="#page-banner"></div>

        <div class="layout-grid gap-y-16 md:gap-y-20 lg:gap-y-[120px]">
            <div class="col-span-12 flex flex-col gap-12 md:gap-16 lg:gap-16">
                <div class="section-head section-head--narrow">
                    <div class="section-eyebrow" data-aos="fade-up">
                        <span class="section-eyebrow-line" aria-hidden="true"></span>
                        <span>{{ $intro['eyebrow'] ?? 'OUR SERVICES' }}</span>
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

            @if (count($roles) > 0)
                <div class="col-span-12 grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 lg:gap-10">
                    @foreach ($roles as $index => $role)
                        <div
                            class="bg-[#E6E4DF] p-6 md:p-8 lg:p-10 flex flex-col gap-5 md:gap-6 items-start"
                            data-aos="fade-up"
                            data-aos-delay="{{ $index * 50 }}"
                        >
                            <div class="flex items-center gap-2">
                                <span class="text-b3 text-main2">{{ $role['num'] ?? '' }}</span>
                                <span class="w-8 h-px bg-main3" aria-hidden="true"></span>
                            </div>
                            <h3 class="text-h3 text-main1">{{ $role['title'] ?? '' }}</h3>
                            <p class="text-b2 text-gray5">{{ $role['desc'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Service scope - 四大服務範圍
         ---------------------------------------------------------------------- --}}
    <section class="relative z-[3] w-full bg-bg pt-0 pb-20 md:pb-28 lg:pb-[160px]">
        <div class="layout-grid gap-y-12 md:gap-y-16 lg:gap-y-20">
            <div class="col-span-12 section-head section-head--narrow">
                <div class="section-eyebrow" data-aos="fade-up">
                    <span class="section-eyebrow-line" aria-hidden="true"></span>
                    <span>{{ $scope['eyebrow'] ?? 'Integrated Service Scope' }}</span>
                </div>
                <h2 class="text-h1 text-main1" data-aos="fade-up" data-aos-delay="50">
                    {{ $scope['title'] ?? '' }}
                </h2>
            </div>

            <div class="col-span-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-x-10 lg:gap-y-0">
                @foreach ($scopeItems as $index => $item)
                    <article class="flex flex-col gap-6 md:gap-7" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                        <div class="w-full overflow-hidden">
                            <img
                                src="{{ $item['image'] ?? '' }}"
                                alt="{{ $item['imageAlt'] ?? ($item['title'] ?? '') }}"
                                class="w-full aspect-[290/235] object-cover object-center"
                            >
                        </div>
                        <div class="flex flex-col gap-3 items-start">
                            <span class="text-h2 text-main3">{{ $item['num'] ?? '' }}</span>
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
    <section class="relative z-[4] w-full bg-main1 pt-16 md:pt-20 lg:pt-[160px] pb-16 md:pb-20 lg:pb-[160px]">
        <div data-paper-edge data-fill="main1"></div>

        <div class="layout-grid">
            <div class="col-span-12 flex flex-col gap-10 md:gap-12 lg:gap-16 items-start">
                <div class="section-head section-head--narrow w-full">
                    <div class="section-eyebrow" data-aos="fade-up">
                        <span class="section-eyebrow-line" aria-hidden="true"></span>
                        <span>{{ $value['eyebrow'] ?? 'Competitive Value' }}</span>
                    </div>
                    <h2 class="text-h1 text-bg" data-aos="fade-up" data-aos-delay="50">
                        {{ $value['title'] ?? '' }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10 w-full" data-aos="fade-up" data-aos-delay="100">
                    <div class="hidden lg:block" aria-hidden="true"></div>
                    <div class="flex flex-col gap-8 items-start">
                        <p class="text-b1 text-bg/75">{{ $value['body'] ?? '' }}</p>
                        <a href="{{ $value['ctaUrl'] ?? '/#contact' }}" class="btn-light">
                            <span>{{ $value['ctaLabel'] ?? 'CONTACT US' }}</span>
                            <i data-lucide="arrow-right" class="w-5 h-5" aria-hidden="true"></i>
                        </a>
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
