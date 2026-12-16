---
title: Strengths
description: Founded in 1952, with a dedicated team from sketch to delivery.
---
@extends('_layouts.main')

@section('body')
@php
    $strengthsPage = $page->asArray($page->strengthsPage ?? []);
    $banner = $page->asArray($strengthsPage['banner'] ?? []);
    $intro = $page->asArray($strengthsPage['intro'] ?? []);
    $pillars = array_map(
        fn ($item) => $page->asArray($item),
        $page->asArray($strengthsPage['pillars'] ?? [])
    );
@endphp

    @include('_components.page-banner', [
        'title' => $banner['title'] ?? 'Strengths',
        'intro' => $banner['intro'] ?? '',
        'image' => $banner['image'] ?? '/images/strengths-banner.jpg',
        'imageAlt' => $banner['imageAlt'] ?? 'Camptec strengths',
        'crumbs' => [['name' => 'Strengths']],
        'showScroll' => true,
    ])

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Strengths pillars - 五大優勢
         ---------------------------------------------------------------------- --}}
    <section id="content" class="relative z-[2] w-full bg-bg pt-16 md:pt-20 lg:pt-[120px] pb-20 md:pb-28 lg:pb-[160px]">
        <div data-paper-edge data-source="#page-banner"></div>

        <div class="layout-grid items-start gap-y-12 lg:gap-y-0">
            {{-- 左 sticky 標題 --}}
            <div class="col-span-12 lg:col-span-5 lg:sticky lg:top-28 flex flex-col gap-10 items-start" data-aos="fade-up">
                <div class="section-head w-full">
                    <div class="section-eyebrow">
                        <span class="section-eyebrow-line" aria-hidden="true"></span>
                        <span>{{ $intro['eyebrow'] ?? 'WHY CAMPTEC' }}</span>
                    </div>
                    <h2 class="text-h1 text-main1">
                        {{ $intro['title'] ?? '' }}
                    </h2>
                </div>

                <a href="{{ $intro['ctaUrl'] ?? '/#contact' }}" class="btn-outline">
                    <span>{{ $intro['ctaLabel'] ?? 'CONTACT US' }}</span>
                    <i data-lucide="arrow-right" class="w-5 h-5" aria-hidden="true"></i>
                </a>
            </div>

            {{-- 右五柱列表（序號＋標題同行，內文縮排） --}}
            <div class="col-span-12 lg:col-start-7 lg:col-span-6 flex flex-col pt-2" data-aos="fade-up" data-aos-delay="100">
                @foreach ($pillars as $item)
                    <article class="strength-row flex flex-col gap-3 py-8 items-start">
                        <div class="flex items-baseline w-full min-w-0">
                            <span class="text-b3 text-main2 shrink-0 w-16 md:w-[110px]">{{ $item['num'] ?? '' }}</span>
                            <h3 class="text-h3 text-main1 min-w-0">{{ $item['title'] ?? '' }}</h3>
                        </div>
                        <p class="text-b2 text-gray5 md:pl-[110px]">{{ $item['desc'] ?? '' }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @include('_components.page-cta', [
        'exclude' => 'strengths',
        'zClass' => 'z-[3]',
    ])
@endsection
