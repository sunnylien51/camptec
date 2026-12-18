---
title: Privacy Policy
description: Camptec privacy policy.
---
@extends('_layouts.main')

@section('body')
    @include('_components.page-banner', [
        'type' => 'text',
        'title' => 'Privacy Policy',
        'crumbs' => [['name' => 'Privacy']],
    ])

    {{-- ----------------------------------------------------------------------
         ★ SECTION · Privacy content - 隱私權內容
         ---------------------------------------------------------------------- --}}
    <section id="content" class="layout-grid inner-page-padding">
        {{-- ----
         ★ HTML 範本 · Privacy - 隱私權 start
         ---- --}}
        <div class="col-span-12 max-w-3xl flex flex-col gap-6" data-aos="fade-up">
            <p class="text-b1 text-main1/85">Privacy policy content goes here.</p>
        </div>
        {{-- ----
         ★ HTML 範本 · Privacy - 隱私權 end
         ---- --}}
    </section>
@endsection
