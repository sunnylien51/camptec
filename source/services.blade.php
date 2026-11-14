---
title: 服務項目
description: 服務項目
---
@extends('_layouts.main')

@section('body')
    @include('_components.page-banner', [
        'enTitle' => 'SERVICES',
        'zhTitle' => '服務項目',
        'crumbs' => [['name' => '服務項目']],
    ])

    <section class="layout-grid inner-page-padding">
        <div class="max-w-3xl flex flex-col gap-6" data-aos="fade-up">
            <p class="text-cb2 text-gray4">在此放入服務項目內容。</p>
        </div>
    </section>
@endsection
