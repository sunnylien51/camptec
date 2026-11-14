---
title: 聯絡我們
description: 聯絡我們
---
@extends('_layouts.main')

@section('body')
    @include('_components.page-banner', [
        'enTitle' => 'CONTACT',
        'zhTitle' => '聯絡我們',
        'crumbs' => [['name' => '聯絡我們']],
    ])

    <section class="layout-grid inner-page-padding">
        <div class="max-w-3xl flex flex-col gap-6" data-aos="fade-up">
            <p class="text-cb2 text-gray4">在此放入聯絡資訊或表單。</p>
        </div>
    </section>
@endsection
