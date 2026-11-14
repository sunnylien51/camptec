---
title: 隱私權聲明
description: 隱私權聲明
---
@extends('_layouts.main')

@section('body')
    @include('_components.page-banner', [
        'enTitle' => 'PRIVACY',
        'zhTitle' => '隱私權聲明',
        'crumbs' => [['name' => '隱私權聲明']],
    ])

    <section class="layout-grid inner-page-padding">
        <div class="max-w-3xl flex flex-col gap-6" data-aos="fade-up">
            <p class="text-cb2 text-gray4">在此放入隱私權聲明內容。</p>
        </div>
    </section>
@endsection
