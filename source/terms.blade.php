---
title: Terms of Service
description: Camptec terms of service.
---
@extends('_layouts.main')

@section('body')
    @include('_components.page-banner', [
        'type' => 'text',
        'title' => 'Terms of Service',
        'crumbs' => [['name' => 'Terms']],
    ])

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Terms content - 條款內容
         ---------------------------------------------------------------------- --}}
    <section id="content" class="layout-grid inner-page-padding">
        {{-- ----
         ★ HTML 範本 · Terms - 使用者條款 start
         ---- --}}
        <div class="col-span-12 max-w-3xl flex flex-col gap-6" data-aos="fade-up">
            <p class="text-b1 text-main1/85">Terms of service content goes here.</p>
        </div>
        {{-- ----
         ★ HTML 範本 · Terms - 使用者條款 end
         ---- --}}
    </section>
@endsection
